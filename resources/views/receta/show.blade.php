<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('inventario') }}" class="text-gray-500 hover:text-orange-600 transition">
                ← Volver al Inventario
            </a>
            <span class="text-gray-300">|</span>
            {{ __('Receta de Presentación') }}
        </div>
    </x-slot>

    {{-- ALERTAS --}}
    @if (session('success'))
        <div id="alert-ok" class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-lg shadow-sm flex justify-between items-center">
            <span>✅ {{ session('success') }}</span>
            <button onclick="document.getElementById('alert-ok').remove()" class="text-emerald-500 hover:text-emerald-700 text-xl font-bold ml-4">×</button>
        </div>
    @endif
    @if (session('error'))
        <div id="alert-err" class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm flex justify-between items-center">
            <span>❌ {{ session('error') }}</span>
            <button onclick="document.getElementById('alert-err').remove()" class="text-red-400 hover:text-red-600 text-xl font-bold ml-4">×</button>
        </div>
    @endif

    {{-- CABECERA DE LA PRESENTACIÓN --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                {{-- Título jerárquico: Presentación > Categoría > Producto --}}
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700 border border-orange-200">
                        📦 Presentación: {{ $presentacion->tipoPresentacion->nombre ?? '—' }}
                    </span>
                    <span class="text-gray-300">›</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                        🏷️ Categoría: {{ $presentacion->producto->categoria->descripcion ?? '—' }}
                    </span>
                    <span class="text-gray-300">›</span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        🍽️ Producto: {{ $presentacion->producto->nombre ?? '—' }}
                    </span>
                </div>
                <h2 class="text-2xl font-bold text-gray-800">
                    📖 Receta — <span class="text-orange-600">{{ $presentacion->tipoPresentacion->nombre ?? '—' }}</span>
                    <span class="text-gray-400 font-normal text-lg">de</span>
                    {{ $presentacion->producto->nombre ?? '—' }}
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Área de preparación: <strong>{{ $presentacion->areaCocina->nombre ?? '—' }}</strong>
                </p>
            </div>
            <div class="bg-slate-50 px-6 py-3 rounded-xl border border-gray-100 text-center">
                <p class="text-xs font-bold text-gray-500 uppercase tracking-wide">Precio de Venta</p>
                <p class="text-2xl font-black text-emerald-600">Bs. {{ number_format($presentacion->precio_venta, 2) }}</p>
            </div>
        </div>
    </div>

    {{-- CONTENIDO PRINCIPAL: RECETA Y FORMULARIO --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Formulario para agregar insumo --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-base font-bold text-gray-800 mb-4">➕ Agregar Ingrediente</h3>
            <form action="{{ route('receta.store', $presentacion->id_presentacion) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Buscar Insumo <span class="text-red-500">*</span></label>
                    <select name="id_insumo" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                        <option value="">-- Seleccionar --</option>
                        @foreach($insumos as $ins)
                            <option value="{{ $ins->id_insumo }}">{{ $ins->nombre }} ({{ $ins->unidadMedida->nombre ?? 'N/A' }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Cantidad Requerida por Plato <span class="text-red-500">*</span></label>
                    <input type="number" step="0.01" name="cantidad_requerida" required
                        placeholder="Ej: 0.25 (para 1/4 pollo), 150 (para gramos)"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                    <p class="text-[11px] text-gray-400 mt-1">Usa decimales para fracciones.</p>
                </div>
                <button type="submit" class="w-full py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold rounded-lg transition shadow-sm">
                    Guardar Ingrediente
                </button>
            </form>
        </div>

        {{-- Lista de ingredientes de la receta --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-800">📖 Receta Actual</h3>
                <span class="text-xs text-gray-500">{{ count($receta) }} ingredientes en total</span>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 text-slate-500 text-xs uppercase font-bold border-b border-gray-100">
                            <th class="p-4 pl-6">Ingrediente</th>
                            <th class="p-4 text-center">Cantidad Exacta</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                        @forelse($receta as $ing)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-4 pl-6">
                                    <div class="font-bold text-gray-800">{{ $ing->insumo_nombre }}</div>
                                </td>
                                <td class="p-4 text-center">
                                    <span class="font-bold text-lg text-blue-600">{{ $ing->cantidad_requerida }}</span>
                                    <span class="text-gray-500 text-xs">{{ $ing->unidad_medida }}</span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="inline-flex rounded-lg shadow-sm">
                                        <button onclick="openEditReceta({{ $ing->id_insumo }}, {{ $ing->cantidad_requerida }}, '{{ addslashes($ing->insumo_nombre) }}', '{{ $ing->unidad_medida }}')" class="px-3 py-1.5 bg-white border border-gray-200 text-blue-600 rounded-l-lg hover:bg-blue-50 text-xs font-semibold">✏️ Ajustar</button>
                                        <form action="{{ route('receta.destroy', [$presentacion->id_presentacion, $ing->id_insumo]) }}" method="POST" class="inline" onsubmit="return confirm('¿Quitar este ingrediente de la receta?')">
                                            @csrf @method('DELETE')
                                            <button class="px-3 py-1.5 bg-white border-y border-r border-gray-200 text-red-600 rounded-r-lg hover:bg-red-50 text-xs font-semibold">🗑️ Quitar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-10 text-center text-gray-400">Esta presentación aún no tiene una receta definida.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL EDITAR CANTIDAD EN RECETA --}}
    <div id="modal-edit-receta" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b"><h2 class="font-bold text-gray-800">✏️ Ajustar Ingrediente</h2><button onclick="closeModal('modal-edit-receta')" class="text-gray-400 hover:text-gray-600 text-2xl">×</button></div>
            <form id="form-edit-receta" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div class="bg-slate-50 p-3 rounded text-sm text-center font-semibold text-gray-700" id="er-label"></div>
                <div>
                    <label class="block text-sm font-semibold mb-1">Nueva Cantidad <span id="er-unidad" class="text-gray-400 font-normal"></span></label>
                    <input type="number" step="0.01" id="er-cantidad" name="cantidad_requerida" required class="w-full border-gray-300 rounded-lg text-sm font-bold text-center text-lg text-orange-600">
                </div>
                <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded-lg font-semibold text-sm">Actualizar Cantidad</button>
            </form>
        </div>
    </div>

    <script>
        function openModal(id)  { document.getElementById(id).classList.remove('hidden'); document.body.classList.add('overflow-hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }
        document.querySelectorAll('[id^="modal-"]').forEach(m => m.addEventListener('click', e => { if(e.target===m) closeModal(m.id); }));

        const BASE_ACTION = "{{ route('receta.update', ['idPres' => $presentacion->id_presentacion, 'idInsumo' => 'INSUMO_ID']) }}";

        function openEditReceta(idInsumo, cant, nombreIns, unidad) {
            document.getElementById('er-cantidad').value = cant;
            document.getElementById('er-label').innerHTML = `Modificando: <b>${nombreIns}</b>`;
            document.getElementById('er-unidad').innerText = `(${unidad})`;
            document.getElementById('form-edit-receta').action = BASE_ACTION.replace('INSUMO_ID', idInsumo);
            openModal('modal-edit-receta');
        }
    </script>
</x-app-layout>
