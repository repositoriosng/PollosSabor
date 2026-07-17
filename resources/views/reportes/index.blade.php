<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-800 tracking-tight">Panel de Reportes</h2>
                <p class="text-sm text-slate-500 mt-1 font-medium">Analiza el rendimiento y crecimiento de tu negocio</p>
            </div>
            
            <!-- Botón Animado (Decorativo) -->
            <div class="hidden md:flex items-center gap-2 px-4 py-2 bg-orange-50 text-orange-600 rounded-full border border-orange-100 shadow-sm animate-pulse">
                <span class="relative flex h-3 w-3">
                  <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-orange-400 opacity-75"></span>
                  <span class="relative inline-flex rounded-full h-3 w-3 bg-orange-500"></span>
                </span>
                <span class="text-xs font-bold tracking-wider uppercase">Datos en Tiempo Real</span>
            </div>
        </div>
    </x-slot>

<div class="space-y-8 pb-10">

    <!-- Filtro de Fechas Premium -->
    <div class="relative bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-3xl shadow-2xl p-6 md:p-8 overflow-hidden">
        <!-- Elementos Decorativos de Fondo -->
        <div class="absolute top-0 right-0 w-96 h-96 bg-gradient-to-br from-orange-500/30 to-rose-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
        <div class="absolute bottom-0 left-0 w-64 h-64 bg-gradient-to-tr from-blue-500/20 to-teal-400/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/4"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="text-white">
                <h3 class="text-xl font-bold mb-1 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-orange-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    Periodo de Análisis
                </h3>
                <p class="text-slate-400 text-sm">Selecciona las fechas para filtrar toda la información del panel.</p>
            </div>
            
            <form id="formFiltro" action="{{ route('reportes.index') }}" method="GET" class="flex flex-wrap items-end gap-4 bg-white/10 p-4 rounded-2xl backdrop-blur-md border border-white/10 shadow-inner">
                <div>
                    <label for="start_date" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5 ml-1">Desde</label>
                    <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                        class="text-sm bg-white/90 border-transparent rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm text-slate-800 font-semibold cursor-pointer">
                </div>
                <div>
                    <label for="end_date" class="block text-xs font-bold text-slate-300 uppercase tracking-wider mb-1.5 ml-1">Hasta</label>
                    <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                        class="text-sm bg-white/90 border-transparent rounded-xl focus:ring-orange-500 focus:border-orange-500 shadow-sm text-slate-800 font-semibold cursor-pointer">
                </div>
                <button type="submit" class="group relative overflow-hidden bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-400 hover:to-orange-500 text-white px-6 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-orange-500/30 transition-all duration-300 transform hover:-translate-y-0.5">
                    <span class="relative z-10 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        Aplicar Filtro
                    </span>
                </button>
            </form>
        </div>
    </div>

    <!-- Navegación de Tabs (Estilo Pill) -->
    <div class="flex justify-center">
        <div class="inline-flex flex-wrap gap-2 p-2 bg-white/50 backdrop-blur-xl border border-slate-200/60 rounded-2xl shadow-sm">
            @foreach([
                ['id' => 'tab-resumen',        'label' => 'Resumen General', 'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
                ['id' => 'tab-ventas',         'label' => 'Ventas', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['id' => 'tab-productos',      'label' => 'Productos', 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z'],
                ['id' => 'tab-operaciones',    'label' => 'Operaciones', 'icon' => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
                ['id' => 'tab-contabilidad',   'label' => 'Contabilidad', 'icon' => 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z'],
            ] as $tab)
            <button
                data-tab="{{ $tab['id'] }}"
                onclick="switchTab('{{ $tab['id'] }}')"
                class="tab-btn relative flex items-center gap-2 px-5 py-2.5 text-sm font-bold rounded-xl transition-all duration-300 overflow-hidden group
                       text-slate-600 hover:text-slate-900 hover:bg-white hover:shadow-sm">
                <!-- Indicador Activo (Bg Naranja que se inyecta via JS) -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 transition-colors duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $tab['icon'] }}"/></svg>
                <span class="relative z-10">{{ $tab['label'] }}</span>
            </button>
            @endforeach
        </div>
    </div>

    <!-- ═══ PESTAÑA 1: RESUMEN GENERAL ═══════════════════════════════════ -->
    <div id="tab-resumen" class="tab-content space-y-8 animate-fade-in-up">

        <!-- Tarjetas de métricas -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Metric 1 -->
            <div class="relative bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-all duration-300 group overflow-hidden">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full opacity-10 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Ventas de Hoy</p>
                        <h4 class="text-3xl font-black text-slate-800 tracking-tight">Bs. <span class="text-transparent bg-clip-text bg-gradient-to-r from-slate-800 to-slate-600">{{ number_format($ventasHoy, 2) }}</span></h4>
                    </div>
                    <div class="p-4 bg-orange-50 text-orange-600 rounded-2xl shadow-inner group-hover:bg-orange-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    </div>
                </div>
            </div>

            <!-- Metric 2 -->
            <div class="relative bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-all duration-300 group overflow-hidden">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full opacity-10 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Ventas del Mes</p>
                        <h4 class="text-3xl font-black text-slate-800 tracking-tight">Bs. <span class="text-transparent bg-clip-text bg-gradient-to-r from-slate-800 to-slate-600">{{ number_format($ventasMes, 2) }}</span></h4>
                        @if($crecimientoMes !== null)
                            <div class="mt-3 flex items-center gap-1.5 text-xs font-bold {{ $crecimientoMes >= 0 ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50' }} px-3 py-1 rounded-full max-w-fit">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    @if($crecimientoMes >= 0)
                                        <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
                                    @else
                                        <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/>
                                    @endif
                                </svg>
                                {{ $crecimientoMes >= 0 ? '+' : '' }}{{ $crecimientoMes }}% vs mes ant.
                            </div>
                        @endif
                    </div>
                    <div class="p-4 bg-blue-50 text-blue-600 rounded-2xl shadow-inner group-hover:bg-blue-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                </div>
            </div>

            <!-- Metric 3 -->
            <div class="relative bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] hover:-translate-y-1 hover:shadow-[0_8px_30px_rgb(0,0,0,0.12)] transition-all duration-300 group overflow-hidden">
                <div class="absolute -right-8 -top-8 w-32 h-32 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full opacity-10 group-hover:scale-150 transition-transform duration-700"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div>
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-2">Ingresos Caja</p>
                        <h4 class="text-3xl font-black text-slate-800 tracking-tight">Bs. <span class="text-transparent bg-clip-text bg-gradient-to-r from-slate-800 to-slate-600">{{ number_format($ingresoContableMes, 2) }}</span></h4>
                        <p class="text-xs font-medium text-slate-400 mt-2">Del periodo seleccionado</p>
                    </div>
                    <div class="p-4 bg-emerald-50 text-emerald-600 rounded-2xl shadow-inner group-hover:bg-emerald-500 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Gráfico de Tendencia -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 md:p-8 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-lg font-black text-slate-800">Tendencia de Ventas y Proyección</h3>
                    <p class="text-sm text-slate-500 font-medium">Análisis visual del comportamiento de tus ingresos</p>
                </div>
                <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="M18 17V9"/><path d="M13 17V5"/><path d="M8 17v-3"/></svg>
                </div>
            </div>
            <div class="h-[350px] w-full"><canvas id="lineChart"></canvas></div>
        </div>
    </div>

    <!-- ═══ PESTAÑA 2: VENTAS ═════════════════════════════════════════════ -->
    <div id="tab-ventas" class="tab-content space-y-8 hidden animate-fade-in-up">
        
        <div class="flex justify-end">
            <a href="{{ route('reportes.export.ventas', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="group inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-slate-900/20 transition-all duration-300 hover:-translate-y-0.5">
                <svg class="w-4 h-4 text-emerald-400 group-hover:animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Exportar CSV
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Mapa de Calor por Hora -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <h3 class="text-lg font-black text-slate-800 mb-1">Horas Pico</h3>
                <p class="text-sm text-slate-500 font-medium mb-6">Volumen de órdenes por hora del día</p>
                <div class="h-64"><canvas id="horaChart"></canvas></div>
            </div>

            <!-- Ventas por Tipo de Consumo -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <h3 class="text-lg font-black text-slate-800 mb-1">Canal de Venta</h3>
                <p class="text-sm text-slate-500 font-medium mb-6">Distribución de ingresos según el consumo</p>
                <div class="h-64 flex items-center justify-center"><canvas id="tipoChart"></canvas></div>
            </div>
        </div>

        <!-- Tabla diaria -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)] overflow-hidden">
            <h3 class="text-lg font-black text-slate-800 mb-1">Detalle de Ventas por Día</h3>
            <p class="text-sm text-slate-500 font-medium mb-6">Desglose cronológico de las operaciones</p>
            <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-4 px-6">Fecha</th>
                            <th class="py-4 px-6 text-center">Órdenes Atendidas</th>
                            <th class="py-4 px-6 text-right">Total Ventas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($tablaVentasDiarias as $dia)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="py-3.5 px-6 font-bold text-slate-800">{{ \Carbon\Carbon::parse($dia->fecha)->translatedFormat('l, d M Y') }}</td>
                            <td class="py-3.5 px-6 text-center font-medium">
                                <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-full text-xs font-bold">{{ $dia->total_ordenes }}</span>
                            </td>
                            <td class="py-3.5 px-6 text-right font-black text-slate-800 group-hover:text-orange-600 transition-colors">Bs. {{ number_format($dia->total_ventas, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="py-10 text-center text-slate-400 font-medium">Sin datos en el periodo seleccionado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ═══ PESTAÑA 3: PRODUCTOS ══════════════════════════════════════════ -->
    <div id="tab-productos" class="tab-content space-y-8 hidden animate-fade-in-up">

        <div class="flex justify-end">
            <a href="{{ route('reportes.export.productos', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="group inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-slate-900/20 transition-all duration-300 hover:-translate-y-0.5">
                <svg class="w-4 h-4 text-emerald-400 group-hover:animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Exportar CSV
            </a>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-8">
            <!-- Más vendidos -->
            <div class="bg-gradient-to-b from-emerald-50/50 to-white border border-emerald-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-emerald-900">Top 10 Estrellas</h3>
                        <p class="text-xs text-emerald-600 font-bold uppercase tracking-wider">Productos Más Vendidos</p>
                    </div>
                </div>
                <div class="h-52 mb-6"><canvas id="barTopChart"></canvas></div>
                
                <div class="overflow-x-auto rounded-2xl border border-emerald-100 bg-white">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="bg-emerald-50/50 text-emerald-800 text-xs font-bold uppercase border-b border-emerald-100">
                            <tr>
                                <th class="py-3 px-4">Producto</th>
                                <th class="py-3 px-4 text-center">Cant.</th>
                                <th class="py-3 px-4 text-right">Ingreso</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-emerald-50">
                            @forelse($topProductos as $prod)
                            <tr class="hover:bg-emerald-50/30 transition-colors">
                                <td class="py-2.5 px-4 font-bold text-slate-800">{{ $prod->producto_nombre }} <span class="text-slate-400 font-medium text-xs ml-1 bg-slate-100 px-2 py-0.5 rounded-md">{{ $prod->tipo_nombre }}</span></td>
                                <td class="py-2.5 px-4 text-center font-bold text-slate-700">{{ $prod->total_cantidad }}</td>
                                <td class="py-2.5 px-4 text-right font-black text-emerald-600">Bs. {{ number_format($prod->total_ingreso, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="py-6 text-center text-slate-400">Sin datos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Menos vendidos -->
            <div class="bg-gradient-to-b from-rose-50/50 to-white border border-rose-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-rose-900">Requieren Atención</h3>
                        <p class="text-xs text-rose-600 font-bold uppercase tracking-wider">Productos Menos Vendidos</p>
                    </div>
                </div>
                <div class="h-52 mb-6"><canvas id="barBottomChart"></canvas></div>
                
                <div class="overflow-x-auto rounded-2xl border border-rose-100 bg-white">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="bg-rose-50/50 text-rose-800 text-xs font-bold uppercase border-b border-rose-100">
                            <tr>
                                <th class="py-3 px-4">Producto</th>
                                <th class="py-3 px-4 text-center">Cant.</th>
                                <th class="py-3 px-4 text-right">Ingreso</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-rose-50">
                            @forelse($bottomProductos as $prod)
                            <tr class="hover:bg-rose-50/30 transition-colors">
                                <td class="py-2.5 px-4 font-bold text-slate-800">{{ $prod->producto_nombre }} <span class="text-slate-400 font-medium text-xs ml-1 bg-slate-100 px-2 py-0.5 rounded-md">{{ $prod->tipo_nombre }}</span></td>
                                <td class="py-2.5 px-4 text-center font-bold text-slate-700">{{ $prod->total_cantidad }}</td>
                                <td class="py-2.5 px-4 text-right font-black text-rose-600">Bs. {{ number_format($prod->total_ingreso, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="py-6 text-center text-slate-400">Sin datos.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Ranking Completo -->
        <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
            <h3 class="text-lg font-black text-slate-800 mb-1">Ranking Global de Productos</h3>
            <p class="text-sm text-slate-500 font-medium mb-6">Listado completo ordenado por volumen de ventas</p>
            
            <div class="overflow-x-auto rounded-2xl border border-slate-100">
                <table class="w-full text-sm text-left text-slate-600">
                    <thead class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-4 px-6 w-16">Pos</th>
                            <th class="py-4 px-6">Producto</th>
                            <th class="py-4 px-6">Presentación</th>
                            <th class="py-4 px-6 text-center">Unidades</th>
                            <th class="py-4 px-6 text-right">Ingreso Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($rankingCompleto as $i => $prod)
                        <tr class="hover:bg-slate-50/80 transition-colors group">
                            <td class="py-3.5 px-6">
                                <span class="inline-flex items-center justify-center w-7 h-7 rounded-full text-xs font-bold {{ $i < 3 ? 'bg-orange-100 text-orange-600' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $i + 1 }}
                                </span>
                            </td>
                            <td class="py-3.5 px-6 font-bold text-slate-800">{{ $prod->producto_nombre }}</td>
                            <td class="py-3.5 px-6">
                                <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-md text-xs font-bold">{{ $prod->tipo_nombre }}</span>
                            </td>
                            <td class="py-3.5 px-6 text-center font-bold text-slate-700">{{ $prod->total_cantidad }}</td>
                            <td class="py-3.5 px-6 text-right font-black text-slate-800 group-hover:text-orange-600 transition-colors">Bs. {{ number_format($prod->total_ingreso, 2) }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="py-10 text-center text-slate-400 font-medium">Sin datos en el periodo seleccionado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ═══ PESTAÑA 4: OPERACIONES ════════════════════════════════════════ -->
    <div id="tab-operaciones" class="tab-content space-y-8 hidden animate-fade-in-up">

        <div class="flex justify-end">
            <a href="{{ route('reportes.export.operaciones', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="group inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-slate-900/20 transition-all duration-300 hover:-translate-y-0.5">
                <svg class="w-4 h-4 text-emerald-400 group-hover:animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Exportar CSV
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Rendimiento por Mesa -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <h3 class="text-lg font-black text-slate-800 mb-1">Rendimiento por Mesa</h3>
                <p class="text-sm text-slate-500 font-medium mb-6">Eficiencia y volumen generado por mesa</p>
                
                <div class="overflow-x-auto rounded-2xl border border-slate-100">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="py-4 px-5">Identificador</th>
                                <th class="py-4 px-5 text-center">Órdenes</th>
                                <th class="py-4 px-5 text-right">Total</th>
                                <th class="py-4 px-5 text-right text-slate-400">Promedio</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($rendimientoMesas as $mesa)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="py-3 px-5 font-bold text-slate-800 flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full bg-blue-500"></div>
                                    {{ $mesa->mesa }}
                                </td>
                                <td class="py-3 px-5 text-center font-bold text-slate-700">{{ $mesa->total_ordenes }}</td>
                                <td class="py-3 px-5 text-right font-black text-slate-800">Bs. {{ number_format($mesa->total_ventas, 2) }}</td>
                                <td class="py-3 px-5 text-right font-medium text-slate-400">Bs. {{ number_format($mesa->promedio_orden, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="py-8 text-center text-slate-400 font-medium">Sin datos de mesas en el periodo.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Control de Anulaciones -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h3 class="text-lg font-black text-slate-800 mb-1">Alertas de Anulaciones</h3>
                        <p class="text-sm text-slate-500 font-medium">Control de pérdidas o errores operativos</p>
                    </div>
                    @if($totalAnulacionesMonto > 0)
                    <div class="bg-rose-50 border border-rose-100 text-rose-700 rounded-xl px-4 py-2 text-right">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-rose-500 mb-0.5">Monto Perdido</p>
                        <p class="text-lg font-black leading-none">Bs. {{ number_format($totalAnulacionesMonto, 2) }}</p>
                    </div>
                    @endif
                </div>
                
                <div class="overflow-x-auto rounded-2xl border border-slate-100">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-slate-100">
                            <tr>
                                <th class="py-4 px-5">Producto Anulado</th>
                                <th class="py-4 px-5 text-center">Cant.</th>
                                <th class="py-4 px-5 text-right">Pérdida</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($anulaciones as $an)
                            <tr class="hover:bg-rose-50/50 transition-colors">
                                <td class="py-3 px-5 font-bold text-slate-800">{{ $an->producto_nombre }}</td>
                                <td class="py-3 px-5 text-center font-bold text-slate-700">
                                    <span class="bg-rose-100 text-rose-700 px-2 py-0.5 rounded text-xs">{{ $an->total_anulado }}</span>
                                </td>
                                <td class="py-3 px-5 text-right text-rose-600 font-black">Bs. {{ number_format($an->monto_anulado, 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="py-12 text-center">
                                    <div class="inline-flex items-center justify-center w-12 h-12 rounded-full bg-emerald-50 mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-emerald-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    </div>
                                    <p class="text-slate-500 font-medium">Cero anulaciones registradas.<br>¡Excelente operación!</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- ═══ PESTAÑA 5: CONTABILIDAD ═══════════════════════════════════════ -->
    <div id="tab-contabilidad" class="tab-content space-y-8 hidden animate-fade-in-up">

        <div class="flex justify-end">
            <a href="{{ route('reportes.export.contabilidad', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
               class="group inline-flex items-center gap-2 bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-bold shadow-lg shadow-slate-900/20 transition-all duration-300 hover:-translate-y-0.5">
                <svg class="w-4 h-4 text-emerald-400 group-hover:animate-bounce" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                Exportar CSV
            </a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Métodos de Pago -->
            <div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <h3 class="text-lg font-black text-slate-800 mb-1">Flujo por Método de Pago</h3>
                <p class="text-sm text-slate-500 font-medium mb-6">Distribución financiera de los ingresos</p>
                
                <div class="h-64 flex items-center justify-center mb-6"><canvas id="pieChart"></canvas></div>
                
                <div class="space-y-3">
                    @foreach($ingresosPorMetodo as $m)
                    <div class="flex justify-between items-center p-3 rounded-xl bg-slate-50 border border-slate-100 hover:border-slate-200 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center
                                {{ $m->metodo_pago == 'Efectivo' ? 'bg-emerald-100 text-emerald-600' : 
                                  ($m->metodo_pago == 'Tarjeta' ? 'bg-blue-100 text-blue-600' : 'bg-purple-100 text-purple-600') }}">
                                @if($m->metodo_pago == 'Efectivo')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 12h.01M18 12h.01"/></svg>
                                @elseif($m->metodo_pago == 'Tarjeta')
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="1" y="4" width="22" height="16" rx="2" ry="2"/><line x1="1" y1="10" x2="23" y2="10"/></svg>
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                @endif
                            </div>
                            <span class="font-bold text-slate-700">{{ $m->metodo_pago }}</span>
                        </div>
                        <span class="font-black text-slate-800 text-lg">Bs. {{ number_format($m->total, 2) }}</span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Top Clientes -->
            <div class="bg-gradient-to-b from-indigo-50/50 to-white border border-indigo-100 rounded-3xl p-6 shadow-[0_8px_30px_rgb(0,0,0,0.04)]">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-black text-indigo-900">Salón de la Fama</h3>
                        <p class="text-xs text-indigo-600 font-bold uppercase tracking-wider">Top 5 Clientes Leales</p>
                    </div>
                </div>
                
                <div class="space-y-4 mt-8">
                    @forelse($topClientes as $i => $cliente)
                    <div class="relative flex items-center gap-4 p-4 rounded-2xl bg-white border border-indigo-50 shadow-sm hover:shadow-md hover:border-indigo-200 transition-all duration-300 group">
                        <!-- Medal / Number -->
                        <div class="absolute -left-3 -top-3 w-8 h-8 rounded-full flex items-center justify-center font-black text-white text-sm shadow-md
                            {{ $i == 0 ? 'bg-gradient-to-br from-yellow-300 to-yellow-500' : 
                              ($i == 1 ? 'bg-gradient-to-br from-slate-300 to-slate-400' : 
                              ($i == 2 ? 'bg-gradient-to-br from-orange-300 to-orange-500' : 'bg-slate-800')) }}">
                            {{ $i + 1 }}
                        </div>
                        
                        <div class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center text-indigo-400 font-black text-xl ml-2 group-hover:bg-indigo-100 group-hover:text-indigo-600 transition-colors">
                            {{ substr($cliente->nombre, 0, 1) }}
                        </div>
                        
                        <div class="flex-1 min-w-0">
                            <p class="font-black text-slate-800 text-base truncate">{{ $cliente->nombre }}</p>
                            <p class="text-xs font-semibold text-slate-400 mt-0.5">
                                {{ ($cliente->ci_nit && $cliente->ci_nit !== '0') ? 'NIT: '.$cliente->ci_nit.' • ' : '' }}
                                <span class="text-indigo-500 bg-indigo-50 px-1.5 py-0.5 rounded">{{ $cliente->total_visitas }} visitas</span>
                            </p>
                        </div>
                        
                        <div class="text-right">
                            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Inversión</p>
                            <p class="font-black text-indigo-600 text-lg">Bs. {{ number_format($cliente->total_gastado, 2) }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-12">
                        <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-slate-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        </div>
                        <p class="text-sm text-slate-500 font-medium">Aún no hay clientes recurrentes registrados.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>

<!-- CSS animations -->
<style>
@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-up {
    animation: fadeInUp 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
/* Estilo para el tab activo */
.tab-active {
    background-color: white;
    color: #f97316 !important;
    box-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
}
.tab-active svg {
    color: #f97316;
}
</style>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ── TAB SYSTEM ────────────────────────────────────────────────────────────────
const TAB_KEY = 'reportes_active_tab_v2';
const _chartsInited = {};

function switchTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('tab-active');
        btn.classList.add('text-slate-600');
    });
    
    document.getElementById(tabId).classList.remove('hidden');
    
    const activeBtn = document.querySelector(`[data-tab="${tabId}"]`);
    activeBtn.classList.remove('text-slate-600');
    activeBtn.classList.add('tab-active');
    
    localStorage.setItem(TAB_KEY, tabId);

    if (!_chartsInited[tabId]) {
        _chartsInited[tabId] = true;
        initChartsForTab(tabId);
    }
}

// ── DATOS DESDE PHP ───────────────────────────────────────────────────────────
const _data = {
    fechasChart:      {!! json_encode($fechasChart) !!},
    totalesChart:     {!! json_encode($totalesChart) !!},
    prediccionChart:  {!! json_encode($prediccionChart) !!},
    horasLabels:      {!! json_encode($horasLabels) !!},
    horasData:        {!! json_encode($horasData) !!},
    ventasPorTipo:    {!! json_encode($ventasPorTipo) !!},
    topProductos:     {!! json_encode($topProductos) !!},
    bottomProductos:  {!! json_encode($bottomProductos) !!},
    ingresosPorMetodo:{!! json_encode($ingresosPorMetodo) !!},
};

const tipoLabels = { 'DineIn': 'Comer en Local', 'TakeAway': 'Para Llevar', 'Delivery': 'Delivery' };

// Configuración general Chart.js para look premium
Chart.defaults.font.family = "'Inter', 'sans-serif'";
Chart.defaults.color = '#64748b';
Chart.defaults.scale.grid.color = '#f1f5f9';

function initChartsForTab(tabId) {
    const opts = { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { usePointStyle: true, boxWidth: 8, font: { weight: 'bold' } } },
            tooltip: { 
                backgroundColor: 'rgba(15, 23, 42, 0.9)',
                titleFont: { size: 13, weight: 'bold' },
                bodyFont: { size: 13, weight: '500' },
                padding: 12,
                cornerRadius: 8,
                displayColors: true,
                boxPadding: 4
            }
        }
    };

    if (tabId === 'tab-resumen') {
        const ctx = document.getElementById('lineChart').getContext('2d');
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(249, 115, 22, 0.2)');
        gradient.addColorStop(1, 'rgba(249, 115, 22, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: _data.fechasChart,
                datasets: [
                    {
                        label: 'Ventas Reales',
                        data: _data.totalesChart,
                        borderColor: '#f97316', 
                        backgroundColor: gradient,
                        borderWidth: 3, 
                        tension: 0.4, 
                        fill: true,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: '#f97316',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        spanGaps: true
                    },
                    {
                        label: 'Proyección (Promedio)',
                        data: _data.prediccionChart,
                        borderColor: '#cbd5e1', 
                        borderWidth: 2, 
                        borderDash: [5,5],
                        tension: 0.4, 
                        fill: false,
                        pointRadius: 0,
                        pointHoverRadius: 0
                    }
                ]
            },
            options: { 
                ...opts, 
                plugins: { ...opts.plugins, legend: { position: 'top', align: 'end' }, tooltip: { mode: 'index', intersect: false } }, 
                scales: { 
                    y: { beginAtZero: true, border: { display: false } },
                    x: { border: { display: false }, grid: { display: false } }
                } 
            }
        });
    }

    if (tabId === 'tab-ventas') {
        const maxHora = Math.max(..._data.horasData, 1);
        new Chart(document.getElementById('horaChart'), {
            type: 'bar',
            data: {
                labels: _data.horasLabels,
                datasets: [{ 
                    label: 'Órdenes', 
                    data: _data.horasData,
                    backgroundColor: _data.horasData.map(v => `rgba(249, 115, 22, ${0.4 + (v/maxHora)*0.6})`),
                    borderRadius: 6,
                    borderSkipped: false
                }]
            },
            options: { 
                ...opts, 
                plugins: { ...opts.plugins, legend: { display: false } }, 
                scales: { 
                    y: { beginAtZero: true, ticks: { stepSize: 1 }, border: { display: false } },
                    x: { border: { display: false }, grid: { display: false } }
                } 
            }
        });

        new Chart(document.getElementById('tipoChart'), {
            type: 'doughnut',
            data: {
                labels: _data.ventasPorTipo.map(d => tipoLabels[d.tipo_orden] || d.tipo_orden),
                datasets: [{ 
                    data: _data.ventasPorTipo.map(d => d.total_ventas),
                    backgroundColor: ['#f97316', '#38bdf8', '#34d399'], 
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: { ...opts, cutout: '75%', plugins: { ...opts.plugins, legend: { position: 'bottom' } } }
        });
    }

    if (tabId === 'tab-productos') {
        new Chart(document.getElementById('barTopChart'), {
            type: 'bar',
            data: {
                labels: _data.topProductos.map(d => d.producto_nombre),
                datasets: [{ 
                    label: 'Unidades Vendidas', 
                    data: _data.topProductos.map(d => d.total_cantidad),
                    backgroundColor: '#10b981', 
                    borderRadius: 6
                }]
            },
            options: { 
                ...opts, 
                plugins: { ...opts.plugins, legend: { display: false } }, 
                scales: { 
                    y: { beginAtZero: true, border: { display: false } },
                    x: { border: { display: false }, grid: { display: false } }
                } 
            }
        });

        new Chart(document.getElementById('barBottomChart'), {
            type: 'bar',
            data: {
                labels: _data.bottomProductos.map(d => d.producto_nombre),
                datasets: [{ 
                    label: 'Unidades Vendidas', 
                    data: _data.bottomProductos.map(d => d.total_cantidad),
                    backgroundColor: '#fb7185', 
                    borderRadius: 6
                }]
            },
            options: { 
                ...opts, 
                plugins: { ...opts.plugins, legend: { display: false } }, 
                scales: { 
                    y: { beginAtZero: true, border: { display: false } },
                    x: { border: { display: false }, grid: { display: false } }
                } 
            }
        });
    }

    if (tabId === 'tab-contabilidad') {
        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: _data.ingresosPorMetodo.map(d => d.metodo_pago),
                datasets: [{ 
                    data: _data.ingresosPorMetodo.map(d => d.total),
                    backgroundColor: ['#38bdf8', '#34d399', '#fbbf24', '#a78bfa', '#fb7185'], 
                    borderWidth: 0,
                    hoverOffset: 4
                }]
            },
            options: { ...opts, cutout: '70%', plugins: { ...opts.plugins, legend: { position: 'bottom' } } }
        });
    }
}

// ── ARRANQUE ──────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    const saved = localStorage.getItem(TAB_KEY) || 'tab-resumen';
    switchTab(saved);
});
</script>
@endpush
</x-app-layout>
