<x-app-layout>
    <x-slot name="header">
        Panel de Reportes
    </x-slot>

<div class="space-y-4">

    <!-- Filtro de Fechas Global -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 px-5 py-4 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-slate-800">Panel de Reportes</h2>
            <p class="text-sm text-slate-500 mt-0.5">Analiza el rendimiento de tu negocio por periodo</p>
        </div>
        <form id="formFiltro" action="{{ route('reportes.index') }}" method="GET" class="flex items-end gap-3">
            <div>
                <label for="start_date" class="block text-xs font-medium text-slate-600 mb-1">Desde</label>
                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}"
                    class="text-sm border-slate-300 rounded-lg focus:ring-orange-500 focus:border-orange-500 shadow-sm">
            </div>
            <div>
                <label for="end_date" class="block text-xs font-medium text-slate-600 mb-1">Hasta</label>
                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}"
                    class="text-sm border-slate-300 rounded-lg focus:ring-orange-500 focus:border-orange-500 shadow-sm">
            </div>
            <button type="submit" class="bg-slate-800 hover:bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                Filtrar
            </button>
        </form>
    </div>

    <!-- Tabs de Navegacion -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <!-- Tab Buttons -->
        <div class="flex overflow-x-auto border-b border-slate-200 bg-slate-50">
            @foreach([
                ['id' => 'tab-resumen',        'label' => 'Resumen General'],
                ['id' => 'tab-ventas',         'label' => 'Ventas'],
                ['id' => 'tab-productos',      'label' => 'Productos'],
                ['id' => 'tab-operaciones',    'label' => 'Operaciones'],
                ['id' => 'tab-contabilidad',   'label' => 'Contabilidad'],
            ] as $tab)
            <button
                data-tab="{{ $tab['id'] }}"
                onclick="switchTab('{{ $tab['id'] }}')"
                class="tab-btn flex-shrink-0 px-5 py-3.5 text-sm font-medium border-b-2 transition-all duration-150 whitespace-nowrap
                       border-transparent text-slate-500 hover:text-slate-800 hover:bg-white">
                {{ $tab['label'] }}
            </button>
            @endforeach
        </div>

        <!-- ═══ PESTAÑA 1: RESUMEN GENERAL ═══════════════════════════════════ -->
        <div id="tab-resumen" class="tab-content p-6 space-y-6">

            <!-- Tarjetas de métricas -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
                    <div class="p-3 bg-orange-100 text-orange-600 rounded-lg flex-shrink-0">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Ventas de Hoy</p>
                        <p class="text-2xl font-bold text-slate-800 mt-0.5">Bs. {{ number_format($ventasHoy, 2) }}</p>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
                    <div class="p-3 bg-blue-100 text-blue-600 rounded-lg flex-shrink-0">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Ventas del Mes</p>
                        <p class="text-2xl font-bold text-slate-800 mt-0.5">Bs. {{ number_format($ventasMes, 2) }}</p>
                        @if($crecimientoMes !== null)
                            <span class="text-xs font-semibold {{ $crecimientoMes >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                {{ $crecimientoMes >= 0 ? '+' : '' }}{{ $crecimientoMes }}% vs mes anterior
                            </span>
                        @endif
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-xl p-5 flex items-center gap-4 shadow-sm">
                    <div class="p-3 bg-emerald-100 text-emerald-600 rounded-lg flex-shrink-0">
                        <svg class="w-7 h-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Ingresos en Caja</p>
                        <p class="text-2xl font-bold text-slate-800 mt-0.5">Bs. {{ number_format($ingresoContableMes, 2) }}</p>
                        <p class="text-xs text-slate-400">Periodo seleccionado</p>
                    </div>
                </div>
            </div>

            <!-- Gráfico de Tendencia -->
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <h3 class="text-base font-bold text-slate-700 mb-4">Tendencia de Ventas y Proyeccion</h3>
                <div class="h-56"><canvas id="lineChart"></canvas></div>
            </div>
        </div>

        <!-- ═══ PESTAÑA 2: VENTAS ═════════════════════════════════════════════ -->
        <div id="tab-ventas" class="tab-content p-6 space-y-6 hidden">

            <!-- Botón exportar -->
            <div class="flex justify-end">
                <a href="{{ route('reportes.export.ventas', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Exportar CSV
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Mapa de Calor por Hora -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                    <h3 class="text-base font-bold text-slate-700 mb-4">Horas Pico (Ordenes por Hora)</h3>
                    <div class="h-56"><canvas id="horaChart"></canvas></div>
                </div>

                <!-- Ventas por Tipo de Consumo -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                    <h3 class="text-base font-bold text-slate-700 mb-4">Canal de Venta</h3>
                    <div class="h-56 flex items-center justify-center"><canvas id="tipoChart"></canvas></div>
                </div>
            </div>

            <!-- Tabla diaria -->
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <h3 class="text-base font-bold text-slate-700 mb-4">Detalle de Ventas por Dia</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">Fecha</th>
                                <th class="py-3 px-4 text-center">Ordenes</th>
                                <th class="py-3 px-4 text-right">Total Ventas</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($tablaVentasDiarias as $dia)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-2.5 px-4 font-medium text-slate-800">{{ \Carbon\Carbon::parse($dia->fecha)->format('d/m/Y') }}</td>
                                <td class="py-2.5 px-4 text-center">{{ $dia->total_ordenes }}</td>
                                <td class="py-2.5 px-4 text-right font-semibold">Bs. {{ number_format($dia->total_ventas, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="3" class="py-6 text-center text-slate-400">Sin datos en el periodo seleccionado.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══ PESTAÑA 3: PRODUCTOS ══════════════════════════════════════════ -->
        <div id="tab-productos" class="tab-content p-6 space-y-6 hidden">

            <div class="flex justify-end">
                <a href="{{ route('reportes.export.productos', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Exportar CSV
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Más vendidos -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                    <h3 class="text-base font-bold text-emerald-700 mb-3">Top 10 Mas Vendidos</h3>
                    <div class="h-48 mb-4"><canvas id="barTopChart"></canvas></div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                                <tr>
                                    <th class="py-2 px-3">Producto</th>
                                    <th class="py-2 px-3 text-right">Cant.</th>
                                    <th class="py-2 px-3 text-right">Ingreso</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($topProductos as $prod)
                                <tr>
                                    <td class="py-1.5 px-3 font-medium text-slate-800">{{ $prod->producto_nombre }} <span class="text-slate-400 font-normal">({{ $prod->tipo_nombre }})</span></td>
                                    <td class="py-1.5 px-3 text-right">{{ $prod->total_cantidad }}</td>
                                    <td class="py-1.5 px-3 text-right font-semibold">Bs. {{ number_format($prod->total_ingreso, 2) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="py-4 text-center text-slate-400">Sin datos.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Menos vendidos -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                    <h3 class="text-base font-bold text-red-600 mb-3">Top 10 Menos Vendidos</h3>
                    <div class="h-48 mb-4"><canvas id="barBottomChart"></canvas></div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-xs text-left text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 font-semibold border-b border-slate-200">
                                <tr>
                                    <th class="py-2 px-3">Producto</th>
                                    <th class="py-2 px-3 text-right">Cant.</th>
                                    <th class="py-2 px-3 text-right">Ingreso</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($bottomProductos as $prod)
                                <tr>
                                    <td class="py-1.5 px-3 font-medium text-slate-800">{{ $prod->producto_nombre }} <span class="text-slate-400 font-normal">({{ $prod->tipo_nombre }})</span></td>
                                    <td class="py-1.5 px-3 text-right">{{ $prod->total_cantidad }}</td>
                                    <td class="py-1.5 px-3 text-right font-semibold">Bs. {{ number_format($prod->total_ingreso, 2) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="py-4 text-center text-slate-400">Sin datos.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Ranking Completo -->
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <h3 class="text-base font-bold text-slate-700 mb-4">Ranking Completo de Productos</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left text-slate-600">
                        <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase border-b border-slate-200">
                            <tr>
                                <th class="py-3 px-4">#</th>
                                <th class="py-3 px-4">Producto</th>
                                <th class="py-3 px-4">Presentacion</th>
                                <th class="py-3 px-4 text-right">Cantidad</th>
                                <th class="py-3 px-4 text-right">Ingreso Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse($rankingCompleto as $i => $prod)
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="py-2.5 px-4 text-slate-400 font-medium">{{ $i + 1 }}</td>
                                <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $prod->producto_nombre }}</td>
                                <td class="py-2.5 px-4">{{ $prod->tipo_nombre }}</td>
                                <td class="py-2.5 px-4 text-right">{{ $prod->total_cantidad }}</td>
                                <td class="py-2.5 px-4 text-right font-semibold">Bs. {{ number_format($prod->total_ingreso, 2) }}</td>
                            </tr>
                            @empty
                            <tr><td colspan="5" class="py-6 text-center text-slate-400">Sin datos en el periodo seleccionado.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- ═══ PESTAÑA 4: OPERACIONES ════════════════════════════════════════ -->
        <div id="tab-operaciones" class="tab-content p-6 space-y-6 hidden">

            <div class="flex justify-end">
                <a href="{{ route('reportes.export.operaciones', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Exportar CSV
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Rendimiento por Mesa -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                    <h3 class="text-base font-bold text-slate-700 mb-4">Rendimiento por Mesa</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4">Mesa</th>
                                    <th class="py-3 px-4 text-center">Ordenes</th>
                                    <th class="py-3 px-4 text-right">Total</th>
                                    <th class="py-3 px-4 text-right">Promedio</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($rendimientoMesas as $mesa)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-2.5 px-4 font-semibold text-slate-800">{{ $mesa->mesa }}</td>
                                    <td class="py-2.5 px-4 text-center">{{ $mesa->total_ordenes }}</td>
                                    <td class="py-2.5 px-4 text-right font-semibold">Bs. {{ number_format($mesa->total_ventas, 2) }}</td>
                                    <td class="py-2.5 px-4 text-right text-slate-500">Bs. {{ number_format($mesa->promedio_orden, 2) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="py-6 text-center text-slate-400">Sin datos de mesas en el periodo.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Control de Anulaciones -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                    <div class="flex justify-between items-start mb-4">
                        <h3 class="text-base font-bold text-slate-700">Control de Anulaciones</h3>
                        @if($totalAnulacionesMonto > 0)
                        <span class="bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full">
                            Total: Bs. {{ number_format($totalAnulacionesMonto, 2) }}
                        </span>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-slate-600">
                            <thead class="bg-slate-50 text-slate-500 text-xs font-semibold uppercase border-b border-slate-200">
                                <tr>
                                    <th class="py-3 px-4">Producto</th>
                                    <th class="py-3 px-4 text-center">Unidades</th>
                                    <th class="py-3 px-4 text-right">Monto</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($anulaciones as $an)
                                <tr class="hover:bg-slate-50 transition-colors">
                                    <td class="py-2.5 px-4 font-medium text-slate-800">{{ $an->producto_nombre }}</td>
                                    <td class="py-2.5 px-4 text-center">{{ $an->total_anulado }}</td>
                                    <td class="py-2.5 px-4 text-right text-red-600 font-semibold">Bs. {{ number_format($an->monto_anulado, 2) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="3" class="py-6 text-center text-slate-400">Sin anulaciones registradas.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- ═══ PESTAÑA 5: CONTABILIDAD ═══════════════════════════════════════ -->
        <div id="tab-contabilidad" class="tab-content p-6 space-y-6 hidden">

            <div class="flex justify-end">
                <a href="{{ route('reportes.export.contabilidad', ['start_date' => $startDate, 'end_date' => $endDate]) }}"
                   class="inline-flex items-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Exportar CSV
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Métodos de Pago -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                    <h3 class="text-base font-bold text-slate-700 mb-4">Ingresos por Metodo de Pago</h3>
                    <div class="h-56 flex items-center justify-center"><canvas id="pieChart"></canvas></div>
                    <div class="mt-4 divide-y divide-slate-100">
                        @foreach($ingresosPorMetodo as $m)
                        <div class="flex justify-between items-center py-2 text-sm">
                            <span class="font-medium text-slate-700">{{ $m->metodo_pago }}</span>
                            <span class="font-bold text-slate-800">Bs. {{ number_format($m->total, 2) }}</span>
                        </div>
                        @endforeach
                    </div>
                </div>

                <!-- Top Clientes -->
                <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                    <h3 class="text-base font-bold text-slate-700 mb-4">Top 5 Mejores Clientes</h3>
                    <div class="space-y-3">
                        @forelse($topClientes as $i => $cliente)
                        <div class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 border border-slate-200">
                            <span class="w-7 h-7 flex-shrink-0 flex items-center justify-center rounded-full bg-slate-700 text-white text-xs font-bold">{{ $i + 1 }}</span>
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-slate-800 text-sm truncate">{{ $cliente->nombre }}</p>
                                <p class="text-xs text-slate-400">{{ ($cliente->ci_nit && $cliente->ci_nit !== '0') ? 'Doc: '.$cliente->ci_nit.' · ' : '' }}{{ $cliente->total_visitas }} visita(s)</p>
                            </div>
                            <span class="font-bold text-emerald-700 text-sm flex-shrink-0">Bs. {{ number_format($cliente->total_gastado, 2) }}</span>
                        </div>
                        @empty
                        <p class="text-sm text-slate-400 text-center py-6">Sin datos de clientes en el periodo.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /tabs wrapper -->
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// ── TAB SYSTEM ────────────────────────────────────────────────────────────────
const TAB_KEY = 'reportes_active_tab';

// Registro de qué gráficos ya fueron inicializados
const _chartsInited = {};

function switchTab(tabId) {
    document.querySelectorAll('.tab-content').forEach(el => el.classList.add('hidden'));
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.classList.remove('border-orange-500', 'text-orange-600', 'bg-white');
        btn.classList.add('border-transparent', 'text-slate-500');
    });
    document.getElementById(tabId).classList.remove('hidden');
    const btn = document.querySelector(`[data-tab="${tabId}"]`);
    btn.classList.add('border-orange-500', 'text-orange-600', 'bg-white');
    btn.classList.remove('border-transparent', 'text-slate-500');
    localStorage.setItem(TAB_KEY, tabId);

    // Inicializar gráficos SOLO cuando el tab es visible (lazy init)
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

// ── INICIALIZADOR POR TAB ─────────────────────────────────────────────────────
function initChartsForTab(tabId) {
    const opts = { responsive: true, maintainAspectRatio: false };

    if (tabId === 'tab-resumen') {
        // Líneas: tendencia de ventas
        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: _data.fechasChart,
                datasets: [
                    {
                        label: 'Ventas Reales',
                        data: _data.totalesChart,
                        borderColor: '#f97316', backgroundColor: 'rgba(249,115,22,0.08)',
                        borderWidth: 2.5, tension: 0.35, fill: true,
                        pointBackgroundColor: '#f97316', spanGaps: true
                    },
                    {
                        label: 'Proyeccion (Promedio Movil)',
                        data: _data.prediccionChart,
                        borderColor: '#94a3b8', borderWidth: 2, borderDash: [5,4],
                        tension: 0.35, fill: false,
                        pointBackgroundColor: '#94a3b8', pointRadius: 2
                    }
                ]
            },
            options: { ...opts, plugins: { legend: { position: 'top' }, tooltip: { mode: 'index', intersect: false } }, scales: { y: { beginAtZero: true } } }
        });
    }

    if (tabId === 'tab-ventas') {
        const maxHora = Math.max(..._data.horasData, 1);
        // Barras: horas pico
        new Chart(document.getElementById('horaChart'), {
            type: 'bar',
            data: {
                labels: _data.horasLabels,
                datasets: [{ label: 'Ordenes', data: _data.horasData,
                    backgroundColor: _data.horasData.map(v => `rgba(249,115,22,${0.3 + (v/maxHora)*0.7})`),
                    borderRadius: 4 }]
            },
            options: { ...opts, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
        });
        // Dona: canal de venta
        new Chart(document.getElementById('tipoChart'), {
            type: 'doughnut',
            data: {
                labels: _data.ventasPorTipo.map(d => tipoLabels[d.tipo_orden] || d.tipo_orden),
                datasets: [{ data: _data.ventasPorTipo.map(d => d.total_ventas),
                    backgroundColor: ['#f97316', '#0ea5e9', '#10b981'], borderWidth: 2 }]
            },
            options: { ...opts, plugins: { legend: { position: 'bottom' } } }
        });
    }

    if (tabId === 'tab-productos') {
        // Barras: más vendidos
        new Chart(document.getElementById('barTopChart'), {
            type: 'bar',
            data: {
                labels: _data.topProductos.map(d => d.producto_nombre),
                datasets: [{ label: 'Cantidad', data: _data.topProductos.map(d => d.total_cantidad),
                    backgroundColor: '#10b981', borderRadius: 4 }]
            },
            options: { ...opts, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
        // Barras: menos vendidos
        new Chart(document.getElementById('barBottomChart'), {
            type: 'bar',
            data: {
                labels: _data.bottomProductos.map(d => d.producto_nombre),
                datasets: [{ label: 'Cantidad', data: _data.bottomProductos.map(d => d.total_cantidad),
                    backgroundColor: '#ef4444', borderRadius: 4 }]
            },
            options: { ...opts, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
        });
    }

    if (tabId === 'tab-contabilidad') {
        // Dona: métodos de pago
        new Chart(document.getElementById('pieChart'), {
            type: 'doughnut',
            data: {
                labels: _data.ingresosPorMetodo.map(d => d.metodo_pago),
                datasets: [{ data: _data.ingresosPorMetodo.map(d => d.total),
                    backgroundColor: ['#0ea5e9', '#10b981', '#f59e0b', '#8b5cf6', '#ef4444'], borderWidth: 2 }]
            },
            options: { ...opts, plugins: { legend: { position: 'bottom' } } }
        });
    }
}

// ── ARRANQUE ──────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', function() {
    const saved = localStorage.getItem(TAB_KEY) || 'tab-resumen';
    switchTab(saved); // Inicializa solo los gráficos del tab guardado
});
</script>
@endpush
</x-app-layout>
