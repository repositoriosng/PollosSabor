<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Presentacion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuController extends Controller
{
    public function index()
    {
        $hoy = \Carbon\Carbon::today()->toDateString();
        $turnoAbierto = \App\Models\TurnoCaja::where('estado', 'Abierto')->first();
        $fechaNegocio = $turnoAbierto ? \Carbon\Carbon::parse($turnoAbierto->fecha_apertura)->toDateString() : $hoy;

        // El menú de HOY (o del turno actual)
        $menu = Menu::where('activo', true)
            ->whereIn('fecha', [$hoy, $fechaNegocio])
            ->orderByDesc('fecha')
            ->with(['items.presentacion.producto', 'items.presentacion.tipoPresentacion'])
            ->first();

        // El último menú registrado (sin importar la fecha) para poder "clonarlo"
        $ultimoMenu = Menu::where('activo', true)
            ->orderByDesc('fecha')
            ->with('items')
            ->first();

        $presentaciones = Presentacion::with(['producto', 'tipoPresentacion'])
            ->where('disponible', true)
            ->orderBy('idproducto')
            ->orderBy('id_tipo')
            ->get();

        // Extraer los IDs de las presentaciones del último menú para el botón de clonar
        $idsUltimoMenu = $ultimoMenu ? $ultimoMenu->items->pluck('id_presentacion')->toArray() : [];

        return view('menu.index', compact('menu', 'presentaciones', 'idsUltimoMenu', 'ultimoMenu'));
    }

    public function pos(Request $request)
    {
        $hoy = \Carbon\Carbon::today()->toDateString();
        $turnoAbierto = \App\Models\TurnoCaja::where('estado', 'Abierto')->first();
        $fechaNegocio = $turnoAbierto ? \Carbon\Carbon::parse($turnoAbierto->fecha_apertura)->toDateString() : $hoy;

        $menu = Menu::where('activo', true)
            ->whereIn('fecha', [$hoy, $fechaNegocio])
            ->orderByDesc('fecha')
            ->with(['items.presentacion.producto.almacen', 'items.presentacion.tipoPresentacion'])
            ->first();

        $mesaSeleccionada = null;
        if ($request->has('mesa')) {
            $mesaSeleccionada = \App\Models\Mesa::find($request->mesa);
        }

        $mesas = \App\Models\Mesa::orderBy('descripcion')->get();

        // 5. Obtener el historial de órdenes del turno actual con el total REAL
        $queryOrdenes = DB::table('ordenatencion')
            ->leftJoin('mesa', 'ordenatencion.idmesa', '=', 'mesa.idmesa')
            ->leftJoin(
                DB::raw('(SELECT idorden, SUM(subtotal) as total_real FROM detalle_orden GROUP BY idorden) as det'),
                'det.idorden', '=', 'ordenatencion.idorden'
            )
            ->select(
                'ordenatencion.*',
                'mesa.descripcion as nombre_mesa',
                DB::raw('COALESCE(det.total_real, ordenatencion.montototal) as total_real')
            )
            ->orderByDesc('ordenatencion.idorden');

        if ($turnoAbierto) {
            $queryOrdenes->where('ordenatencion.fecha_hora_apertura', '>=', $turnoAbierto->fecha_apertura);
        } else {
            $queryOrdenes->whereDate('ordenatencion.fecha_hora_apertura', $hoy);
        }
        
        $ordenesHoy = $queryOrdenes->get();

        return view('pos.index', compact('menu', 'mesas', 'mesaSeleccionada', 'ordenesHoy'));
    }

    public function storeOrder(Request $request)
    {
        $request->validate([
            'tipo_orden' => 'required|string|max:50',
            'nro_comensales' => 'nullable|integer|min:1',
            'idmesa' => 'nullable|integer|min:1|exists:mesa,idmesa',
            'items' => 'required|array',
            'ci_nit' => 'nullable|string|max:50',
            'razon_social' => 'nullable|string|max:255',
            'metodo_pago' => 'required|string|in:Efectivo,QR,Tarjeta',
            'monto_recibido' => 'nullable|numeric|min:0',
            'nro_transaccion' => 'nullable|string|max:100',
        ], [
            'idmesa.exists' => 'La mesa ingresada no existe en la base de datos.',
        ]);

        $items = array_filter($request->input('items', []), function ($item) {
            return isset($item['cantidad']) && (int) $item['cantidad'] > 0;
        });

        if (count($items) === 0) {
            return back()->with('error', 'Selecciona al menos un plato del menú del día.');
        }

        // Validación de Turno de Caja Abierto
        $turnoActivo = \App\Models\TurnoCaja::where('estado', 'Abierto')->first();
        if (!$turnoActivo) {
            return back()->with('error', 'No se puede procesar la orden: No hay un turno de caja abierto. Por favor, realiza la Apertura de Caja primero.');
        }

        // Calcular total desde la BD (precio real de las presentaciones, no el enviado por el form)
        // Esto evita manipulación del precio desde el frontend
        $presIds = array_column($items, 'presentacion_id');
        $preciosBD = DB::table('presentacion')
            ->whereIn('id_presentacion', $presIds)
            ->pluck('precio_venta', 'id_presentacion');

        $total = 0;
        foreach ($items as $item) {
            $precioReal = (float) ($preciosBD[$item['presentacion_id']] ?? $item['precio']);
            $total += (int) $item['cantidad'] * $precioReal;
        }

        // Validar pago en efectivo
        if ($request->metodo_pago === 'Efectivo') {
            $montoRecibido = (float) $request->input('monto_recibido', 0);
            if ($montoRecibido < $total) {
                return back()->with('error', 'El monto recibido es menor al total de la orden.');
            }
        }

        DB::beginTransaction();
        try {
            // 1. Gestión del Cliente (Opcional)
            $ciNit = $request->input('ci_nit', '0');
            $razonSocial = $request->input('razon_social', 'S/N');
            $cliente = \App\Models\Cliente::where('ci_nit', $ciNit)->first();
            $idcliente = null;

            if ($ciNit !== '0' && $ciNit !== '') {
                if ($cliente) {
                    $idcliente = $cliente->idpersona;
                } else {
                    // Crear Persona y Cliente
                    $idpersona = DB::table('persona')->insertGetId([
                        'nombre' => $razonSocial,
                    ], 'idpersona');

                    DB::table('cliente')->insert([
                        'idpersona' => $idpersona,
                        'ci_nit' => $ciNit,
                        'puntos_lealtad' => 0,
                    ]);
                    $idcliente = $idpersona;
                }
            }

            // Calcular correlativo de turno
            $nroPedidoTurno = DB::table('pago')->where('idturno', $turnoActivo->idturno)->count() + 1;

            // 2. Crear Orden de Atención (Directo a Cobrado porque pagan antes de comer)
            $idorden = DB::table('ordenatencion')->insertGetId([
                'correlativo_turno' => $nroPedidoTurno,
                'fecha_hora_apertura' => now(),
                'fecha_hora_cierre' => now(),
                'estado' => 'Cobrado',
                'montototal' => $total,
                'idpersona_usuario' => auth()->user()->idpersona ?? null,
                'idpersona_cliente' => $idcliente,
                'idmesa' => $request->input('idmesa'),
                'nro_comensales' => $request->input('nro_comensales'),
                'tipo_orden' => $request->input('tipo_orden'),
            ], 'idorden');

            // 3. Crear Pago
            $montoRealPagado = $request->metodo_pago === 'Efectivo' ? (float)$request->input('monto_recibido') : $total;
            DB::table('pago')->insert([
                'idorden' => $idorden,
                'monto_pagado' => $montoRealPagado,
                'metodo_pago' => $request->input('metodo_pago'),
                'fecha_pago' => now(),
                'nro_transaccion' => $request->input('nro_transaccion'),
                'idturno' => $turnoActivo->idturno,
            ]);

            // 4. (Omitido) Facturación desactivada por defecto
            // 5. Detalles y Comandas
            $presentaciones = Presentacion::with(['areaCocina', 'producto'])
                ->whereIn('id_presentacion', array_column($items, 'presentacion_id'))
                ->get()
                ->keyBy('id_presentacion');

            $comandaGroups = [];
            foreach ($items as $item) {
                $presId = $item['presentacion_id'];
                $presentacion = $presentaciones->get($presId);
                $areaNombre = $presentacion ? ($presentacion->areaCocina->nombre ?? 'General') : 'General';

                $areaMapeada = match(strtolower($areaNombre)) {
                    'horno leña', 'horno', 'brasa' => 'Brasa',
                    'broaster', 'freidora' => 'Broaster',
                    'barra', 'bebidas' => 'Barra',
                    'caja', 'pago' => 'Caja',
                    default => 'Brasa'
                };

                $comandaGroups[$areaMapeada][] = $item;
            }

            $detalleIds = [];
            foreach ($items as $item) {
                $cantidad = (int) $item['cantidad'];
                $precio = (float) $item['precio'];
                $subtotal = $cantidad * $precio;

                $iddetalle = DB::table('detalle_orden')->insertGetId([
                    'idorden' => $idorden,
                    'id_presentacion' => $item['presentacion_id'],
                    'idmenu' => $item['menu_id'],
                    'cantidad' => $cantidad,
                    'precio_unitario_cobrado' => $precio,
                    'subtotal' => $subtotal,
                    'estado_item' => 'Pendiente',
                    'observaciones' => $item['observaciones'] ?? null,
                ], 'iddetalle');
                
                // --- DESCUENTO DE STOCK ---
                $pres = $presentaciones->get($item['presentacion_id']);
                if ($pres && $pres->producto && $pres->producto->es_de_almacen) {
                    DB::table('producto_almacen')
                        ->where('idproducto', $pres->idproducto)
                        ->decrement('stock', $cantidad);
                } else {
                    DB::table('lista_menu')
                        ->where('idmenu', $item['menu_id'])
                        ->where('id_presentacion', $item['presentacion_id'])
                        ->decrement('stock_diario', $cantidad);
                }
                // --------------------------

                $detalleIds[] = [
                    'iddetalle'      => $iddetalle,
                    'presentacion_id'=> $item['presentacion_id'],
                    'observaciones'  => $item['observaciones'] ?? null,
                ];
            }

            // Recalcular total real sumando los subtotales guardados (fuente de verdad)
            $totalReal = DB::table('detalle_orden')
                ->where('idorden', $idorden)
                ->sum('subtotal');

            // Actualizar la orden con el total correcto
            DB::table('ordenatencion')
                ->where('idorden', $idorden)
                ->update(['montototal' => $totalReal]);

            // Usar $totalReal para el resto del proceso
            $total = $totalReal;

            foreach ($comandaGroups as $area => $groupItems) {
                $idcomanda = DB::table('comanda')->insertGetId([
                    'idorden' => $idorden,
                    'area_cocina' => $area,
                    'hora_entrada' => now(),
                    'estado' => 'Pendiente',
                    'prioridad' => 1,
                    'observaciones' => 'Orden de POS',
                ], 'idcomanda');

                foreach ($groupItems as $item) {
                    $detalle = collect($detalleIds)->firstWhere('presentacion_id', $item['presentacion_id']);
                    DB::table('item_comanda')->insert([
                        'idcomanda' => $idcomanda,
                        'iddetalle' => $detalle['iddetalle'] ?? null,
                        'cantidad' => (int) $item['cantidad'],
                        'estado' => 'Pendiente',
                        'observaciones' => $detalle['observaciones'] ?? null,
                    ]);
                }
            }

            // 6. Registro en Bitácora
            DB::table('bitacora')->insert([
                'idpersona_usuario' => auth()->user()->idpersona ?? null,
                'fecha_hora' => now(),
                'tabla_afectada' => 'ordenatencion',
                'accion' => 'INSERT',
                'descripcion_cambio' => "Creación de Orden #$idorden (Total: Bs. $total) - POS",
            ]);

            // 7. Ocupar la mesa si es un pedido local
            $idmesa = $request->input('idmesa');
            if ($request->input('tipo_orden') === 'DineIn' && $idmesa) {
                DB::table('mesa')->where('idmesa', $idmesa)->update(['estado_mesa' => 'Ocupada']);
            }

            DB::commit();

            return redirect()->route('orden.recibo', $idorden)->with([
                'success' => 'Venta procesada exitosamente.',
                'orden_id' => $idorden, // Asegurarse que se pasa el ID para la popup del recibo
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Error al procesar la venta: ' . $e->getMessage());
        }
    }

    /**
     * Guarda el stock del día para cada ítem del menú activo.
     * También guarda nro_pollos si viene del panel de pollos del día.
     * Recibe stocks[id_presentacion] = cantidad y precio_oferta[id_presentacion] = precio
     */
    public function storeStock(Request $request)
    {
        $request->validate([
            'idmenu'          => 'required|integer|exists:menu,idmenu',
            'stocks'          => 'sometimes|array',
            'stocks.*'        => 'integer|min:0',
            'precio_oferta'   => 'sometimes|array',
            'precio_oferta.*' => 'nullable|numeric|min:0',
            'nro_pollos'      => 'sometimes|integer|min:0',
        ]);

        $idmenu    = $request->input('idmenu');
        $stocks    = $request->input('stocks', []);
        $ofertas   = $request->input('precio_oferta', []);
        $nroPollos = $request->input('nro_pollos');

        DB::beginTransaction();
        try {
            // Guardar nro_pollos si viene del panel de pollos
            if ($nroPollos !== null) {
                DB::table('menu')
                    ->where('idmenu', $idmenu)
                    ->update(['nro_pollos' => (int) $nroPollos]);
            }

            foreach ($stocks as $idPresentacion => $cantidad) {
                $update = ['stock_diario' => (int) $cantidad];
                if (array_key_exists($idPresentacion, $ofertas)) {
                    $v = $ofertas[$idPresentacion];
                    $update['precio_oferta'] = ($v !== null && $v > 0) ? $v : null;
                }
                DB::table('lista_menu')
                    ->where('idmenu', $idmenu)
                    ->where('id_presentacion', $idPresentacion)
                    ->update($update);
            }
            DB::commit();
            return back()->with('success', '✅ Stock del día guardado correctamente.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Error al guardar stock: ' . $e->getMessage());
        }
    }


    public function storeMenu(Request $request)
    {
        $request->validate([
            'nombre_menu' => 'required|string|max:255',
            'fecha' => 'required|date',
            'presentaciones' => 'required|array|min:1',
            'presentaciones.*' => 'integer|exists:presentacion,id_presentacion',
            'activo' => 'sometimes|boolean',
        ]);

        DB::beginTransaction();
        try {
            Menu::where('activo', true)->update(['activo' => false]);

            $menu = Menu::create([
                'nombre_menu' => $request->input('nombre_menu'),
                'fecha' => $request->input('fecha'),
                'activo' => $request->boolean('activo', true),
            ]);

            $insert = [];
            foreach ($request->input('presentaciones', []) as $idPresentacion) {
                $insert[] = [
                    'idmenu' => $menu->idmenu,
                    'id_presentacion' => $idPresentacion,
                    'stock_diario' => 0,
                    'precio_oferta' => null,
                ];
            }

            DB::table('lista_menu')->insert($insert);
            DB::commit();

            return back()->with('success', 'Menú del día creado correctamente.');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'No se pudo crear el menú del día. ' . $e->getMessage());
        }
    }

    public function recibo($id)
    {
        $orden = DB::table('ordenatencion')->where('idorden', $id)->first();
        if (!$orden) {
            abort(404, 'Orden no encontrada');
        }

        $detalles = DB::table('detalle_orden')
            ->join('presentacion', 'detalle_orden.id_presentacion', '=', 'presentacion.id_presentacion')
            ->join('producto', 'presentacion.idproducto', '=', 'producto.idproducto')
            ->leftJoin('tipo_presentacion', 'presentacion.id_tipo', '=', 'tipo_presentacion.id_tipo')
            ->select(
                'detalle_orden.*',
                'producto.nombre as producto_nombre',
                'tipo_presentacion.nombre as tipo_nombre'
            )
            ->where('detalle_orden.idorden', $id)
            ->get();

        // Datos de factura y pago (factura puede ser null)
        $factura = DB::table('factura')->where('idorden', $id)->first();
        $pago    = DB::table('pago')->where('idorden', $id)->first();

        // Calcular cambio si fue en efectivo
        $cambio = 0;
        if ($pago && $pago->metodo_pago === 'Efectivo') {
            $cambio = $pago->monto_pagado - $orden->montototal;
        }

        // Recuperar nombre del cliente si está asociado
        $clienteNombre = 'S/N';
        $clienteNIT = '0';
        if ($orden->idpersona_cliente) {
            $persona = DB::table('persona')->where('idpersona', $orden->idpersona_cliente)->first();
            if ($persona) {
                $clienteNombre = $persona->nombre;
                $clienteDoc = DB::table('cliente')->where('idpersona', $persona->idpersona)->first();
                $clienteNIT = $clienteDoc ? $clienteDoc->ci_nit : '0';
            }
        }

        return view('menu.recibo', compact('orden', 'detalles', 'factura', 'pago', 'cambio', 'clienteNombre', 'clienteNIT'));
    }

    public function liberarMesa($id)
    {
        try {
            DB::table('mesa')->where('idmesa', $id)->update(['estado_mesa' => 'Disponible']);
            return response()->json(['success' => true, 'message' => 'Mesa liberada correctamente']);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Error al liberar mesa: ' . $e->getMessage()], 500);
        }
    }
}
