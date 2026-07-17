<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-orange-600 rounded-lg flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 11l19-9-9 19-2-8-8-2z"/></svg>
            </div>
            <div>
                <h2 class="font-extrabold text-2xl text-slate-800 leading-tight">Gestión Menú del Día</h2>
                <p class="text-sm text-slate-500">Configura y activa los platos disponibles para este turno en 3 sencillos pasos</p>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div id="alert-ok" class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-600 text-emerald-800 rounded-r-lg flex justify-between items-center shadow-sm">
            <div class="flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                <span class="font-semibold">{{ session('success') }}</span>
            </div>
            <button onclick="document.getElementById('alert-ok').remove()" class="text-emerald-600 hover:text-emerald-800 font-bold text-xl">&times;</button>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-600 text-red-800 rounded-r-lg flex items-center gap-2 shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            <span class="font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    @php
        // Agrupar presentaciones por categoría del producto
        $porCategoria = $presentaciones->groupBy(function($p) {
            return $p->producto->categoria->descripcion ?? 'Sin categoría';
        });

        // Colores por categoría (usando Tailwind hex o clases, mantendremos el estilo anterior)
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

    {{-- Banner de Estado del Menú (Siempre visible) --}}
    <div class="mb-6 rounded-2xl p-5 flex items-center justify-between gap-4 shadow-sm border {{ $menu ? 'bg-white border-emerald-200' : 'bg-orange-50 border-orange-200' }}">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl flex items-center justify-center shrink-0 {{ $menu ? 'bg-emerald-100' : 'bg-orange-200' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 {{ $menu ? 'text-emerald-600' : 'text-orange-700' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-widest mb-1 {{ $menu ? 'text-emerald-700' : 'text-orange-700' }}">Menú Activo Hoy</p>
                <p class="text-xl font-black m-0 text-slate-800">
                    {{ $menu ? $menu->nombre_menu : 'Sin menú configurado' }}
                </p>
                @if($menu)
                    <p class="text-sm text-slate-500 mt-1">
                        {{ \Carbon\Carbon::parse($menu->fecha)->translatedFormat('l, d \d\e F \d\e Y') }}
                        &nbsp;·&nbsp; {{ $menu->items->count() }} platos seleccionados
                    </p>
                @endif
            </div>
        </div>
        @if($menu)
            <div class="bg-emerald-500 text-white px-4 py-2 rounded-lg text-sm font-bold flex items-center gap-2 shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                EN CURSO
            </div>
        @else
            <div class="bg-orange-200 text-orange-800 px-4 py-2 rounded-lg text-sm font-bold shrink-0">
                INACTIVO
            </div>
        @endif
    </div>

    {{-- Contenedor Principal (Wizard) --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        {{-- Barra de Navegación de Pestañas --}}
        <div class="flex flex-col sm:flex-row overflow-x-auto border-b border-slate-200 bg-slate-50">
            <button data-tab="tab-config" onclick="switchTab('tab-config')" class="tab-btn flex-1 text-center px-5 py-4 text-sm font-bold border-b-2 transition-all duration-150 whitespace-nowrap {{ !$menu ? 'border-orange-500 text-orange-600 bg-white' : 'border-transparent text-slate-500 hover:text-slate-800 hover:bg-white' }}">
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full {{ !$menu ? 'bg-orange-100 text-orange-600' : 'bg-slate-200 text-slate-500' }} mr-2 badge-num">1</span> 
                Configurar Menú
            </button>
            <button data-tab="tab-pollos" onclick="switchTab('tab-pollos')" class="tab-btn flex-1 text-center px-5 py-4 text-sm font-bold border-b-2 transition-all duration-150 whitespace-nowrap border-transparent text-slate-500 hover:text-slate-800 hover:bg-white disabled:opacity-50 disabled:cursor-not-allowed" {{ !$menu ? 'disabled' : '' }}>
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-200 text-slate-500 mr-2 badge-num">2</span> 
                Pollos & Distribución
            </button>
            <button data-tab="tab-stock" onclick="switchTab('tab-stock')" class="tab-btn flex-1 text-center px-5 py-4 text-sm font-bold border-b-2 transition-all duration-150 whitespace-nowrap border-transparent text-slate-500 hover:text-slate-800 hover:bg-white disabled:opacity-50 disabled:cursor-not-allowed" {{ !$menu ? 'disabled' : '' }}>
                <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-slate-200 text-slate-500 mr-2 badge-num">3</span> 
                Stock de Bebidas/Extras
            </button>
        </div>

        {{-- CONTENIDO DE LAS PESTAÑAS --}}
        <div class="p-0">
            
            {{-- ===== PESTAÑA 1: CONFIGURAR MENÚ ===== --}}
            <div id="tab-config" class="tab-content {{ !$menu ? 'block' : 'hidden' }}">
                @if(auth()->user()->rol === 'Admin')
                <div class="bg-white">
                    <div class="bg-slate-800 p-4 px-6 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            <span class="text-base font-bold">Paso 1: Crear / Actualizar Menú</span>
                        </div>
                        @if($ultimoMenu && (!$menu || $menu->idmenu !== $ultimoMenu->idmenu))
                            <button type="button" onclick="cargarMenuAnterior()" id="btn-clonar" class="flex items-center gap-2 bg-slate-700 hover:bg-slate-600 text-slate-200 border border-slate-600 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2"/></svg>
                                Reutilizar menú anterior
                            </button>
                        @endif
                    </div>

                    <form action="{{ route('menu.store') }}" method="POST" onsubmit="localStorage.setItem('menu_active_tab', 'tab-pollos')">
                        @csrf
                        <div class="p-6 border-b border-slate-100 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Nombre del menú *</label>
                                <input type="text" name="nombre_menu" value="{{ old('nombre_menu', $menu ? $menu->nombre_menu : '') }}" required
                                    placeholder="Ej: Menú Miércoles 25 de Junio"
                                    class="w-full border-slate-300 rounded-lg focus:ring-orange-500 focus:border-orange-500 shadow-sm text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-slate-700 mb-2">Fecha *</label>
                                <input type="date" name="fecha" value="{{ old('fecha', $menu ? $menu->fecha : now()->format('Y-m-d')) }}" required
                                    class="w-full border-slate-300 rounded-lg focus:ring-orange-500 focus:border-orange-500 shadow-sm text-sm">
                            </div>
                            <div class="flex items-center gap-2 pb-2">
                                <input type="hidden" name="activo" value="0">
                                <input type="checkbox" id="activo" name="activo" value="1" {{ old('activo', $menu ? $menu->activo : 1) ? 'checked' : '' }}
                                    class="w-5 h-5 text-orange-600 rounded border-slate-300 focus:ring-orange-500 cursor-pointer">
                                <label for="activo" class="text-sm font-bold text-slate-700 cursor-pointer">Activar este menú</label>
                            </div>
                        </div>

                        <div class="p-6">
                            <p class="text-sm text-slate-500 mb-6">Selecciona los platos que estarán disponibles hoy:</p>

                            <div class="flex flex-wrap gap-6 items-start">
                            @foreach($porCategoria as $categoria => $items)
                                @php
                                    $color = getColorCat($categoria, $coloresCategoria);
                                    $iconPath = getIconCat($categoria, $iconosCategoria);
                                    $subcategorias = $items->groupBy(function($p) { return $p->producto->subcategoria->nombre ?? 'General'; });
                                @endphp
                                
                                <div class="bg-slate-50 border-2 rounded-xl w-full shrink-0 overflow-hidden shadow-sm" style="max-width: 420px; border-color: {{ $color['border'] }}">
                                    <div class="p-3.5 flex items-center justify-between" style="background: {{ $color['header'] }}">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-lg flex items-center justify-center bg-white/20">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                                            </div>
                                            <div>
                                                <div class="text-lg font-extrabold text-white leading-tight">{{ $categoria }}</div>
                                                <div class="text-xs text-white/80 mt-0.5">{{ $items->count() }} presentaciones en total</div>
                                            </div>
                                        </div>
                                        <button type="button" onclick="toggleCategoria('cat-{{ Str::slug($categoria) }}')" class="bg-white/10 hover:bg-white/20 text-white border border-white/40 px-2.5 py-1 rounded-md text-xs font-bold transition-colors whitespace-nowrap">
                                            ✓ Todo
                                        </button>
                                    </div>

                                    <div class="p-3 flex flex-col gap-3.5" style="background: {{ $color['bg'] }}">
                                        @foreach($subcategorias as $subNombre => $subItems)
                                            @php
                                                $productosCat = $subItems->groupBy(function($p) { return $p->producto->nombre; });
                                            @endphp
                                            <div class="pl-3 border-l-4" style="border-color: {{ $color['border'] }}">
                                                <div class="text-sm font-extrabold mb-2" style="color: {{ $color['header'] }}">{{ $subNombre }}</div>
                                                <div class="flex flex-wrap gap-2.5">
                                                    @foreach($productosCat as $nombreProducto => $presentacionesProd)
                                                        <div class="bg-white border-2 rounded-lg flex-1 overflow-hidden shadow-sm" style="min-width: 160px; border-color: {{ $color['border'] }}">
                                                            <div class="px-3 py-1.5 text-sm font-extrabold" style="background: {{ $color['icon_bg'] }}; color: {{ $color['header'] }}">
                                                                {{ $nombreProducto }}
                                                            </div>
                                                            <div class="flex flex-col">
                                                                @foreach($presentacionesProd as $presentacion)
                                                                    @php 
                                                                        $isChecked = $menu ? $menu->items->contains('id_presentacion', $presentacion->id_presentacion) : false;
                                                                    @endphp
                                                                    <label class="menu-item-label cat-{{ Str::slug($categoria) }} flex items-center justify-between px-3 py-2 cursor-pointer transition-colors border-t border-slate-100 hover:bg-slate-50" style="background: {{ $isChecked ? 'rgba(0,0,0,0.03)' : 'transparent' }}">
                                                                        <div class="flex items-center gap-2.5">
                                                                            <input type="checkbox" name="presentaciones[]" value="{{ $presentacion->id_presentacion }}" class="menu-check cat-{{ Str::slug($categoria) }} w-4 h-4 rounded" style="accent-color: {{ $color['border'] }}" {{ $isChecked ? 'checked' : '' }}>
                                                                            <span class="text-sm font-semibold text-slate-700">{{ $presentacion->tipoPresentacion->nombre ?? 'Normal' }}</span>
                                                                        </div>
                                                                        <span class="text-sm font-extrabold ml-2" style="color: {{ $color['header'] }}">Bs. {{ number_format($presentacion->precio_venta, 0) }}</span>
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
                            @endforeach
                            </div>
                        </div>

                        <div class="p-4 px-6 border-t border-slate-200 bg-slate-50 flex items-center justify-between">
                            <span id="contador-seleccionados" class="text-sm font-semibold text-slate-500">0 platos seleccionados</span>
                            <button type="submit" class="flex items-center gap-2 bg-orange-600 hover:bg-orange-700 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>
                                Guardar y Continuar al Paso 2
                            </button>
                        </div>
                    </form>
                </div>
                @else
                    <div class="p-8 text-center">
                        <p class="text-lg font-bold text-slate-800">No tienes permisos para crear o editar el menú.</p>
                        <p class="text-slate-500 mt-2">Solo los administradores pueden realizar esta acción.</p>
                    </div>
                @endif
            </div>

            {{-- ===== PESTAÑA 2: POLLOS & DISTRIBUCIÓN ===== --}}
            <div id="tab-pollos" class="tab-content {{ $menu ? 'block' : 'hidden' }}">
                @php
                    $tiposConPresas = collect();
                    if($menu) {
                        foreach($menu->items as $item) {
                            $tp = $item->presentacion->tipoPresentacion ?? null;
                            if($tp && $tp->presas_por_unidad > 0) {
                                $tiposConPresas->put($item->id_presentacion, [
                                    'nombre'    => $item->presentacion->producto->nombre ?? '',
                                    'tipo'      => $tp->nombre,
                                    'presas'    => $tp->presas_por_unidad,
                                    'stock_act' => $item->stock_diario,
                                ]);
                            }
                        }
                    }
                @endphp

                <div class="bg-white">
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center text-xl shrink-0"></div>
                            <div>
                                <h3 class="text-lg font-extrabold text-slate-800">Paso 2: Pollos del Día</h3>
                                <p class="text-sm text-slate-500 mt-0.5">Ingresa los pollos disponibles y el sistema calcula cuántos platos puedes ofrecer</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Entrada de pollos --}}
                            <div class="bg-slate-50 rounded-xl p-5 border border-slate-200">
                                <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-3">Pollos enteros disponibles hoy</label>
                                <input type="number" id="inp-pollos" min="0" max="9999" value="{{ $menu?->nro_pollos ?? 0 }}"
                                    class="w-full bg-white border-2 border-slate-300 rounded-lg px-4 py-3 text-3xl font-black text-orange-600 text-center focus:border-orange-500 focus:ring-0 shadow-sm"
                                    oninput="calcularPreview(this.value)">
                                <p class="text-xs text-slate-500 mt-2 text-center">1 pollo = 8 presas</p>

                                <div class="mt-4 bg-white border border-slate-200 rounded-lg p-4 flex justify-between items-center shadow-sm">
                                    <span class="text-sm font-bold text-slate-600">Presas totales generadas:</span>
                                    <span id="txt-presas-total" class="text-2xl font-black text-orange-600">{{ ($menu?->nro_pollos ?? 0) * 8 }}</span>
                                </div>
                            </div>

                            {{-- Distribución por presentación --}}
                            <div class="bg-slate-50 rounded-xl p-5 border border-slate-200 flex flex-col">
                                <div class="flex justify-between items-center mb-4">
                                    <h4 class="text-xs font-bold text-slate-600 uppercase tracking-wider m-0">Distribución de Platos</h4>
                                    <span id="lbl-presas-restantes" class="text-xs font-bold text-emerald-700 bg-emerald-100 px-3 py-1 rounded-full border border-emerald-200">Libres: 0</span>
                                </div>
                                
                                @if($menu && $tiposConPresas->count() > 0)
                                    <div id="preview-presas" class="flex flex-col gap-2 flex-1 overflow-y-auto pr-2">
                                        @foreach($tiposConPresas as $id_pres => $datos)
                                        <div class="bg-white rounded-lg p-3 flex items-center justify-between border border-slate-200 shadow-sm" data-pres="{{ $id_pres }}" data-presas="{{ $datos['presas'] }}">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold text-slate-800 text-sm">{{ $datos['nombre'] }}</span>
                                                    <span class="bg-slate-200 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded-full">{{ $datos['tipo'] }}</span>
                                                </div>
                                                <p class="text-xs text-slate-500 mt-1">{{ $datos['presas'] }} {{ $datos['presas'] == 1 ? 'presa' : 'presas' }} por plato</p>
                                            </div>
                                            <div class="shrink-0">
                                                <input type="number" class="inp-stock-asignado w-20 bg-white border border-slate-300 rounded-lg p-1.5 text-lg font-black text-emerald-600 text-center focus:border-emerald-500 focus:ring-0 shadow-sm" min="0" value="{{ $datos['stock_act'] ?? 0 }}" oninput="recalcularRestantes()">
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                @elseif($menu)
                                    <div class="flex-1 flex flex-col items-center justify-center text-center p-6 border-2 border-dashed border-slate-300 rounded-lg">
                                        <p class="text-sm text-slate-500 mb-2">Ningún plato del menú tiene presas configuradas.</p>
                                        <a href="{{ route('setup.index', ['tab'=>'tipospres']) }}" class="text-orange-600 font-bold hover:underline">Configurar presas en Setup →</a>
                                    </div>
                                @else
                                    <div class="flex-1 flex items-center justify-center text-center p-6">
                                        <p class="text-sm text-slate-500">Crea un menú del día primero en el Paso 1.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if($menu)
                    <div class="p-4 px-6 border-t border-slate-200 bg-slate-50 flex justify-end">
                        <form action="{{ route('menu.stock') }}" method="POST" id="form-pollos-stock" onsubmit="return syncPollosAntesDeGuardar(event)">
                            @csrf
                            <input type="hidden" name="idmenu" value="{{ $menu->idmenu }}">
                            <button type="submit" class="flex items-center gap-2 bg-orange-600 hover:bg-orange-700 text-white px-6 py-2.5 rounded-lg text-sm font-bold shadow-sm transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Guardar y Continuar al Paso 3
                            </button>
                        </form>
                    </div>
                    @endif
                </div>
            </div>

            {{-- ===== PESTAÑA 3: STOCK DEL DÍA ===== --}}
            <div id="tab-stock" class="tab-content {{ $menu ? 'block' : 'hidden' }}">
                <div class="bg-white">
                    <div class="p-6 pb-4 border-b border-slate-100 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-extrabold text-slate-800">Paso 3: Stock de Bebidas y Extras</h3>
                                <p class="text-sm text-slate-500 mt-0.5">Define cuántas porciones estarán disponibles hoy (excluye pollos)</p>
                            </div>
                        </div>
                        @if($menu)
                            <a href="{{ route('pos.index') }}" class="flex items-center gap-2 bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-bold shadow-sm transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                Ir al POS
                            </a>
                        @endif
                    </div>

                    @if(!$menu || $menu->items->isEmpty())
                        <div class="p-16 text-center">
                            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                            </div>
                            <p class="text-lg font-bold text-slate-800">Completa el Paso 1 primero.</p>
                            <p class="text-sm text-slate-500 mt-2">No hay un menú configurado para definir su stock.</p>
                        </div>
                    @else
                        @php
                            // Filtramos los items que ya se gestionan en el panel de Pollos
                            $itemsParaGrid = $menu->items->filter(function($item) {
                                $tp = $item->presentacion->tipoPresentacion ?? null;
                                return !($tp && $tp->presas_por_unidad > 0);
                            });
                            
                            $stockPorCat = $itemsParaGrid->groupBy(function($item) {
                                return $item->presentacion->producto->categoria->descripcion ?? 'Sin categoría';
                            });
                            $esBebida = fn($cat) => str_contains(strtolower($cat), 'bebida') || str_contains(strtolower($cat), 'refresco') || str_contains(strtolower($cat), 'jugo');
                        @endphp

                        @if($itemsParaGrid->isEmpty())
                            <div class="p-12 text-center text-slate-500">
                                <p>Todos los platos seleccionados son en base a pollo. ¡Ya terminaste!</p>
                            </div>
                        @else
                            <form action="{{ route('menu.stock') }}" method="POST" id="form-stock">
                                @csrf
                                <input type="hidden" name="idmenu" value="{{ $menu->idmenu }}">

                                {{-- Barra de acción global --}}
                                <div class="px-6 py-3 bg-slate-50 border-b border-slate-200 flex flex-wrap items-center gap-4">
                                    <div class="flex items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        <span class="text-sm font-bold text-slate-700">Aplicar a todos:</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="number" id="stock-global" min="0" value="100" class="w-20 border-slate-300 rounded-lg px-2.5 py-1.5 text-sm font-bold text-center focus:ring-orange-500 focus:border-orange-500">
                                        <span class="text-sm text-slate-500">porciones</span>
                                        <button type="button" onclick="aplicarGlobal()" class="bg-slate-900 hover:bg-slate-800 text-white px-3 py-1.5 rounded-lg text-xs font-bold shadow-sm transition-colors min-w-[84px]">✓ Aplicar</button>
                                    </div>
                                    <div class="ml-auto">
                                        <span id="total-porciones" class="text-sm font-bold text-slate-600 bg-slate-200 px-3 py-1 rounded-full">Total: calculando...</span>
                                    </div>
                                </div>

                                {{-- Grid de Categorías --}}
                                <div class="p-6 flex flex-wrap gap-6 items-start">
                                    @foreach($stockPorCat as $catNombre => $catItems)
                                        @php
                                            $color     = getColorCat($catNombre, $coloresCategoria);
                                            $iconPath  = getIconCat($catNombre, $iconosCategoria);
                                            $esBeb     = $esBebida($catNombre);
                                            $subcategorias = $catItems->groupBy(fn($i) => $i->presentacion->producto->subcategoria->nombre ?? 'General');
                                        @endphp

                                        <div class="bg-slate-50 border-2 rounded-xl w-full shrink-0 overflow-hidden shadow-sm" style="max-width: 420px; border-color: {{ $color['border'] }}">
                                            <div class="p-3.5 flex items-center justify-between" style="background: {{ $color['header'] }}">
                                                <div class="flex items-center gap-3">
                                                    <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-white/20">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $iconPath }}"/></svg>
                                                    </div>
                                                    <div>
                                                        <div class="text-base font-extrabold text-white leading-tight">{{ $catNombre }}</div>
                                                        <div class="text-[11px] text-white/80 mt-0.5">{{ $catItems->count() }} presentaciones</div>
                                                    </div>
                                                </div>
                                                @if($esBeb)
                                                    <span class="bg-white/20 text-white text-[10px] font-bold px-2.5 py-1 rounded-full">🧃 Bebidas</span>
                                                @endif
                                            </div>

                                            <div class="p-3 flex flex-col gap-3.5" style="background: {{ $color['bg'] }}">
                                                @foreach($subcategorias as $subNombre => $subItems)
                                                    @php
                                                        $prodsCat = $subItems->groupBy(fn($i) => $i->presentacion->producto->nombre);
                                                        $esJugoRefresco = stripos($subNombre, 'jugo') !== false || stripos($subNombre, 'zumo') !== false || stripos($subNombre, 'refresco') !== false;
                                                        $esGaseosa = stripos($subNombre, 'gaseosa') !== false || stripos($subNombre, 'gaseosas') !== false;
                                                    @endphp
                                                    <div class="pl-2.5 border-l-4" style="border-color: {{ $color['border'] }}">
                                                        <div class="text-sm font-extrabold mb-2" style="color: {{ $color['header'] }}">{{ $subNombre }}</div>
                                                        <div class="flex flex-wrap gap-2.5">
                                                            @foreach($prodsCat as $nomProd => $itemsProd)
                                                                <div class="bg-white border-2 rounded-lg flex-1 overflow-hidden shadow-sm" style="min-width: 200px; border-color: {{ $color['border'] }}">
                                                                    <div class="px-3 py-1.5 text-sm font-extrabold" style="background: {{ $color['icon_bg'] }}; color: {{ $color['header'] }}">
                                                                        {{ $nomProd }}
                                                                    </div>
                                                                    <div class="flex flex-col">
                                                                        @foreach($itemsProd as $item)
                                                                            @php
                                                                                $pres   = $item->presentacion;
                                                                                $stock  = $item->stock_diario ?? 100;
                                                                                $oferta = $item->precio_oferta;
                                                                                $presId = $pres->id_presentacion;
                                                                                $tipNom = $pres->tipoPresentacion->nombre ?? 'Normal';
                                                                                $precio = $pres->precio_venta;
                                                                                $presTipo = strtolower($pres->tipoPresentacion->nombre ?? '');
                                                                                $esVasoPres = str_contains($presTipo, 'vaso');
                                                                                $esBotellaPres = str_contains($presTipo, 'botella');
                                                                                $esJarraPres = str_contains($presTipo, 'jarra') || str_contains($presTipo, 'olla');
                                                                                $showVaso = $esVasoPres;
                                                                                $showBotella = $esBotellaPres || $esGaseosa;
                                                                                $showJarra = $esJarraPres || $esJugoRefresco;
                                                                                $showBoth = !$showVaso && !$showBotella && !$showJarra;
                                                                                $defaultJarra = $esJugoRefresco;
                                                                            @endphp
                                                                            <div class="p-3 border-t border-slate-100 bg-white stock-row">
                                                                                <div class="flex items-center justify-between gap-2 mb-2">
                                                                                    <span class="text-sm font-bold text-slate-700">{{ $tipNom }}</span>
                                                                                    <span class="text-xs font-extrabold" style="color: {{ $color['header'] }}">Bs. {{ number_format($precio, 0) }}</span>
                                                                                </div>

                                                                                @if($esBeb)
                                                                                    <div class="beb-ctrl" data-pres="{{ $presId }}" data-stock="{{ $stock }}">
                                                                                        @if($showBoth)
                                                                                            <div class="flex gap-1.5 mb-2">
                                                                                                <button type="button" onclick="setBebidaTipo(this, 'botella')" class="btn-tipo-botella flex-1 py-1 rounded text-xs font-bold transition-colors" style="background: {{ !$defaultJarra ? $color['border'] : '#f1f5f9' }}; color: {{ !$defaultJarra ? '#fff' : '#475569' }}">🍾 Botella</button>
                                                                                                <button type="button" onclick="setBebidaTipo(this, 'jarra')" class="btn-tipo-jarra flex-1 py-1 rounded text-xs font-bold transition-colors" style="background: {{ $defaultJarra ? $color['border'] : '#f1f5f9' }}; color: {{ $defaultJarra ? '#fff' : '#475569' }}">🫙 Jarra</button>
                                                                                            </div>
                                                                                        @endif

                                                                                        @if($showBotella || $showBoth)
                                                                                            <div class="beb-botella" style="display: {{ $showBotella || $showBoth && !$defaultJarra ? 'block' : 'none' }};">
                                                                                                <div class="flex items-center gap-2">
                                                                                                    <div class="flex items-center border-2 rounded-lg overflow-hidden bg-slate-50 flex-1" style="border-color: {{ $color['border'] }}">
                                                                                                        <button type="button" onclick="ajustarBebidaBotella(this,-1)" class="w-8 h-8 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">−</button>
                                                                                                        <input type="number" class="input-total-botella flex-1 h-8 border-none text-center text-sm font-black text-slate-800 bg-white focus:ring-0 p-0" oninput="syncRealStock(this)" min="0" value="{{ $stock }}">
                                                                                                        <button type="button" onclick="ajustarBebidaBotella(this,+1)" class="w-8 h-8 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">+</button>
                                                                                                    </div>
                                                                                                    <span class="text-xs text-slate-500 font-medium">botellas</span>
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif

                                                                                        @if($showJarra || $showBoth)
                                                                                            <div class="beb-jarra" style="display: {{ $showJarra || $showBoth && $defaultJarra ? 'block' : 'none' }};">
                                                                                                <div class="grid grid-cols-2 gap-2 mb-2">
                                                                                                    <div>
                                                                                                        <div class="text-[10px] text-slate-500 font-bold mb-1">Jarras/Ollas</div>
                                                                                                        <input type="number" class="input-jarras w-full border-slate-200 rounded md:text-xs py-1 px-2 text-center font-bold focus:ring-orange-500 focus:border-orange-500 shadow-sm" oninput="calcJarra(this)" min="0" value="0">
                                                                                                    </div>
                                                                                                    <div>
                                                                                                        <div class="text-[10px] text-slate-500 font-bold mb-1">Vasos/Jarra</div>
                                                                                                        <input type="number" class="input-vasos w-full border-slate-200 rounded md:text-xs py-1 px-2 text-center font-bold focus:ring-orange-500 focus:border-orange-500 shadow-sm" oninput="calcJarra(this)" min="1" value="8">
                                                                                                    </div>
                                                                                                </div>
                                                                                                <div class="bg-blue-50 border border-blue-100 rounded md:text-xs p-1.5 flex justify-between items-center">
                                                                                                    <span class="text-[10px] text-blue-700 font-bold">= Vasos disp:</span>
                                                                                                    <span class="lbl-total-jarra text-xs font-black text-blue-700">{{ ($showJarra || $showBoth) ? $stock : 0 }}</span>
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif

                                                                                        @if($showVaso)
                                                                                            <div class="beb-vaso">
                                                                                                <div class="flex items-center gap-2">
                                                                                                    <div class="flex items-center border-2 rounded-lg overflow-hidden bg-slate-50 flex-1" style="border-color: {{ $color['border'] }}">
                                                                                                        <button type="button" onclick="ajustarBebidaBotella(this,-1)" class="w-8 h-8 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">−</button>
                                                                                                        <input type="number" class="input-total-botella flex-1 h-8 border-none text-center text-sm font-black text-slate-800 bg-white focus:ring-0 p-0" oninput="syncRealStock(this)" min="0" value="{{ $stock }}">
                                                                                                        <button type="button" onclick="ajustarBebidaBotella(this,+1)" class="w-8 h-8 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">+</button>
                                                                                                    </div>
                                                                                                    <span class="text-xs text-slate-500 font-medium">vasos</span>
                                                                                                </div>
                                                                                            </div>
                                                                                        @endif

                                                                                        <input type="hidden" class="input-real-stock stock-input" value="{{ $stock }}" name="stocks[{{ $presId }}]">
                                                                                    </div>
                                                                                @else
                                                                                    <div class="flex items-center gap-2">
                                                                                        <div class="flex items-center border-2 rounded-lg overflow-hidden bg-slate-50 flex-1" style="border-color: {{ $color['border'] }}">
                                                                                            <button type="button" onclick="ajustarStock(this,-1)" class="w-8 h-8 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">−</button>
                                                                                            <input type="number" name="stocks[{{ $presId }}]" min="0" value="{{ $stock }}" class="stock-input flex-1 h-8 border-none text-center text-sm font-black text-slate-800 bg-white focus:ring-0 p-0" data-pres="{{ $presId }}" oninput="actualizarTotal()">
                                                                                            <button type="button" onclick="ajustarStock(this,+1)" class="w-8 h-8 bg-slate-100 hover:bg-slate-200 text-slate-600 font-bold flex items-center justify-center transition-colors">+</button>
                                                                                        </div>
                                                                                        <span class="text-xs text-slate-500 font-medium">porciones</span>
                                                                                    </div>
                                                                                    <div class="mt-2 flex items-center gap-2">
                                                                                        <span class="text-[10px] text-slate-500 font-bold">Oferta (Bs.):</span>
                                                                                        <input type="number" name="precio_oferta[{{ $presId }}]" min="0" step="0.5" value="{{ $oferta ?? '' }}" placeholder="—" class="flex-1 border-slate-200 rounded px-2 py-1 text-xs focus:ring-orange-500 focus:border-orange-500 shadow-sm">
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
                                        </div>
                                    @endforeach
                                </div>

                                <div class="p-4 px-6 border-t border-slate-200 bg-slate-100 flex flex-col sm:flex-row items-center justify-between gap-3">
                                    <span id="resumen-stock" class="text-sm font-semibold text-slate-700">Total porciones: calculando...</span>
                                    <button type="submit" class="w-full sm:w-auto flex items-center justify-center gap-2 bg-emerald-900 hover:bg-emerald-800 text-white px-6 py-3 rounded-xl text-sm font-bold shadow-lg transition-colors min-w-[200px]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        Finalizar y Guardar Stock
                                    </button>
                                </div>
                            </form>
                        @endif
                    @endif
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        // ── WIZARD TAB SYSTEM ────────────────────────────────────────────────────────
        const TAB_KEY = 'menu_active_tab';

        function switchTab(tabId) {
            // Check if disabled
            const btn = document.querySelector(`[data-tab="${tabId}"]`);
            if(btn.disabled) return;

            document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(b => {
                b.classList.remove('border-orange-500', 'text-orange-600', 'bg-white');
                b.classList.add('border-transparent', 'text-slate-500');
                b.querySelector('.badge-num').classList.remove('bg-orange-100', 'text-orange-600');
                b.querySelector('.badge-num').classList.add('bg-slate-200', 'text-slate-500');
            });
            
            document.getElementById(tabId).classList.remove('hidden');
            
            btn.classList.add('border-orange-500', 'text-orange-600', 'bg-white');
            btn.classList.remove('border-transparent', 'text-slate-500');
            btn.querySelector('.badge-num').classList.add('bg-orange-100', 'text-orange-600');
            btn.querySelector('.badge-num').classList.remove('bg-slate-200', 'text-slate-500');
            
            localStorage.setItem(TAB_KEY, tabId);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const menuExists = {{ $menu ? 'true' : 'false' }};
            let saved = localStorage.getItem(TAB_KEY) || 'tab-config';
            
            if(!menuExists) {
                saved = 'tab-config';
            }
            switchTab(saved);
            
            actualizarContador();
            actualizarTotal();
            
            const inp = document.getElementById('inp-pollos');
            if (inp) calcularPreview(inp.value);

            // Listeners check
            document.querySelectorAll('input[name="presentaciones[]"]').forEach(cb => {
                cb.addEventListener('change', function() {
                    const lbl = this.closest('label');
                    if (this.checked) {
                        lbl.style.background  = 'rgba(0,0,0,0.03)';
                    } else {
                        lbl.style.background  = 'transparent';
                    }
                    contarSeleccionados();
                });
            });
        });

        // ── Funciones Configuración ───────────────────────────────────────────────
        function contarSeleccionados() {
            const total = document.querySelectorAll('input[name="presentaciones[]"]:checked').length;
            const el = document.getElementById('contador-seleccionados');
            if (el) el.textContent = total + ' platos seleccionados';
        }

        function toggleCategoria(claseCategoria) {
            const checks = document.querySelectorAll('input.menu-check.' + claseCategoria);
            const todosChecked = Array.from(checks).every(c => c.checked);
            checks.forEach(cb => {
                cb.checked = !todosChecked;
                cb.dispatchEvent(new Event('change'));
            });
        }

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
                btn.innerHTML = `✓ ${marcados} seleccionados`;
                btn.classList.add('bg-emerald-600', 'text-white', 'border-emerald-600');
                btn.classList.remove('bg-slate-700', 'text-slate-200', 'border-slate-600');
                setTimeout(() => { 
                    btn.innerHTML = orig; 
                    btn.classList.remove('bg-emerald-600', 'text-white', 'border-emerald-600');
                    btn.classList.add('bg-slate-700', 'text-slate-200', 'border-slate-600');
                }, 3000);
            }
        }

        function actualizarContador() {
            contarSeleccionados();
        }

        // ── Funciones Pollos ──────────────────────────────────────────────────────
        const PRESAS_POR_POLLO = 8;
        
        function calcularPreview(nroPollos) {
            const pollos = parseInt(nroPollos) || 0;
            const presasTotales = pollos * PRESAS_POR_POLLO;
            const txt = document.getElementById('txt-presas-total');
            if (txt) txt.textContent = presasTotales;
            recalcularRestantes();
        }

        function recalcularRestantes() {
            const pollos = parseInt(document.getElementById('inp-pollos')?.value) || 0;
            const presasTotales = pollos * PRESAS_POR_POLLO;
            let presasUsadas = 0;

            document.querySelectorAll('#preview-presas [data-presas]').forEach(row => {
                const presasPerUnit = parseInt(row.dataset.presas) || 0;
                const assigned = parseInt(row.querySelector('.inp-stock-asignado').value) || 0;
                presasUsadas += (presasPerUnit * assigned);
            });

            const restantes = presasTotales - presasUsadas;
            const lbl = document.getElementById('lbl-presas-restantes');
            if (lbl) {
                lbl.textContent = `Libres: ${restantes}`;
                if (restantes < 0) {
                    lbl.classList.remove('text-emerald-400', 'bg-emerald-950', 'border-emerald-800', 'text-slate-400', 'bg-slate-800', 'border-slate-700');
                    lbl.classList.add('text-red-400', 'bg-red-950', 'border-red-800');
                } else if (restantes === 0) {
                    lbl.classList.remove('text-emerald-400', 'bg-emerald-950', 'border-emerald-800', 'text-red-400', 'bg-red-950', 'border-red-800');
                    lbl.classList.add('text-slate-400', 'bg-slate-800', 'border-slate-700');
                } else {
                    lbl.classList.remove('text-slate-400', 'bg-slate-800', 'border-slate-700', 'text-red-400', 'bg-red-950', 'border-red-800');
                    lbl.classList.add('text-emerald-400', 'bg-emerald-950', 'border-emerald-800');
                }
            }
        }

        function syncPollosAntesDeGuardar(e) {
            e.preventDefault();
            const form = e.target;
            const pollos = parseInt(document.getElementById('inp-pollos')?.value) || 0;
            const presasTotales = pollos * PRESAS_POR_POLLO;
            let presasUsadas = 0;

            document.querySelectorAll('#preview-presas [data-presas]').forEach(row => {
                const presasPerUnit = parseInt(row.dataset.presas) || 0;
                const assigned = parseInt(row.querySelector('.inp-stock-asignado')?.value) || 0;
                presasUsadas += (presasPerUnit * assigned);
            });

            if (presasUsadas > presasTotales) {
                alert(`Error: Asignaste ${presasUsadas} presas, pero solo tienes ${presasTotales} disponibles. Disminuye las cantidades.`);
                return false;
            }

            form.querySelectorAll('.js-injected').forEach(el => el.remove());

            const inputPollos = document.createElement('input');
            inputPollos.type = 'hidden';
            inputPollos.name = 'nro_pollos';
            inputPollos.value = pollos;
            inputPollos.className = 'js-injected';
            form.appendChild(inputPollos);

            document.querySelectorAll('#preview-presas [data-presas]').forEach(row => {
                const idPres = row.dataset.pres;
                const stock  = parseInt(row.querySelector('.inp-stock-asignado')?.value) || 0;
                const inp = document.createElement('input');
                inp.type  = 'hidden';
                inp.name  = `stocks[${idPres}]`;
                inp.value = stock;
                inp.className = 'js-injected';
                form.appendChild(inp);
            });

            form.removeAttribute('onsubmit');
            
            // Advance to Tab 3 visually if we assume success (it will reload but good UX)
            localStorage.setItem(TAB_KEY, 'tab-stock');
            
            form.submit();
        }

        // ── Funciones Stock Bebidas & Extras ──────────────────────────────────────
        function ajustarStock(btn, delta) {
            const input = btn.parentElement.querySelector('input.stock-input');
            const max = parseInt(input.getAttribute('max')) || Infinity;
            const nuevo = Math.max(0, Math.min(max, (parseInt(input.value) || 0) + delta));
            input.value = nuevo;
            actualizarTotal();
        }

        function ajustarBebidaBotella(btn, delta) {
            const input = btn.parentElement.querySelector('input.input-total-botella');
            const nuevo = Math.max(0, (parseInt(input.value) || 0) + delta);
            input.value = nuevo;
            syncRealStock(input);
        }

        function actualizarTotal() {
            let total = 0;
            document.querySelectorAll('input.stock-input').forEach(i => {
                total += parseInt(i.value) || 0;
            });
            const el = document.getElementById('resumen-stock');
            if (el) el.textContent = `Total porciones: ${total}`;
            const e2 = document.getElementById('total-porciones');
            if (e2) e2.textContent = `Total: ${total}`;
        }

        function aplicarGlobal() {
            const val = document.getElementById('stock-global').value;
            document.querySelectorAll('input.stock-input').forEach(i => {
                const max = parseInt(i.getAttribute('max')) || Infinity;
                i.value = Math.min(max, parseInt(val) || 0);
            });
            
            // Update UI for bottles as well
            document.querySelectorAll('.input-total-botella').forEach(i => {
                i.value = parseInt(val) || 0;
            });
            
            actualizarTotal();
        }

        function setBebidaTipo(btn, tipo) {
            const container = btn.closest('.beb-ctrl');
            const bot = container.querySelector('.beb-botella');
            const jar = container.querySelector('.beb-jarra');
            const btnBot = container.querySelector('.btn-tipo-botella');
            const btnJar = container.querySelector('.btn-tipo-jarra');
            
            // Get color from adjacent buttons or predefined
            const activeBg = btnBot.style.background.includes('f1f5f9') ? btnJar.style.background : btnBot.style.background;
            
            if (tipo === 'botella') {
                bot.style.display = 'block';
                jar.style.display = 'none';
                btnBot.style.background = activeBg;
                btnBot.style.color = '#fff';
                btnJar.style.background = '#f1f5f9';
                btnJar.style.color = '#475569';
                syncRealStock(bot.querySelector('.input-total-botella'));
            } else {
                bot.style.display = 'none';
                jar.style.display = 'block';
                btnJar.style.background = activeBg;
                btnJar.style.color = '#fff';
                btnBot.style.background = '#f1f5f9';
                btnBot.style.color = '#475569';
                calcJarra(jar.querySelector('.input-vasos'));
            }
        }

        function calcJarra(input) {
            const container = input.closest('.beb-jarra');
            const jarras = parseInt(container.querySelector('.input-jarras').value) || 0;
            const vasos = parseInt(container.querySelector('.input-vasos').value) || 0;
            const tot = jarras * vasos;
            container.querySelector('.lbl-total-jarra').textContent = tot;
            
            const ctrl = input.closest('.beb-ctrl');
            ctrl.querySelector('.input-real-stock').value = tot;
            actualizarTotal();
        }

        function syncRealStock(input) {
            const ctrl = input.closest('.beb-ctrl');
            if (ctrl) {
                ctrl.querySelector('.input-real-stock').value = input.value;
            }
            actualizarTotal();
        }
    </script>
    @endpush
</x-app-layout>
