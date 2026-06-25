<x-app-layout>
    <x-slot name="header">
        {{ __('Almacén e Inventario de Insumos') }}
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

    {{-- TAB NAVIGATION --}}
    @php $activeTab = request('tab', 'stock'); @endphp
    <div class="mb-6 border-b border-gray-200">
        <nav class="flex gap-1 -mb-px" aria-label="Tabs">
            <a href="{{ route('almacen.index', ['tab' => 'stock']) }}"
                class="px-5 py-3 text-sm font-semibold border-b-2 transition-all flex items-center gap-2
                    {{ $activeTab === 'stock' ? 'border-orange-500 text-orange-600 bg-orange-50 rounded-t-lg' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Stock Insumos por Almacén
            </a>
            <a href="{{ route('almacen.index', ['tab' => 'terminados']) }}"
                class="px-5 py-3 text-sm font-semibold border-b-2 transition-all flex items-center gap-2
                    {{ $activeTab === 'terminados' ? 'border-orange-500 text-orange-600 bg-orange-50 rounded-t-lg' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                Stock Productos Terminados
            </a>
        </nav>
    </div>

    {{-- ================================================================ --}}
    {{-- TAB: STOCK POR ALMACÉN (Insumos) --}}
    {{-- ================================================================ --}}
    @if($activeTab === 'stock')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Existencias de Insumos
                </h3>
                <p class="text-sm text-gray-500">Ajusta el inventario físico de materia prima distribuido por almacén.</p>
            </div>
            <button onclick="openModal('modal-nuevo-stock')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Ingresar Stock al Almacén
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase font-bold border-b border-gray-100">
                        <th class="p-4 pl-6">Insumo</th>
                        <th class="p-4">Almacén (Ubicación)</th>
                        <th class="p-4 text-center">Cantidad Actual</th>
                        <th class="p-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($insumos as $ins)
                        @foreach($ins->almacenes as $alm)
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="p-4 pl-6">
                                    <div class="font-bold text-gray-800">{{ $ins->nombre }}</div>
                                    <div class="text-xs text-gray-400">{{ $ins->unidadMedida->nombre ?? 'N/A' }}</div>
                                </td>
                                <td class="p-4 font-semibold text-gray-600 flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1v1H9V7zm5 0h1v1h-1V7zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1z"/></svg>{{ $alm->nombre }}</td>
                                <td class="p-4 text-center">
                                    @php $isLow = $alm->pivot->stock_actual <= $ins->stock_minimo; @endphp
                                    <span class="px-3 py-1 rounded-full font-bold {{ $isLow ? 'bg-red-100 text-red-700' : 'bg-emerald-100 text-emerald-700' }}">
                                        {{ $alm->pivot->stock_actual }}
                                        @if($isLow) ⚠️ @endif
                                    </span>
                                </td>
                                <td class="p-4 text-center">
                                    <div class="inline-flex rounded-lg shadow-sm">
                                        <button onclick="openEditStock({{ $ins->id_insumo }}, {{ $alm->id_almacen }}, {{ $alm->pivot->stock_actual }}, '{{ addslashes($ins->nombre) }}', '{{ addslashes($alm->nombre) }}')" class="px-3 py-1.5 bg-white border border-gray-200 text-blue-600 rounded-l-lg hover:bg-blue-50 text-xs font-semibold flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Ajustar</button>
                                        <form action="{{ route('almacen.stock.destroy') }}" method="POST" class="inline" onsubmit="return confirm('¿Remover este insumo de este almacén?')">
                                            @csrf @method('DELETE')
                                            <input type="hidden" name="id_insumo" value="{{ $ins->id_insumo }}">
                                            <input type="hidden" name="id_almacen" value="{{ $alm->id_almacen }}">
                                            <button class="px-3 py-1.5 bg-white border-y border-r border-gray-200 text-red-600 rounded-r-lg hover:bg-red-50 text-xs font-semibold flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Quitar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    @empty
                        <tr><td colspan="4" class="p-10 text-center text-gray-400">No hay stock registrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ================================================================ --}}
    {{-- TAB: STOCK PRODUCTOS TERMINADOS (Producto_Almacen) --}}
    {{-- ================================================================ --}}
    @if($activeTab === 'terminados')
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    Stock de Productos Terminados
                </h3>
                <p class="text-sm text-gray-500">Ej: Inventario de botellas de refresco, cervezas, o productos empacados listos para la venta.</p>
            </div>
            <button onclick="openModal('modal-nuevo-prodstock')"
                class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Ingresar Producto a Almacén
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase font-bold border-b border-gray-100">
                        <th class="p-4 pl-6">Producto Terminado</th>
                        <th class="p-4">Almacén (Ubicación)</th>
                        <th class="p-4 text-center">Cantidad Actual (Unidades)</th>
                        <th class="p-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($productosStock as $ps)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 pl-6 font-bold text-gray-800">{{ $ps->producto_nombre }}</td>
                            <td class="p-4 font-semibold text-gray-600 flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1v1H9V7zm5 0h1v1h-1V7zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1z"/></svg>{{ $ps->almacen_nombre }}</td>
                            <td class="p-4 text-center">
                                <span class="px-3 py-1 rounded-full font-bold bg-blue-100 text-blue-700">{{ $ps->stock }} unds.</span>
                            </td>
                            <td class="p-4 text-center">
                                <div class="inline-flex rounded-lg shadow-sm">
                                    <button onclick="openEditProdStock({{ $ps->idproducto }}, {{ $ps->id_almacen }}, {{ $ps->stock }}, '{{ addslashes($ps->producto_nombre) }}', '{{ addslashes($ps->almacen_nombre) }}')" class="px-3 py-1.5 bg-white border border-gray-200 text-blue-600 rounded-l-lg hover:bg-blue-50 text-xs font-semibold flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Ajustar</button>
                                    <form action="{{ route('almacen.prodstock.destroy') }}" method="POST" class="inline" onsubmit="return confirm('¿Remover este producto de este almacén?')">
                                        @csrf @method('DELETE')
                                        <input type="hidden" name="idproducto" value="{{ $ps->idproducto }}">
                                        <input type="hidden" name="id_almacen" value="{{ $ps->id_almacen }}">
                                        <button class="px-3 py-1.5 bg-white border-y border-r border-gray-200 text-red-600 rounded-r-lg hover:bg-red-50 text-xs font-semibold flex items-center gap-1"><svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Quitar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-10 text-center text-gray-400">No hay productos terminados en almacén.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    {{-- ================================================================ --}}
    {{-- MODALES --}}
    {{-- ================================================================ --}}

    {{-- Modal Nuevo Stock Insumo --}}
    <div id="modal-nuevo-stock" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b"><h2 class="font-bold text-gray-800 flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>Ingresar Stock (Insumo)</h2><button onclick="closeModal('modal-nuevo-stock')" class="text-gray-400 hover:text-gray-600 text-2xl">×</button></div>
            <form action="{{ route('almacen.stock.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div><label class="block text-sm font-semibold mb-1">Seleccionar Insumo *</label>
                    <select name="id_insumo" required class="w-full border-gray-300 rounded-lg text-sm">
                        <option value="">-- Insumo --</option>@foreach($insumos as $i) <option value="{{ $i->id_insumo }}">{{ $i->nombre }} ({{ $i->unidadMedida->nombre ?? 'N/A' }})</option> @endforeach
                    </select>
                </div>
                <div><label class="block text-sm font-semibold mb-1">Almacén de Destino *</label>
                    <select name="id_almacen" required class="w-full border-gray-300 rounded-lg text-sm">
                        <option value="">-- Almacén --</option>@foreach($almacenes as $a) <option value="{{ $a->id_almacen }}">{{ $a->nombre }}</option> @endforeach
                    </select>
                </div>
                <div><label class="block text-sm font-semibold mb-1">Cantidad a ingresar *</label><input type="number" step="0.01" name="stock_actual" required class="w-full border-gray-300 rounded-lg text-sm"></div>
                <button type="submit" class="w-full py-2 bg-orange-600 text-white rounded-lg font-semibold text-sm">Guardar Stock</button>
            </form>
        </div>
    </div>

    {{-- Modal Editar Stock Insumo --}}
    <div id="modal-edit-stock" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b"><h2 class="font-bold text-gray-800 flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Ajustar Stock (Insumo)</h2><button onclick="closeModal('modal-edit-stock')" class="text-gray-400 hover:text-gray-600 text-2xl">×</button></div>
            <form action="{{ route('almacen.stock.update') }}" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <input type="hidden" id="es-idinsumo" name="id_insumo">
                <input type="hidden" id="es-idalmacen" name="id_almacen">
                <div class="bg-slate-50 p-3 rounded text-sm text-center font-semibold text-gray-700" id="es-label"></div>
                <div><label class="block text-sm font-semibold mb-1">Nueva Cantidad *</label><input type="number" step="0.01" id="es-cantidad" name="stock_actual" required class="w-full border-gray-300 rounded-lg text-sm font-bold text-center text-lg text-orange-600"></div>
                <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded-lg font-semibold text-sm">Actualizar Stock</button>
            </form>
        </div>
    </div>

    {{-- Modal Nuevo Stock Producto Terminado --}}
    <div id="modal-nuevo-prodstock" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b"><h2 class="font-bold text-gray-800 flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>Ingresar Producto Term.</h2><button onclick="closeModal('modal-nuevo-prodstock')" class="text-gray-400 hover:text-gray-600 text-2xl">×</button></div>
            <form action="{{ route('almacen.prodstock.store') }}" method="POST" class="p-5 space-y-4">
                @csrf
                <div><label class="block text-sm font-semibold mb-1">Seleccionar Producto *</label>
                    <select name="idproducto" required class="w-full border-gray-300 rounded-lg text-sm">
                        <option value="">-- Producto --</option>@foreach($productos as $p) <option value="{{ $p->idproducto }}">{{ $p->nombre }}</option> @endforeach
                    </select>
                </div>
                <div><label class="block text-sm font-semibold mb-1">Almacén de Destino *</label>
                    <select name="id_almacen" required class="w-full border-gray-300 rounded-lg text-sm">
                        <option value="">-- Almacén --</option>@foreach($almacenes as $a) <option value="{{ $a->id_almacen }}">{{ $a->nombre }}</option> @endforeach
                    </select>
                </div>
                <div><label class="block text-sm font-semibold mb-1">Cantidad Física (Unidades) *</label><input type="number" name="stock" required class="w-full border-gray-300 rounded-lg text-sm"></div>
                <button type="submit" class="w-full py-2 bg-orange-600 text-white rounded-lg font-semibold text-sm">Guardar Stock</button>
            </form>
        </div>
    </div>

    {{-- Modal Editar Stock Producto Terminado --}}
    <div id="modal-edit-prodstock" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b"><h2 class="font-bold text-gray-800 flex items-center gap-2"><svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Ajustar Producto Term.</h2><button onclick="closeModal('modal-edit-prodstock')" class="text-gray-400 hover:text-gray-600 text-2xl">×</button></div>
            <form action="{{ route('almacen.prodstock.update') }}" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <input type="hidden" id="eps-idprod" name="idproducto">
                <input type="hidden" id="eps-idalm" name="id_almacen">
                <div class="bg-slate-50 p-3 rounded text-sm text-center font-semibold text-gray-700" id="eps-label"></div>
                <div><label class="block text-sm font-semibold mb-1">Nueva Cantidad (Unds.) *</label><input type="number" id="eps-cantidad" name="stock" required class="w-full border-gray-300 rounded-lg text-sm font-bold text-center text-lg text-orange-600"></div>
                <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded-lg font-semibold text-sm">Actualizar Stock</button>
            </form>
        </div>
    </div>


    <script>
        const BASE = "{{ url('/') }}";
        function openModal(id)  { document.getElementById(id).classList.remove('hidden'); document.body.classList.add('overflow-hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }
        document.querySelectorAll('[id^="modal-"]').forEach(m => m.addEventListener('click', e => { if(e.target===m) closeModal(m.id); }));

        function openEditStock(idInsumo, idAlmacen, cant, nombreIns, nombreAlm) {
            document.getElementById('es-idinsumo').value  = idInsumo;
            document.getElementById('es-idalmacen').value = idAlmacen;
            document.getElementById('es-cantidad').value  = cant;
            document.getElementById('es-label').innerHTML = `Ajustar <b>${nombreIns}</b> en<br>${nombreAlm}`;
            openModal('modal-edit-stock');
        }

        function openEditProdStock(idProd, idAlm, cant, nombreProd, nombreAlm) {
            document.getElementById('eps-idprod').value = idProd;
            document.getElementById('eps-idalm').value  = idAlm;
            document.getElementById('eps-cantidad').value = cant;
            document.getElementById('eps-label').innerHTML = `Ajustar <b>${nombreProd}</b> en<br>${nombreAlm}`;
            openModal('modal-edit-prodstock');
        }
    </script>
</x-app-layout>
