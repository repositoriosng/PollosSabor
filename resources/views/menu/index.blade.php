<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; align-items:center; gap:12px;">
            <div style="width:40px; height:40px; background:#ea580c; border-radius:10px; display:flex; align-items:center; justify-content:center;">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:22px;height:22px;color:#fff;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11l19-9-9 19-2-8-8-2z"/></svg>
            </div>
            <div>
                <h2 style="font-weight:800;font-size:22px;color:#1f2937;margin:0;line-height:1.2;">Gestión Menú del Día</h2>
                <p style="font-size:13px;color:#6b7280;margin:0;">Configura y activa los platos disponibles para este turno</p>
            </div>
        </div>
    </x-slot>

    {{-- ALERTAS --}}
    @if (session('success'))
        <div id="alert-ok" style="margin-bottom:16px; padding:14px 18px; background:#ecfdf5; border-left:4px solid #059669; color:#065f46; border-radius:10px; display:flex; justify-content:space-between; align-items:center;">
            <div style="display:flex;align-items:center;gap:10px;">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span style="font-weight:600;">{{ session('success') }}</span>
            </div>
            <button onclick="document.getElementById('alert-ok').remove()" style="background:none;border:none;cursor:pointer;color:#059669;font-size:20px;font-weight:700;">×</button>
        </div>
    @endif
    @if (session('error'))
        <div style="margin-bottom:16px; padding:14px 18px; background:#fef2f2; border-left:4px solid #dc2626; color:#991b1b; border-radius:10px; display:flex; align-items:center; gap:10px;">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;flex-shrink:0;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            <span style="font-weight:600;">{{ session('error') }}</span>
        </div>
    @endif

    @php
        // Agrupar presentaciones por categoría del producto
        $porCategoria = $presentaciones->groupBy(function($p) {
            return $p->producto->categoria->descripcion ?? 'Sin categoría';
        });

        // Colores por categoría
        $coloresCategoria = [
            'Pollos'         => ['bg' => '#fff7ed', 'border' => '#ea580c', 'header' => '#7c2d12', 'icon_bg' => '#fed7aa', 'icon_color' => '#ea580c'],
            'Bebidas'        => ['bg' => '#eff6ff', 'border' => '#2563eb', 'header' => '#1e3a8a', 'icon_bg' => '#bfdbfe', 'icon_color' => '#2563eb'],
            'Salchipapa'     => ['bg' => '#fefce8', 'border' => '#ca8a04', 'header' => '#713f12', 'icon_bg' => '#fef08a', 'icon_color' => '#ca8a04'],
            'Extras'         => ['bg' => '#f0fdf4', 'border' => '#16a34a', 'header' => '#14532d', 'icon_bg' => '#bbf7d0', 'icon_color' => '#16a34a'],
            'Sin categoría'  => ['bg' => '#f8fafc', 'border' => '#64748b', 'header' => '#1e293b', 'icon_bg' => '#e2e8f0', 'icon_color' => '#64748b'],
        ];

        // Iconos por categoría (SVG paths)
        $iconosCategoria = [
            'Pollos'        => 'M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z',
            'Bebidas'       => 'M9 13h6m-3-3v6m-9 1V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z',
            'Salchipapa'    => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            'Extras'        => 'M12 4v16m8-8H4',
        ];

        function getColorCat($cat, $coloresCategoria) {
            foreach ($coloresCategoria as $key => $color) {
                if (stripos($cat, $key) !== false) return $color;
            }
            return $coloresCategoria['Sin categoría'];
        }
        function getIconCat($cat, $iconosCategoria) {
            foreach ($iconosCategoria as $key => $path) {
                if (stripos($cat, $key) !== false) return $path;
            }
            return 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4';
        }
    @endphp

    <div style="display:flex; flex-direction:column; gap:24px;">

        {{-- ===== BANNER ESTADO MENÚ ACTIVO ===== --}}
        <div style="background:{{ $menu ? '#111827' : '#fff7ed' }}; border-radius:16px; padding:20px 28px; display:flex; align-items:center; justify-content:space-between; gap:16px; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
            <div style="display:flex; align-items:center; gap:16px;">
                <div style="width:48px;height:48px;border-radius:12px;background:{{ $menu ? '#ea580c' : '#ffedd5' }};display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:26px;height:26px;color:{{ $menu ? '#fff' : '#ea580c' }};" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <p style="font-size:12px;font-weight:700;color:{{ $menu ? '#9ca3af' : '#c2410c' }};text-transform:uppercase;letter-spacing:1px;margin:0;">Menú Activo Hoy</p>
                    <p style="font-size:20px;font-weight:900;color:{{ $menu ? '#ffffff' : '#1f2937' }};margin:4px 0 0 0;">
                        {{ $menu ? $menu->nombre_menu : 'Sin menú configurado' }}
                    </p>
                    @if($menu)
                        <p style="font-size:13px;color:#9ca3af;margin:2px 0 0 0;">
                            {{ \Carbon\Carbon::parse($menu->fecha)->translatedFormat('l, d \d\e F \d\e Y') }}
                            &nbsp;·&nbsp; {{ $menu->items->count() }} platos disponibles
                        </p>
                    @endif
                </div>
            </div>
            @if($menu)
                <div style="background:#ea580c;color:#fff;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:800;display:flex;align-items:center;gap:6px;flex-shrink:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    EN CURSO
                </div>
            @else
                <div style="background:#ffedd5;color:#c2410c;padding:8px 18px;border-radius:8px;font-size:13px;font-weight:800;">
                    INACTIVO
                </div>
            @endif
        </div>

        {{-- ===== PANEL CREAR/EDITAR MENÚ (Solo Admin) ===== --}}
        @if(auth()->user()->rol === 'Admin')
        <div style="background:#ffffff; border-radius:16px; border:1px solid #f3f4f6; box-shadow:0 1px 3px rgba(0,0,0,0.06); overflow:hidden;">
            {{-- Header --}}
            <div style="background:#1f2937; padding:16px 24px; display:flex; align-items:center; justify-content:space-between; gap:12px;">
                <div style="display:flex;align-items:center;gap:10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;color:#f97316;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span style="font-size:16px;font-weight:800;color:#ffffff;">Crear / Actualizar Menú del Día</span>
                </div>
                @if($ultimoMenu && (!$menu || $menu->idmenu !== $ultimoMenu->idmenu))
                    <button type="button" onclick="cargarMenuAnterior()" id="btn-clonar" style="display:flex;align-items:center;gap:6px;background:#374151;color:#d1d5db;border:1px solid #4b5563;padding:8px 14px;border-radius:8px;font-size:12px;font-weight:700;cursor:pointer;border-color:#4b5563;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
                        Reutilizar menú anterior
                    </button>
                @endif
            </div>

            <form action="{{ route('menu.store') }}" method="POST">
                @csrf
                {{-- Campos básicos --}}
                <div style="padding:20px 24px; border-bottom:1px solid #f3f4f6; display:grid; grid-template-columns:1fr 1fr auto; gap:16px; align-items:end;">
                    <div>
                        <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:6px;">Nombre del menú *</label>
                        <input type="text" name="nombre_menu" value="{{ old('nombre_menu') }}" required
                            placeholder="Ej: Menú Miércoles 25 de Junio"
                            style="width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:10px 14px;font-size:14px;box-sizing:border-box;outline:none;">
                    </div>
                    <div>
                        <label style="display:block;font-size:13px;font-weight:700;color:#374151;margin-bottom:6px;">Fecha *</label>
                        <input type="date" name="fecha" value="{{ old('fecha', now()->format('Y-m-d')) }}" required
                            style="width:100%;border:1.5px solid #e5e7eb;border-radius:8px;padding:10px 14px;font-size:14px;box-sizing:border-box;outline:none;">
                    </div>
                    <div style="display:flex;align-items:center;gap:10px;padding-bottom:2px;">
                        <input type="hidden" name="activo" value="0">
                        <input type="checkbox" id="activo" name="activo" value="1" {{ old('activo', 1) ? 'checked' : '' }}
                            style="width:18px;height:18px;accent-color:#ea580c;cursor:pointer;">
                        <label for="activo" style="font-size:13px;font-weight:700;color:#374151;cursor:pointer;white-space:nowrap;">Activar este menú</label>
                    </div>
                </div>

                {{-- Selección por categorías --}}
                <div style="padding:24px;">
                    <p style="font-size:13px;color:#6b7280;margin:0 0 20px 0;">Selecciona los platos disponibles agrupados por categoría:</p>

                    <div style="display:flex; flex-wrap:wrap; gap:20px; align-items:flex-start;">
                    @foreach($porCategoria as $categoria => $items)
                        @php
                            $color = getColorCat($categoria, $coloresCategoria);
                            $iconPath = getIconCat($categoria, $iconosCategoria);
                            $productosCat = $items->groupBy(function($p) { return $p->producto->nombre; });
                        @endphp
                        
                        {{-- Caja Padre: Categoría --}}
                        <div style="background:#f8f9fa; border:2px solid {{ $color['border'] }}; border-radius:16px; width:400px; overflow:hidden; flex-shrink:0; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
                            {{-- Header Categoría --}}
                            <div style="background:{{ $color['header'] }}; padding:14px 18px; display:flex; align-items:center; justify-content:space-between;">
                                <div style="display:flex; align-items:center; gap:10px;">
                                    <div style="width:34px;height:34px;background:rgba(255,255,255,0.2);border-radius:9px;display:flex;align-items:center;justify-content:center;">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;color:#ffffff;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                                    </div>
                                    <div>
                                        <div style="font-size:17px; font-weight:800; color:#ffffff; line-height:1;">{{ $categoria }}</div>
                                        <div style="font-size:11px; color:rgba(255,255,255,0.75); margin-top:2px;">{{ $productosCat->count() }} productos · {{ $items->count() }} presentaciones</div>
                                    </div>
                                </div>
                                <button type="button" onclick="toggleCategoria('cat-{{ Str::slug($categoria) }}')" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.4);padding:5px 10px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;white-space:nowrap;">✓ Todo</button>
                            </div>

                            {{-- Grid de Cajas Internas (Productos) --}}
                            <div style="padding:12px; display:flex; flex-wrap:wrap; gap:10px; background:{{ $color['bg'] }};">
                                @foreach($productosCat as $nombreProducto => $presentacionesProd)
                                    {{-- Caja Interna: Producto --}}
                                    <div style="background:#ffffff; border:1.5px solid {{ $color['border'] }}; border-radius:10px; flex:1; min-width:150px; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.06);">
                                        <div style="background:{{ $color['icon_bg'] }}; padding:7px 12px; font-size:13px; font-weight:800; color:{{ $color['header'] }};">
                                            {{ $nombreProducto }}
                                        </div>
                                        <div style="display:flex; flex-direction:column;">
                                            @foreach($presentacionesProd as $presentacion)
                                                <label class="menu-item-label cat-{{ Str::slug($categoria) }}" style="display:flex; align-items:center; justify-content:space-between; padding:9px 12px; cursor:pointer; transition:all 0.15s; background:#ffffff; border-top:1px solid #f3f4f6;">
                                                    <div style="display:flex; align-items:center; gap:8px;">
                                                        <input type="checkbox" name="presentaciones[]" value="{{ $presentacion->id_presentacion }}" class="menu-check cat-{{ Str::slug($categoria) }}" style="width:16px;height:16px;accent-color:{{ $color['border'] }};cursor:pointer;">
                                                        <span style="font-size:13px; font-weight:600; color:#374151;">{{ $presentacion->tipoPresentacion->nombre ?? 'Normal' }}</span>
                                                    </div>
                                                    <span style="font-size:13px; font-weight:800; color:{{ $color['header'] }}; white-space:nowrap; margin-left:4px;">Bs. {{ number_format($presentacion->precio_venta, 0) }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    </div>
                </div>

                {{-- Botón guardar --}}
                <div style="padding:16px 24px; border-top:1px solid #f3f4f6; background:#f9fafb; display:flex; justify-content:flex-end; align-items:center; gap:12px;">
                    <span id="contador-seleccionados" style="font-size:13px;color:#6b7280;font-weight:600;">0 platos seleccionados</span>
                    <button type="submit" style="display:inline-flex;align-items:center;gap:8px;background:#ea580c;color:#fff;padding:12px 24px;border-radius:10px;font-size:15px;font-weight:800;border:none;cursor:pointer;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                        Guardar Menú del Día
                    </button>
                </div>
            </form>
        </div>
        @endif

        {{-- ===== STOCK DEL DÍA ===== --}}
        <div style="background:#ffffff; border-radius:16px; border:1px solid #f3f4f6; box-shadow:0 1px 3px rgba(0,0,0,0.06); overflow:hidden;">
            {{-- Header --}}
            <div style="background:#1f2937; padding:16px 24px; display:flex; align-items:center; justify-content:space-between;">
                <div style="display:flex; align-items:center; gap:10px;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:20px;height:20px;color:#f97316;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                    <span style="font-size:16px;font-weight:800;color:#ffffff;">Stock del Día</span>
                    <span style="font-size:12px;color:#9ca3af;font-weight:500;">— Define cuántas porciones/unidades estarán disponibles hoy</span>
                </div>
                @if($menu)
                    <a href="{{ route('pos.index') }}" style="display:inline-flex;align-items:center;gap:6px;background:#ea580c;color:#fff;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:700;text-decoration:none;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:15px;height:15px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        Ir al POS a Tomar Pedidos
                    </a>
                @endif
            </div>

            @if(!$menu || $menu->items->isEmpty())
                <div style="padding:60px 24px; text-align:center;">
                    <div style="width:64px;height:64px;background:#f0fdf4;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:32px;height:32px;color:#16a34a;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                    </div>
                    <p style="font-size:18px;font-weight:700;color:#1f2937;margin:0;">No hay un Menú del Día activo.</p>
                    <p style="font-size:14px;color:#6b7280;margin:8px 0 0 0;">Crea y activa un menú en el panel superior para configurar el stock del día.</p>
                </div>
            @else
                @php
                    $stockPorCat = $menu->items->groupBy(function($item) {
                        return $item->presentacion->producto->categoria->descripcion ?? 'Sin categoría';
                    });
                    $esBebida = fn($cat) => str_contains(strtolower($cat), 'bebida') || str_contains(strtolower($cat), 'refresco') || str_contains(strtolower($cat), 'jugo');
                @endphp

                <form action="{{ route('menu.stock') }}" method="POST" id="form-stock">
                    @csrf
                    <input type="hidden" name="idmenu" value="{{ $menu->idmenu }}">

                    {{-- Barra de acción global --}}
                    <div style="padding:16px 24px; background:#f9fafb; border-bottom:1px solid #e5e7eb; display:flex; align-items:center; gap:16px; flex-wrap:wrap;">
                        <div style="display:flex;align-items:center;gap:8px;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;color:#6b7280;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            <span style="font-size:13px;font-weight:700;color:#374151;">Aplicar a todos los platos:</span>
                        </div>
                        <div style="display:flex;align-items:center;gap:6px;">
                            <input type="number" id="stock-global" min="0" value="100" style="width:80px;border:1.5px solid #d1d5db;border-radius:8px;padding:7px 10px;font-size:14px;font-weight:700;text-align:center;outline:none;">
                            <span style="font-size:13px;color:#6b7280;">porciones</span>
                            <button type="button" onclick="aplicarGlobal()" style="background:#1f2937;color:#fff;border:none;padding:8px 16px;border-radius:8px;font-size:13px;font-weight:700;cursor:pointer;">✓ Aplicar</button>
                        </div>
                        <div style="margin-left:auto; display:flex; align-items:center; gap:8px;">
                            <span id="total-porciones" style="font-size:13px;color:#6b7280;font-weight:600;">Total: calculando...</span>
                        </div>
                    </div>

                    {{-- Grid de Categorías --}}
                    <div style="padding:20px 24px; display:flex; flex-wrap:wrap; gap:20px; align-items:flex-start;">
                        @foreach($stockPorCat as $catNombre => $catItems)
                            @php
                                $color     = getColorCat($catNombre, $coloresCategoria);
                                $iconPath  = getIconCat($catNombre, $iconosCategoria);
                                $esBeb     = $esBebida($catNombre);
                                $prodsCat  = $catItems->groupBy(fn($i) => $i->presentacion->producto->nombre);
                            @endphp

                            {{-- Caja Categoría --}}
                            <div style="background:#f8f9fa; border:2px solid {{ $color['border'] }}; border-radius:16px; width:420px; overflow:hidden; flex-shrink:0; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
                                {{-- Header --}}
                                <div style="background:{{ $color['header'] }}; padding:13px 18px; display:flex; align-items:center; gap:10px;">
                                    <div style="width:32px;height:32px;background:rgba(255,255,255,0.2);border-radius:8px;display:flex;align-items:center;justify-content:center;">
                                        <svg xmlns="http://www.w3.org/2000/svg" style="width:17px;height:17px;color:#fff;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                                    </div>
                                    <div>
                                        <div style="font-size:16px;font-weight:800;color:#fff;">{{ $catNombre }}</div>
                                        <div style="font-size:11px;color:rgba(255,255,255,0.75);">{{ $prodsCat->count() }} productos · {{ $catItems->count() }} presentaciones</div>
                                    </div>
                                    @if($esBeb)
                                        <span style="margin-left:auto;background:rgba(255,255,255,0.2);color:#fff;font-size:10px;font-weight:700;padding:3px 8px;border-radius:20px;">🧃 Bebidas</span>
                                    @endif
                                </div>

                                {{-- Productos dentro --}}
                                <div style="padding:12px; display:flex; flex-wrap:wrap; gap:10px; background:{{ $color['bg'] }};">
                                    @foreach($prodsCat as $nomProd => $itemsProd)
                                        <div style="background:#fff; border:1.5px solid {{ $color['border'] }}; border-radius:10px; flex:1; min-width:170px; overflow:hidden; box-shadow:0 1px 3px rgba(0,0,0,0.06);">
                                            <div style="background:{{ $color['icon_bg'] }}; padding:7px 12px; font-size:13px; font-weight:800; color:{{ $color['header'] }};">
                                                {{ $nomProd }}
                                            </div>
                                            <div style="display:flex;flex-direction:column;">
                                                @foreach($itemsProd as $item)
                                                    @php
                                                        $pres   = $item->presentacion;
                                                        $stock  = $item->stock_diario ?? 100;
                                                        $oferta = $item->precio_oferta;
                                                        $presId = $pres->id_presentacion;
                                                        $tipNom = $pres->tipoPresentacion->nombre ?? 'Normal';
                                                        $precio = $pres->precio_venta;
                                                        $stockRealAlmacen = $pres->producto->almacen->stock ?? 0;
                                                    @endphp
                                                    <div style="padding:10px 12px; border-top:1px solid #f3f4f6; background:#fff;" class="stock-row">
                                                        <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-bottom:6px;">
                                                            <span style="font-size:13px;font-weight:700;color:#374151;">{{ $tipNom }}</span>
                                                            <span style="font-size:12px;font-weight:800;color:{{ $color['header'] }};">Bs. {{ number_format($precio, 0) }}</span>
                                                        </div>

                                                        @if($esBeb)
                                                            {{-- Bebida embotellada vs jarra --}}
                                                            <div class="beb-ctrl" data-pres="{{ $presId }}" data-stock="{{ $stock }}">
                                                                {{-- Toggle tipo --}}
                                                                <div style="display:flex;gap:6px;margin-bottom:8px;">
                                                                    <button type="button" onclick="setBebidaTipo(this, 'botella')" class="btn-tipo-botella" style="flex:1;border:none;padding:5px 4px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;background:{{ $color['border'] }};color:#fff;">🍾 Botella</button>
                                                                    <button type="button" onclick="setBebidaTipo(this, 'jarra')" class="btn-tipo-jarra" style="flex:1;border:none;padding:5px 4px;border-radius:6px;font-size:11px;font-weight:700;cursor:pointer;background:#f3f4f6;color:#374151;">🫙 Jarra</button>
                                                                </div>

                                                                {{-- Botella --}}
                                                                <div class="beb-botella">
                                                                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:6px;">
                                                                        <div>
                                                                            <div style="font-size:10px;color:#6b7280;font-weight:700;margin-bottom:3px;">Almacén</div>
                                                                            <input type="number" class="input-almacen" oninput="calcBotella(this)" min="0" value="0" style="width:100%;border:1.5px solid #e5e7eb;border-radius:6px;padding:5px 8px;font-size:13px;font-weight:700;text-align:center;box-sizing:border-box;outline:none;">
                                                                        </div>
                                                                        <div>
                                                                            <div style="font-size:10px;color:#6b7280;font-weight:700;margin-bottom:3px;">Refrigerador</div>
                                                                            <input type="number" class="input-refri" oninput="calcBotella(this)" min="0" value="0" style="width:100%;border:1.5px solid #e5e7eb;border-radius:6px;padding:5px 8px;font-size:13px;font-weight:700;text-align:center;box-sizing:border-box;outline:none;">
                                                                        </div>
                                                                    </div>
                                                                    <div style="background:#f0fdf4;border-radius:6px;padding:5px 10px;display:flex;justify-content:space-between;align-items:center;">
                                                                        <span style="font-size:11px;color:#16a34a;font-weight:700;">Stock en Almacén:</span>
                                                                        <span class="lbl-total-botella" style="font-size:14px;font-weight:900;color:#16a34a;">{{ $stockRealAlmacen }}</span>
                                                                    </div>
                                                                    <div style="margin-top:6px;">
                                                                        <div style="font-size:10px;color:#6b7280;font-weight:700;margin-bottom:3px;">Poner en venta hoy (Máx: {{ $stockRealAlmacen }})</div>
                                                                        <input type="number" class="input-total-botella stock-input" oninput="if(this.value > {{ $stockRealAlmacen }}){ alert('Solo tienes {{ $stockRealAlmacen }} en almacén'); this.value = {{ $stockRealAlmacen }}; } syncRealStock(this);" min="0" max="{{ $stockRealAlmacen }}" value="{{ $stock }}" data-pres="{{ $presId }}" style="width:100%;border:2px solid {{ $color['border'] }};border-radius:6px;padding:6px 8px;font-size:14px;font-weight:800;text-align:center;box-sizing:border-box;outline:none;">
                                                                    </div>
                                                                </div>

                                                                {{-- Jarra --}}
                                                                <div class="beb-jarra" style="display:none;">
                                                                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:6px;margin-bottom:6px;">
                                                                        <div>
                                                                            <div style="font-size:10px;color:#6b7280;font-weight:700;margin-bottom:3px;">Jarras a preparar</div>
                                                                            <input type="number" class="input-jarras" oninput="calcJarra(this)" min="0" value="0" style="width:100%;border:1.5px solid #e5e7eb;border-radius:6px;padding:5px 8px;font-size:13px;font-weight:700;text-align:center;box-sizing:border-box;outline:none;">
                                                                        </div>
                                                                        <div>
                                                                            <div style="font-size:10px;color:#6b7280;font-weight:700;margin-bottom:3px;">Vasos por jarra</div>
                                                                            <input type="number" class="input-vasos" oninput="calcJarra(this)" min="1" value="8" style="width:100%;border:1.5px solid #e5e7eb;border-radius:6px;padding:5px 8px;font-size:13px;font-weight:700;text-align:center;box-sizing:border-box;outline:none;">
                                                                        </div>
                                                                    </div>
                                                                    <div style="background:#eff6ff;border-radius:6px;padding:5px 10px;display:flex;justify-content:space-between;align-items:center;">
                                                                        <span style="font-size:11px;color:#1d4ed8;font-weight:700;">= Vasos disponibles:</span>
                                                                        <span class="lbl-total-jarra" style="font-size:14px;font-weight:900;color:#1d4ed8;">0</span>
                                                                    </div>
                                                                </div>

                                                                {{-- Input oculto real que se envía --}}
                                                                <input type="hidden" class="input-real-stock" value="{{ $stock }}" name="stocks[{{ $presId }}]">
                                                            </div>
                                                        @else
                                                            {{-- Plato sólido: solo un input de porciones --}}
                                                            <div style="display:flex;align-items:center;gap:8px;">
                                                                <div style="display:flex;align-items:center;border:2px solid {{ $color['border'] }};border-radius:8px;overflow:hidden;background:#f9fafb;flex:1;">
                                                                    <button type="button" onclick="ajustarStock(this,-1)" style="width:34px;height:34px;background:#f3f4f6;border:none;cursor:pointer;font-size:18px;font-weight:700;color:#374151;">−</button>
                                                                    <input type="number" name="stocks[{{ $presId }}]" min="0" value="{{ $stock }}" class="stock-input" data-pres="{{ $presId }}" oninput="actualizarTotal()" style="flex:1;height:34px;border:none;text-align:center;font-size:14px;font-weight:800;color:#1f2937;outline:none;padding:0;background:#fff;">
                                                                    <button type="button" onclick="ajustarStock(this,+1)" style="width:34px;height:34px;background:#f3f4f6;border:none;cursor:pointer;font-size:18px;font-weight:700;color:#374151;">+</button>
                                                                </div>
                                                                <span style="font-size:11px;color:#6b7280;white-space:nowrap;">porciones</span>
                                                            </div>
                                                            {{-- Campo opcional precio oferta --}}
                                                            <div style="margin-top:6px;display:flex;align-items:center;gap:6px;">
                                                                <span style="font-size:10px;color:#6b7280;font-weight:700;white-space:nowrap;">Oferta (Bs.):</span>
                                                                <input type="number" name="precio_oferta[{{ $presId }}]" min="0" step="0.5" value="{{ $oferta ?? '' }}" placeholder="—" style="flex:1;border:1px solid #e5e7eb;border-radius:6px;padding:4px 8px;font-size:12px;outline:none;">
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Footer guardar --}}
                    <div style="padding:16px 24px; border-top:1px solid #f3f4f6; background:#f9fafb; display:flex; align-items:center; justify-content:space-between; gap:16px;">
                        <div style="font-size:13px;color:#6b7280;font-weight:600;">
                            <span id="resumen-stock">Total porciones configuradas: calculando...</span>
                        </div>
                        <button type="submit" style="display:inline-flex;align-items:center;gap:8px;background:#1f2937;color:#fff;padding:12px 28px;border-radius:10px;font-size:15px;font-weight:800;border:none;cursor:pointer;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                            Guardar Stock del Día
                        </button>
                    </div>
                </form>
            @endif
        </div>


   
    @push('scripts')
    <script>
        // ── Menú crear: checkbox visual ───────────────────────────────────────
        document.addEventListener('DOMContentLoaded', () => {
            actualizarContador();

            document.querySelectorAll('input[name="presentaciones[]"]').forEach(cb => {
                cb.addEventListener('change', function() {
                    const lbl = this.closest('label');
                    if (this.checked) {
                        lbl.style.background  = 'rgba(255,255,255,0.6)';
                    } else {
                        lbl.style.background  = 'transparent';
                    }
                    contarSeleccionados();
                });
            });
        });

        function contarSeleccionados() {
            const total = document.querySelectorAll('input[name="presentaciones[]"]:checked').length;
            const el = document.getElementById('contador-seleccionados');
            if (el) el.textContent = total + ' platos seleccionados';
        }

        // ── Toggle categoría completa ─────────────────────────────────────────
        function toggleCategoria(claseCategoria) {
            const checks = document.querySelectorAll('input.menu-check.' + claseCategoria);
            const btn    = document.getElementById('btn-' + claseCategoria);
            const todosChecked = Array.from(checks).every(c => c.checked);

            checks.forEach(cb => {
                cb.checked = !todosChecked;
                cb.dispatchEvent(new Event('change'));
            });
            btn.textContent = todosChecked ? 'Seleccionar todas' : 'Deseleccionar todas';
        }

        // ── Clonar menú anterior ──────────────────────────────────────────────
        function cargarMenuAnterior() {
            const idsAnteriores = @json($idsUltimoMenu ?? []);
            if (idsAnteriores.length === 0) { alert('No hay ítems en el menú anterior.'); return; }

            document.querySelectorAll('input[name="presentaciones[]"]').forEach(cb => {
                cb.checked = false;
                cb.dispatchEvent(new Event('change'));
            });
            let marcados = 0;
            document.querySelectorAll('input[name="presentaciones[]"]').forEach(cb => {
                if (idsAnteriores.includes(parseInt(cb.value))) {
                    cb.checked = true;
                    cb.dispatchEvent(new Event('change'));
                    marcados++;
                }
            });
            const btn = document.getElementById('btn-clonar');
            if (btn) {
                const orig = btn.innerHTML;
                btn.innerHTML = `✓ Se marcaron ${marcados} platos`;
                btn.style.background = '#065f46';
                btn.style.color = '#d1fae5';
                setTimeout(() => { btn.innerHTML = orig; btn.style.background = '#374151'; btn.style.color = '#d1d5db'; }, 3000);
            }
        }

        // ── Funciones de Stock de Bebidas y Platos ───────────────────────────
        function ajustarStock(btn, delta) {
            const input = btn.parentElement.querySelector('input.stock-input');
            const max = parseInt(input.getAttribute('max')) || Infinity;
            const nuevo = Math.max(0, Math.min(max, (parseInt(input.value) || 0) + delta));
            input.value = nuevo;
            if (nuevo === max && delta > 0 && max !== Infinity) {
                alert('Stock máximo en almacén alcanzado.');
            }
            actualizarTotal();
        }

        function actualizarTotal() {
            let total = 0;
            document.querySelectorAll('input.stock-input').forEach(i => {
                total += parseInt(i.value) || 0;
            });
            const el = document.getElementById('resumen-stock');
            if (el) el.textContent = `Total porciones configuradas: ${total}`;
        }

        function aplicarGlobal() {
            const val = document.getElementById('stock-global').value;
            document.querySelectorAll('input.stock-input').forEach(i => {
                const max = parseInt(i.getAttribute('max')) || Infinity;
                i.value = Math.min(max, parseInt(val) || 0);
            });
            actualizarTotal();
        }

        function setBebidaTipo(btn, tipo) {
            const container = btn.closest('.beb-ctrl');
            const bot = container.querySelector('.beb-botella');
            const jar = container.querySelector('.beb-jarra');
            const btnBot = container.querySelector('.btn-tipo-botella');
            const btnJar = container.querySelector('.btn-tipo-jarra');
            
            if (tipo === 'botella') {
                bot.style.display = 'block';
                jar.style.display = 'none';
                btnBot.style.background = '#e5e7eb'; // color border
                btnBot.style.color = '#fff';
                btnJar.style.background = '#f3f4f6';
                btnJar.style.color = '#374151';
            } else {
                bot.style.display = 'none';
                jar.style.display = 'block';
                btnJar.style.background = '#e5e7eb';
                btnJar.style.color = '#fff';
                btnBot.style.background = '#f3f4f6';
                btnBot.style.color = '#374151';
            }
        }

        function calcBotella(input) {
            const container = input.closest('.beb-botella');
            const alm = parseInt(container.querySelector('.input-almacen').value) || 0;
            const ref = parseInt(container.querySelector('.input-refri').value) || 0;
            const tot = alm + ref;
            container.querySelector('.lbl-total-botella').textContent = tot;
        }

        function calcJarra(input) {
            const container = input.closest('.beb-jarra');
            const jarras = parseInt(container.querySelector('.input-jarras').value) || 0;
            const vasos = parseInt(container.querySelector('.input-vasos').value) || 0;
            const tot = jarras * vasos;
            container.querySelector('.lbl-total-jarra').textContent = tot;
            
            // Asignar al input oculto
            const ctrl = input.closest('.beb-ctrl');
            ctrl.querySelector('.input-real-stock').value = tot;
        }

        function syncRealStock(input) {
            const ctrl = input.closest('.beb-ctrl');
            if (ctrl) {
                ctrl.querySelector('.input-real-stock').value = input.value;
            }
            actualizarTotal();
        }

        // Ejecutar cálculo inicial
        document.addEventListener('DOMContentLoaded', () => {
            actualizarTotal();
        });

    </script>
    @endpush
</x-app-layout>
