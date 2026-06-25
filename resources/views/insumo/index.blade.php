<x-app-layout>
    <x-slot name="header">
        {{ __('Catálogo de Insumos') }}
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

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Materia Prima / Insumos</h3>
                <p class="text-sm text-gray-500">Gestión global del catálogo de insumos que se usan en las recetas.</p>
            </div>
            <button onclick="openModal('modal-nuevo-insumo')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
                ➕ Registrar Insumo
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase font-bold border-b border-gray-100">
                        <th class="p-4 pl-6">ID</th>
                        <th class="p-4">Nombre del Insumo</th>
                        <th class="p-4 text-center">Unidad</th>
                        <th class="p-4 text-center">Costo Aprox.</th>
                        <th class="p-4 text-center">Alerta Stock Mínimo</th>
                        <th class="p-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($insumos as $ins)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 pl-6 font-semibold text-gray-400">N°{{ $ins->id_insumo }}</td>
                            <td class="p-4 font-bold text-gray-800">{{ $ins->nombre }}</td>
                            <td class="p-4 text-center">
                                <span class="px-2 py-1 text-xs font-semibold rounded bg-blue-50 text-blue-700 border border-blue-100">{{ $ins->unidadMedida->nombre ?? 'N/A' }}</span>
                            </td>
                            <td class="p-4 text-center font-semibold text-emerald-600">Bs. {{ number_format($ins->precio_costo_actual, 2) }}</td>
                            <td class="p-4 text-center text-orange-500 font-bold">{{ $ins->stock_minimo }}</td>
                            <td class="p-4 text-center">
                                <div class="inline-flex rounded-lg shadow-sm">
                                    <button onclick='openEditInsumo(@json($ins))' class="px-3 py-1.5 bg-white border border-gray-200 text-blue-600 rounded-l-lg hover:bg-blue-50 text-xs font-semibold">✏️ Editar</button>
                                    <form action="{{ route('insumos.destroy', $ins->id_insumo) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar insumo? Esto borrará el insumo de todos los almacenes y recetas.')">
                                        @csrf @method('DELETE')
                                        <button class="px-3 py-1.5 bg-white border-y border-r border-gray-200 text-red-600 rounded-r-lg hover:bg-red-50 text-xs font-semibold">🗑️ Borrar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-10 text-center text-gray-400">No hay insumos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Nuevo Insumo --}}
    <div id="modal-nuevo-insumo" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between p-5 border-b"><h2 class="font-bold text-gray-800">🥩 Registrar Insumo</h2><button onclick="closeModal('modal-nuevo-insumo')" class="text-gray-400 hover:text-gray-600 text-2xl">×</button></div>
            <form action="{{ route('insumos.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div><label class="block text-sm font-semibold mb-1">Nombre Insumo *</label><input type="text" name="nombre" required class="w-full border-gray-300 rounded-lg text-sm"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-semibold mb-1">Unidad Medida *</label>
                        <select name="id_unidad" required class="w-full border-gray-300 rounded-lg text-sm">
                            @foreach($unidades as $u) <option value="{{ $u->id_unidad }}">{{ $u->nombre }}</option> @endforeach
                        </select>
                    </div>
                    <div><label class="block text-sm font-semibold mb-1">Costo Unitario (Bs.)</label><input type="number" step="0.01" name="precio_costo_actual" value="0" class="w-full border-gray-300 rounded-lg text-sm"></div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-semibold mb-1 text-orange-600">Alerta de Stock Mínimo *</label><input type="number" step="0.01" name="stock_minimo" required value="0" class="w-full border-gray-300 rounded-lg text-sm"></div>
                </div>
                <hr>
                <p class="text-xs text-gray-500 font-bold uppercase">Ingreso a Almacén Inmediato (Opcional)</p>
                <div class="grid grid-cols-2 gap-4 bg-slate-50 p-3 rounded-lg border border-slate-100">
                    <div><label class="block text-xs font-semibold mb-1">Almacén de Destino</label>
                        <select name="id_almacen_inicial" class="w-full border-gray-300 rounded-lg text-sm"><option value="">-- No ingresar ahora --</option>@foreach($almacenes as $a) <option value="{{ $a->id_almacen }}">{{ $a->nombre }}</option> @endforeach</select>
                    </div>
                    <div><label class="block text-xs font-semibold mb-1">Cantidad Inicial</label><input type="number" step="0.01" name="stock_inicial" class="w-full border-gray-300 rounded-lg text-sm"></div>
                </div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-nuevo-insumo')" class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold text-sm">Cancelar</button>
                    <button type="submit" class="flex-1 py-2 bg-orange-600 text-white rounded-lg font-semibold text-sm">Guardar Insumo</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Editar Insumo --}}
    <div id="modal-edit-insumo" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between p-5 border-b"><h2 class="font-bold text-gray-800">✏️ Editar Insumo</h2><button onclick="closeModal('modal-edit-insumo')" class="text-gray-400 hover:text-gray-600 text-2xl">×</button></div>
            <form id="form-edit-insumo" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div><label class="block text-sm font-semibold mb-1">Nombre Insumo *</label><input type="text" id="e-ins-nombre" name="nombre" required class="w-full border-gray-300 rounded-lg text-sm"></div>
                <div class="grid grid-cols-2 gap-4">
                    <div><label class="block text-sm font-semibold mb-1">Unidad Medida *</label>
                        <select id="e-ins-unidad" name="id_unidad" required class="w-full border-gray-300 rounded-lg text-sm">
                            @foreach($unidades as $u) <option value="{{ $u->id_unidad }}">{{ $u->nombre }}</option> @endforeach
                        </select>
                    </div>
                    <div><label class="block text-sm font-semibold mb-1">Costo Unitario (Bs.)</label><input type="number" step="0.01" id="e-ins-costo" name="precio_costo_actual" class="w-full border-gray-300 rounded-lg text-sm"></div>
                </div>
                <div><label class="block text-sm font-semibold mb-1 text-orange-600">Alerta de Stock Mínimo *</label><input type="number" step="0.01" id="e-ins-min" name="stock_minimo" required class="w-full border-gray-300 rounded-lg text-sm"></div>
                <div class="flex gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-edit-insumo')" class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold text-sm">Cancelar</button>
                    <button type="submit" class="flex-1 py-2 bg-blue-600 text-white rounded-lg font-semibold text-sm">Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const BASE = "{{ url('/') }}";
        function openModal(id)  { document.getElementById(id).classList.remove('hidden'); document.body.classList.add('overflow-hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }
        document.querySelectorAll('[id^="modal-"]').forEach(m => m.addEventListener('click', e => { if(e.target===m) closeModal(m.id); }));

        function openEditInsumo(ins) {
            document.getElementById('e-ins-nombre').value = ins.nombre;
            document.getElementById('e-ins-unidad').value = ins.id_unidad;
            document.getElementById('e-ins-costo').value  = ins.precio_costo_actual;
            document.getElementById('e-ins-min').value    = ins.stock_minimo;
            document.getElementById('form-edit-insumo').action = `${BASE}/insumos/${ins.id_insumo}`;
            openModal('modal-edit-insumo');
        }
    </script>
</x-app-layout>
