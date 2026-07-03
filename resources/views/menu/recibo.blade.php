<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Factura #{{ $factura ? str_pad($factura->nro_factura, 6, '0', STR_PAD_LEFT) : str_pad($orden->idorden, 5, '0', STR_PAD_LEFT) }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 11px;
            color: #000;
            background: #fff;
            width: 80mm;
            padding: 4mm;
        }

        /* ── Estructura ── */
        .center   { text-align: center; }
        .right    { text-align: right; }
        .bold     { font-weight: bold; }
        .big      { font-size: 15px; }
        .xl       { font-size: 18px; }
        .small    { font-size: 9px; }
        .success  { color: #16a34a; }
        .danger   { color: #dc2626; }

        /* Separadores */
        .sep-dash  { border: none; border-top: 1px dashed #000; margin: 4px 0; }
        .sep-solid { border: none; border-top: 1px solid #000;  margin: 4px 0; }

        /* ── Cabecera empresa ── */
        .header { margin-bottom: 6px; }
        .header h1 { font-size: 18px; font-weight: bold; letter-spacing: 2px; }
        .header p  { font-size: 10px; margin-top: 2px; }

        /* ── Info de factura ── */
        .fact-info { margin-bottom: 5px; }
        .fact-info table { width: 100%; }
        .fact-info td { padding: 1px 0; font-size: 10px; }
        .fact-info td:last-child { text-align: right; font-weight: bold; }

        /* ── Datos del cliente ── */
        .client-box {
            border: 1px solid #000;
            padding: 4px;
            margin: 5px 0;
            font-size: 10px;
        }
        .client-box .label { font-weight: bold; font-size: 9px; text-transform: uppercase; }

        /* ── Tabla de ítems ── */
        .items-table { width: 100%; border-collapse: collapse; margin: 4px 0; }
        .items-table th { font-size: 9px; text-transform: uppercase; border-bottom: 1px solid #000; padding-bottom: 3px; }
        .items-table td { padding: 2px 0; vertical-align: top; font-size: 10px; }
        .items-table .desc { width: 55%; }
        .items-table .cant { width: 10%; }
        .items-table .prec { width: 17%; text-align: right; }
        .items-table .subt { width: 18%; text-align: right; font-weight: bold; }

        /* ── Totales ── */
        .totals { margin: 4px 0; }
        .totals table { width: 100%; }
        .totals td { padding: 2px 0; font-size: 10px; }
        .totals td:last-child { text-align: right; font-weight: bold; }
        .total-row td { font-size: 15px !important; font-weight: bold !important; }

        /* ── Pago ── */
        .pago-box { margin: 5px 0; padding: 4px; background: #f5f5f5; border: 1px solid #ddd; }
        .cambio-display { font-size: 16px; font-weight: bold; }

        /* ── Badge ── */
        .badge {
            display: inline-block;
            border: 1px solid #000;
            padding: 1px 5px;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* ── Botón de impresión ── */
        .btn-print {
            display: block;
            width: 100%;
            padding: 8px;
            background-color: #f97316;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 12px;
        }
        .btn-volver {
            display: inline-block;
            padding: 6px 12px;
            background: #334155;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 12px;
            cursor: pointer;
            text-decoration: none;
            margin-bottom: 10px;
        }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; width: 80mm; }
        }
    </style>
</head>
<body>

    <!-- Botones de acción (no se imprimen) -->
    <div class="no-print" style="margin-bottom:10px; display:flex; gap:8px;">
        <a href="{{ route('pos.index') }}" class="btn-volver">← Nueva Venta</a>
        <button class="btn-print" onclick="window.print()">🖨️ Imprimir Ticket</button>
    </div>

    <!-- CABECERA DE LA EMPRESA -->
    <div class="header center">
        <h1>POLLOS SABOR</h1>
        <p>Restaurant de Comida Rápida</p>
        <p>NIT: 123456789</p>
        <p>Tel: (123) 456-7890</p>
    </div>

    <hr class="sep-solid">

    <!-- DATOS DE FACTURA -->
    @if($factura)
    <div class="fact-info">
        <table>
            <tr><td>FACTURA N°</td>     <td>{{ str_pad($factura->nro_factura, 6, '0', STR_PAD_LEFT) }}</td></tr>
            <tr><td>Autorizacion</td>   <td>{{ $factura->nro_autorizacion }}</td></tr>
            <tr><td>Fecha</td>          <td>{{ \Carbon\Carbon::parse($factura->fecha_emision)->format('d/m/Y H:i') }}</td></tr>
            <tr><td>Vence</td>          <td>{{ \Carbon\Carbon::parse($factura->fecha_limite_emision)->format('d/m/Y') }}</td></tr>
        </table>
    </div>
    @else
    <div class="fact-info">
        <table>
            <tr><td>Ticket N°</td>  <td>{{ str_pad($orden->idorden, 5, '0', STR_PAD_LEFT) }}</td></tr>
            <tr><td>Fecha</td>       <td>{{ \Carbon\Carbon::parse($orden->fecha_hora_apertura)->format('d/m/Y H:i') }}</td></tr>
        </table>
    </div>
    @endif

    <!-- DATOS DEL CLIENTE -->
    <div class="client-box">
        <div class="label">Datos del Comprador</div>
        @if($factura)
        <div>NIT/CI: <strong>{{ $factura->ci_nit_comprador }}</strong></div>
        <div>Nombre: <strong>{{ $factura->razon_social }}</strong></div>
        @else
        <div>Consumidor Final</div>
        @endif
    </div>

    <!-- TIPO DE ORDEN -->
    <div style="margin-bottom:4px;">
        <span class="badge">{{ $orden->tipo_orden }}</span>
        @if($orden->idmesa)
            @php $mesa = DB::table('mesa')->where('idmesa', $orden->idmesa)->first(); @endphp
            &nbsp; <span class="badge">{{ $mesa->descripcion ?? 'Mesa '.$orden->idmesa }}</span>
        @endif
    </div>

    <hr class="sep-dash">

    <!-- DETALLE DE PRODUCTOS -->
    <table class="items-table">
        <thead>
            <tr>
                <th class="cant">CNT</th>
                <th class="desc">DESCRIPCION</th>
                <th class="prec">P.U.</th>
                <th class="subt">TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @foreach($detalles as $item)
            <tr>
                <td class="cant bold">{{ $item->cantidad }}</td>
                <td class="desc">
                    {{ $item->producto_nombre }}
                    @if($item->tipo_nombre)
                    <br><span class="small">{{ $item->tipo_nombre }}</span>
                    @endif
                </td>
                <td class="prec">{{ number_format($item->precio_unitario_cobrado, 2) }}</td>
                <td class="subt">{{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <hr class="sep-solid">

    {{-- Calcular total real desde los detalles (fuente de verdad) --}}
    @php $subtotalReal = $detalles->sum('subtotal'); @endphp
    <div class="totals">
        <table>
            <tr><td>Subtotal</td>     <td>Bs. {{ number_format($subtotalReal, 2) }}</td></tr>
            <tr><td>Descuento</td>    <td>Bs. 0.00</td></tr>
            <tr class="total-row"><td>TOTAL</td><td>Bs. {{ number_format($subtotalReal, 2) }}</td></tr>
        </table>
    </div>

    <hr class="sep-dash">

    <!-- PAGO -->
    @if($pago)
    <div class="pago-box">
        <div class="label" style="margin-bottom:3px;">Detalle de Pago</div>
        <table style="width:100%">
            <tr><td>Método</td>        <td style="text-align:right; font-weight:bold;">{{ $pago->metodo_pago }}</td></tr>
            @if($pago->metodo_pago === 'Efectivo')
            <tr><td>Monto Entregado</td><td style="text-align:right;">Bs. {{ number_format($pago->monto_pagado, 2) }}</td></tr>
            <tr>
                <td class="bold">CAMBIO</td>
                <td style="text-align:right;">
                    @php $cambioReal = $pago->monto_pagado - $subtotalReal; @endphp
                    <span class="cambio-display {{ $cambioReal >= 0 ? 'success' : 'danger' }}">
                        Bs. {{ number_format($cambioReal, 2) }}
                    </span>
                </td>
            </tr>
            @else
            @if($pago->nro_transaccion)
            <tr><td>Ref. Transacción</td><td style="text-align:right;">{{ $pago->nro_transaccion }}</td></tr>
            @endif
            @endif
        </table>
    </div>
    @endif

    <hr class="sep-dash">

    <!-- NUMERO DE PEDIDO PARA EL CLIENTE -->
    <div class="center" style="margin: 15px 0;">
        <h2 style="font-size: 18px; font-weight: bold; margin-bottom: 2px;">PEDIDO N°</h2>
        <div style="font-size: 36px; font-weight: bold;">{{ $orden->idorden }}</div>
    </div>

    <hr class="sep-dash">

    <!-- PIE DEL TICKET -->
    <div class="center" style="margin-top:6px;">
        <p class="bold">¡Gracias por su preferencia!</p>
        <p class="small" style="margin-top:3px;">Este documento es su comprobante de compra</p>
        <p class="small">Conserve este ticket</p>
        @if($factura)
        <p class="small" style="margin-top:5px;">Factura de Prueba — Sistema POS v1.0</p>
        @endif
    </div>

    <script>
        window.onload = function() {
            setTimeout(() => window.print(), 600);
        };
    </script>
</body>
</html>
