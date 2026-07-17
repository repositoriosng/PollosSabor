<x-app-layout>
    <x-slot name="header">
        {{ __('Gestión de Productos') }}
    </x-slot>

    {{-- ============================================================ --}}
    {{-- ALERTAS DE ÉXITO / ERROR --}}
    {{-- ============================================================ --}}
    @if (session('success'))
        <div id="alert-success" class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-lg shadow-sm flex justify-between items-center">
            <span>✅ {{ session('success') }}</span>
            <button onclick="document.getElementById('alert-success').remove()" class="text-emerald-500 hover:text-emerald-700 text-lg font-bold ml-4">×</button>
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm">
            ❌ {{ session('error') }}
        </div>
    @endif

    {{-- ============================================================ --}}
    {{-- CABECERA DE LA SECCIÓN --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Platos y Bebidas del Menú</h3>
                <p class="text-sm text-gray-500">Administra los productos, sus categorías y los precios por presentación.</p>
            </div>
            <button onclick="location.href='{{ route('inventario.create') }}'"
                class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
                ➕ Nuevo Producto
            </button>
        </div>

        {{-- ============================================================ --}}
        {{-- BARRA DE FILTROS --}}
        {{-- ============================================================ --}}
        <div class="px-6 py-3 bg-slate-50 border-b border-gray-100 flex flex-wrap items-center gap-3">
            <span class="text-xs font-bold text-gray-500 uppercase tracking-wide">🔍 Filtrar:</span>
            <select id="filtro-categoria"
                class="border-gray-300 rounded-lg text-sm shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 py-1.5 pr-8">
                <option value="">— Todas las categorías —</option>
                @foreach($categorias as $cat)
                    <option value="{{ $cat->idcategoria }}">{{ $cat->descripcion }}</option>
                @endforeach
            </select>
            <select id="filtro-presentacion"
                class="border-gray-300 rounded-lg text-sm shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 py-1.5 pr-8">
                <option value="">— Todas las presentaciones —</option>
                @foreach($tiposPresentacion as $tp)
                    <option value="{{ $tp->id_tipo }}">{{ $tp->nombre }}</option>
                @endforeach
            </select>
                <div class="inline-flex items-center gap-2">
                    <button type="button" id="btn-todos" onclick="filtrarTipoReceta('todos')"
                        class="text-xs font-semibold px-3 py-1 rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-orange-50 transition">Todos</button>
                    <button type="button" id="btn-platos" onclick="filtrarTipoReceta('platos')"
                        class="text-xs font-semibold px-3 py-1 rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-orange-50 transition">Solo Platos</button>
                    <button type="button" id="btn-productos" onclick="filtrarTipoReceta('productos')"
                        class="text-xs font-semibold px-3 py-1 rounded-lg bg-white border border-gray-300 text-gray-700 hover:bg-orange-50 transition">Productos sin receta</button>
                </div>
                <button onclick="limpiarFiltros()" class="text-xs text-gray-400 hover:text-orange-600 underline">Limpiar</button>
                <span id="filtro-contador" class="ml-auto text-xs text-gray-400"></span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-100">
                        <tr>
                            <th class="p-4">ID</th>
                            <th class="p-4">Imagen</th>
                            <th class="p-4">Producto</th>
                            <th class="p-4">Categoría</th>
                            <th class="p-4">Presentación</th>
                            <th class="p-4">Precio</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($productos as $prod)
                        @php
                            $categoriaNombre = strtolower($prod->categoria->descripcion ?? '');
                            $tipoReceta = Str::contains($categoriaNombre, ['bebida', 'gaseosa', 'refresco', 'agua', 'jugo']) ? 'producto' : 'plato';
                        @endphp
                        @forelse($prod->presentaciones as $pres)
                            @php
                                $presIds = $prod->presentaciones->pluck('id_tipo')->join(',');
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition group producto-row align-middle"
                                data-idcategoria="{{ $prod->idcategoria }}"
                                data-id-tipo="{{ $pres->id_tipo }}"
                                data-presentaciones="{{ $presIds }}"
                                data-receta-type="{{ $tipoReceta }}">
                                <td class="p-4 pl-6 font-semibold text-gray-400 align-middle">{{ $prod->idproducto }}</td>

                                <td class="p-4 align-middle">
                                    <div class="w-8 h-8 rounded-md overflow-hidden border border-slate-200 bg-slate-50 flex-shrink-0">
                                        @if($pres->imagen)
                                            <img src="{{ asset('storage/' . $pres->imagen) }}" 
                                             class="w-full h-full object-cover" 
                                             alt="{{ $prod->nombre }} - {{ $pres->tipoPresentacion->nombre ?? '—' }}">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-slate-300">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                 <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <td class="p-4 align-middle">
                                    <div class="flex items-center gap-2">
                                        <div>
                                            <div class="font-bold text-slate-800">{{ $prod->nombre }}</div>
                                            <div class="text-xs text-slate-400">{{ Str::limit($prod->descripcion, 40) }}</div>
                                        </div>
                                        <button onclick='openEditProducto(@json($prod), @json($categorias))'
                                            class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-md transition" title="Editar Info Producto">
                                            ✏️
                                        </button>
                                    </div>
                                </td>

                                <td class="p-4 align-middle">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-50 text-orange-700 border border-orange-100 block w-max mb-1">
                                        {{ $prod->categoria->descripcion ?? 'Sin categoría' }}
                                    </span>
                                    @if($prod->subcategoria)
                                        <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-100 block w-max">
                                            {{ $prod->subcategoria->nombre }}
                                        </span>
                                    @endif
                                </td>

                                <td class="p-4 align-middle">
                                    <div>
                                        <div class="font-semibold text-slate-700">{{ $pres->tipoPresentacion->nombre ?? '—' }}</div>
                                        <div class="text-xs text-gray-400">({{ $pres->areaCocina->nombre ?? '—' }})</div>
                                        @if(!$pres->disponible)
                                            <span class="text-red-400 text-[10px] font-semibold">🚫 No disponible</span>
                                        @endif
                                    </div>
                                </td>

                                <td class="p-4 align-middle">
                                    <span class="text-orange-600 font-semibold">Bs. {{ number_format($pres->precio_venta, 2) }}</span>
                                </td>

                                <td class="p-4 text-center align-middle">
                                    <div class="inline-flex rounded-lg shadow-sm gap-1">
                                        @if($tipoReceta === 'plato')
                                            <a href="{{ route('receta.show', $pres->id_presentacion) }}"
                                                class="px-2 py-2 bg-white border border-gray-200 text-emerald-600 rounded-l-lg hover:bg-emerald-50 transition text-xs" title="Ver Receta">📖</a>
                                        @else
                                            <span class="px-2 py-2 bg-gray-100 border border-gray-200 text-gray-400 rounded-l-lg text-xs" title="No aplica receta">📖</span>
                                        @endif
                                        <button onclick='openEditPresentacion(@json($pres))'
                                            class="px-2 py-2 bg-white border-y border-r border-gray-200 text-blue-600 hover:bg-blue-50 transition text-xs" title="Editar">✏️</button>
                                        <form action="{{ route('presentacion.destroy', $pres->id_presentacion) }}" method="POST" class="inline"
                                            onsubmit="return confirm('¿Eliminar esta presentación?')">
                                            @csrf @method('DELETE')
                                            <button class="px-2 py-2 bg-white border-y border-r border-gray-200 text-red-600 rounded-r-lg hover:bg-red-50 transition text-xs" title="Eliminar">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="hover:bg-slate-50/80 transition group producto-row align-middle"
                                data-idcategoria="{{ $prod->idcategoria }}"
                                data-id-tipo=""
                                data-presentaciones=""
                                data-receta-type="{{ $tipoReceta }}">
                                <td class="p-4 pl-6 font-semibold text-gray-400 align-middle">{{ $prod->idproducto }}</td>
                                <td class="p-4 align-middle">
                                    <div class="w-8 h-8 rounded-md overflow-hidden border border-slate-200 bg-slate-50 flex-shrink-0 flex items-center justify-center text-slate-300">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                         <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                </td>
                                <td class="p-4 align-middle">
                                    <div class="flex items-center gap-2">
                                        <div>
                                            <div class="font-bold text-slate-800">{{ $prod->nombre }}</div>
                                            <div class="text-xs text-slate-400">{{ Str::limit($prod->descripcion, 40) }}</div>
                                        </div>
                                        <button onclick='openEditProducto(@json($prod), @json($categorias))'
                                            class="p-1.5 text-gray-400 hover:text-blue-600 hover:bg-blue-50 rounded-md transition" title="Editar Info Producto">
                                            ✏️
                                        </button>
                                    </div>
                                </td>
                                <td class="p-4 align-middle">
                                    <span class="px-2 py-1 text-xs font-semibold rounded-full bg-orange-50 text-orange-700 border border-orange-100 block w-max mb-1">
                                        {{ $prod->categoria->descripcion ?? 'Sin categoría' }}
                                    </span>
                                    @if($prod->subcategoria)
                                        <span class="px-2 py-0.5 text-[10px] font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-100 block w-max">
                                            {{ $prod->subcategoria->nombre }}
                                        </span>
                                    @endif
                                </td>
                                <td class="p-4 text-center align-middle" colspan="2">
                                    <span class="text-xs text-gray-400 italic">Sin presentaciones</span>
                                </td>
                                <td class="p-4 text-center align-middle">
                                    <button onclick="openAddPresentacion({{ $prod->idproducto }}, '{{ addslashes($prod->nombre) }}', {{ $prod->idcategoria }})"
                                        class="px-2 py-2 bg-orange-50 border border-orange-200 text-orange-600 rounded-lg hover:bg-orange-100 transition text-xs font-bold">
                                        + Agregar
                                    </button>
                                </td>
                            </tr>
                        @endforelse
                    @empty
                        <tr>
                            <td colspan="7" class="p-10 text-center text-gray-400">
                                <div class="text-4xl mb-2">🍗</div>
                                <p class="font-medium">No hay productos registrados aún.</p>
                                <p class="text-xs mt-1">Haz clic en "Nuevo Producto" para comenzar.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    


    {{-- ============================================================ --}}
    {{-- MODAL: EDITAR PRODUCTO --}}
    {{-- ============================================================ --}}
    <div id="modal-editar-producto" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between p-6 border-b">
                <h2 class="text-lg font-bold text-gray-800">✏️ Editar Producto</h2>
                <button onclick="closeModal('modal-editar-producto')" class="text-gray-400 hover:text-gray-600 text-2xl font-light">×</button>
            </div>
            <form id="form-editar-producto" method="POST" class="p-6 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre del Plato / Producto <span class="text-red-500">*</span></label>
                    <input type="text" id="edit-nombre" name="nombre" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Descripción</label>
                    <textarea id="edit-descripcion" name="descripcion" rows="2"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200"></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Categoría <span class="text-red-500">*</span></label>
                    <select id="edit-idcategoria" name="idcategoria" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Subcategoría (Opcional)</label>
                    <select id="edit-idsubcategoria" name="idsubcategoria"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                        <option value="">-- Seleccionar --</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-editar-producto')"
                        class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition">Cancelar</button>
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow-sm">💾 Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- MODAL: AGREGAR PRESENTACIÓN --}}
    {{-- ============================================================ --}}
    <div id="modal-add-presentacion" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between p-6 border-b">
                <div>
                    <h2 class="text-lg font-bold text-gray-800">💰 Agregar Presentación / Precio</h2>
                    <p id="add-pres-producto-nombre" class="text-sm text-orange-600 font-medium mt-0.5"></p>
                </div>
                <button onclick="closeModal('modal-add-presentacion')" class="text-gray-400 hover:text-gray-600 text-2xl font-light">×</button>
            </div>
            <form id="form-add-presentacion" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tipo de Presentación <span class="text-red-500">*</span></label>
                        <select id="add-pres-tipo" name="id_tipo" required
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                            <option value="">-- Cargando... --</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Precio de Venta (Bs.) <span class="text-red-500">*</span></label>
                        <input type="number" name="precio_venta" step="0.01" min="0" placeholder="0.00" required
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Área de Preparación <span class="text-red-500">*</span></label>
                        <select name="id_area" required
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                            <option value="">-- Seleccionar área --</option>
                            @foreach($areasCocina as $area)
                                <option value="{{ $area->id_area }}">{{ $area->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="disponible" id="add-disponible" checked
                        class="rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                    <label for="add-disponible" class="text-sm font-medium text-gray-700">Disponible en el menú ahora mismo</label>
                </div>
                <div class="col-span-2 mt-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Imagen de la Presentación (Opcional)</label>
                    <input type="file" name="imagen" accept="image/*" 
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                    <p class="text-xs text-gray-500 mt-1">Formatos permitidos: JPG, JPEG, PNG. Tamaño máximo: 2MB.</p>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-add-presentacion')"
                        class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition">Cancelar</button>
                    <button type="submit"
                        class="px-5 py-2 bg-orange-600 text-white rounded-lg font-semibold hover:bg-orange-700 transition shadow-sm">💾 Agregar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- MODAL: EDITAR PRESENTACIÓN --}}
    {{-- ============================================================ --}}
    <div id="modal-edit-presentacion" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg">
            <div class="flex items-center justify-between p-6 border-b">
                <h2 class="text-lg font-bold text-gray-800">✏️ Editar Presentación</h2>
                <button onclick="closeModal('modal-edit-presentacion')" class="text-gray-400 hover:text-gray-600 text-2xl font-light">×</button>
            </div>
            <form id="form-edit-presentacion" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf @method('PUT')
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Tipo de Presentación <span class="text-red-500">*</span></label>
                        <select id="epres-tipo" name="id_tipo" required
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                            @foreach($tiposPresentacion as $tp)
                                <option value="{{ $tp->id_tipo }}">{{ $tp->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Precio de Venta (Bs.) <span class="text-red-500">*</span></label>
                        <input type="number" id="epres-precio" name="precio_venta" step="0.01" min="0" required
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Área de Preparación <span class="text-red-500">*</span></label>
                        <select id="epres-area" name="id_area" required
                            class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                            <option value="">-- Seleccionar área --</option>
                            @foreach($areasCocina as $area)
                                <option value="{{ $area->id_area }}">{{ $area->nombre }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="epres-disponible" name="disponible"
                        class="rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                    <label for="epres-disponible" class="text-sm font-medium text-gray-700">Disponible en el menú ahora mismo</label>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-3 items-center border border-gray-100 p-3 rounded-lg bg-gray-50/50">
                    <div id="epres-image-container" class="col-span-1 flex flex-col items-center justify-center border-r border-gray-200 pr-2">
                        <p class="text-xs text-gray-500 mb-1 font-bold">Imagen actual</p>
                        <div id="epres-current-image" class="flex justify-center"></div>
                    </div>
                    <div class="col-span-2 pl-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Cambiar Imagen</label>
                        <input type="file" name="imagen" accept="image/*" 
                            class="w-full border-gray-300 rounded-lg shadow-sm text-sm focus:border-orange-500 focus:ring focus:ring-orange-200 bg-white">
                        <p class="text-xs text-gray-500 mt-1 leading-tight">Formatos: JPG, PNG. Max: 2MB.<br>Dejar vacío para mantener la actual.</p>
                    </div>
                </div>
                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" onclick="closeModal('modal-edit-presentacion')"
                        class="px-5 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition">Cancelar</button>
                    <button type="submit"
                        class="px-5 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition shadow-sm">💾 Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ============================================================ --}}
    {{-- JAVASCRIPT --}}
    {{-- ============================================================ --}}
    <script>
        const BASE_URL = "{{ url('/') }}";

        // ── Modales ──────────────────────────────────────────────────
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
        document.querySelectorAll('[id^="modal-"]').forEach(modal => {
            modal.addEventListener('click', e => { if (e.target === modal) closeModal(modal.id); });
        });

        // ── Desplegable de presentaciones ────────────────────────────
        // Esta función ya no es necesaria con la nueva estructura de filas separadas

        // ── Filtros de tabla ─────────────────────────────────────────
        
        // Construir un mapa de presentaciones por categoría
        function construirMapaPresentacionesPorCategoria() {
            const mapa = {};
            const rows = document.querySelectorAll('.producto-row');
            rows.forEach(row => {
                const cat = row.dataset.idcategoria;
                const tipo = row.dataset.idTipo;
                if (!mapa[cat]) mapa[cat] = new Set();
                if (tipo) mapa[cat].add(tipo);
            });
            return mapa;
        }
        
        const mapaPresentaciones = construirMapaPresentacionesPorCategoria();
        let tipoRecetaSeleccionado = 'todos';

        function actualizarBotonesTipoReceta() {
            const botones = {
                todos: document.getElementById('btn-todos'),
                platos: document.getElementById('btn-platos'),
                productos: document.getElementById('btn-productos'),
            };
            Object.entries(botones).forEach(([tipo, boton]) => {
                boton.classList.toggle('bg-orange-100', tipoRecetaSeleccionado === tipo);
                boton.classList.toggle('border-orange-300', tipoRecetaSeleccionado === tipo);
                boton.classList.toggle('text-orange-700', tipoRecetaSeleccionado === tipo);
                boton.classList.toggle('bg-white', tipoRecetaSeleccionado !== tipo);
                boton.classList.toggle('border-gray-300', tipoRecetaSeleccionado !== tipo);
                boton.classList.toggle('text-gray-700', tipoRecetaSeleccionado !== tipo);
            });
        }

        function filtrarTipoReceta(tipo) {
            tipoRecetaSeleccionado = tipo;
            actualizarBotonesTipoReceta();
            aplicarFiltros();
        }

        // Actualizar opciones del filtro de presentación basado en categoría
        function actualizarOpcionesPresentacion() {
            const catSeleccionada = document.getElementById('filtro-categoria').value.trim();
            const selectPres = document.getElementById('filtro-presentacion');
            const opcionActual = selectPres.value; // Guardar la opción actual
            
            // Obtener todas las opciones originales
            const todasLasOpciones = @json($tiposPresentacion->map(function($tp) { return ['id' => $tp->id_tipo, 'nombre' => $tp->nombre]; }));
            
            // Filtrar opciones según la categoría
            let opcionesDisponibles = todasLasOpciones;
            if (catSeleccionada) {
                const tiposEnCategoria = mapaPresentaciones[catSeleccionada] || new Set();
                opcionesDisponibles = todasLasOpciones.filter(opt => tiposEnCategoria.has(String(opt.id)));
            }
            
            // Reconstruir el select
            selectPres.innerHTML = '<option value="">— Todas las presentaciones —</option>';
            opcionesDisponibles.forEach(opt => {
                const option = document.createElement('option');
                option.value = opt.id;
                option.textContent = opt.nombre;
                selectPres.appendChild(option);
            });
            
            // Restaurar la opción anterior si sigue disponible, sino limpiar
            if (opcionesDisponibles.some(opt => opt.id == opcionActual)) {
                selectPres.value = opcionActual;
            } else {
                selectPres.value = '';
            }
            
            // Aplicar filtros después de actualizar opciones
            aplicarFiltros();
        }
        
        function aplicarFiltros() {
            const cat  = document.getElementById('filtro-categoria').value.trim();
            const pres = document.getElementById('filtro-presentacion').value.trim();
            const rows = document.querySelectorAll('.producto-row');
            let visible = 0;
            rows.forEach(row => {
                const rowCat       = String(row.dataset.idcategoria || '').trim();
                const rowTipo      = String(row.dataset.idTipo || '').trim();
                const rowRecetaTipo = String(row.dataset.recetaType || 'plato').trim();

                // Filtro de categoría
                const matchCat = !cat || rowCat === cat;

                // Filtro de presentación (por tipo de presentación)
                const matchPres = !pres || rowTipo === pres;

                // Filtro de tipo de receta
                const matchTipoReceta = tipoRecetaSeleccionado === 'todos'
                    || (tipoRecetaSeleccionado === 'platos' && rowRecetaTipo === 'plato')
                    || (tipoRecetaSeleccionado === 'productos' && rowRecetaTipo === 'producto');

                const show = matchCat && matchPres && matchTipoReceta;
                row.classList.toggle('hidden', !show);
                if (show) visible++;
            });
            const contador = document.getElementById('filtro-contador');
            contador.textContent = (cat || pres || tipoRecetaSeleccionado !== 'todos') ? `${visible} presentación(es) encontrada(s)` : '';
        }

        function limpiarFiltros() {
            document.getElementById('filtro-categoria').value    = '';
            document.getElementById('filtro-presentacion').value = '';
            tipoRecetaSeleccionado = 'todos';
            actualizarBotonesTipoReceta();
            aplicarFiltros();
            actualizarOpcionesPresentacion(); // Restaurar todas las opciones
        }

        document.getElementById('filtro-categoria').addEventListener('change', actualizarOpcionesPresentacion);
        document.getElementById('filtro-presentacion').addEventListener('change', aplicarFiltros);
        document.addEventListener('DOMContentLoaded', function() {
            actualizarBotonesTipoReceta();
        });

        // ── Editar Producto ──────────────────────────────────────────
        function openEditProducto(prod, categorias) {
            document.getElementById('edit-nombre').value = prod.nombre;
            document.getElementById('edit-descripcion').value = prod.descripcion || '';
            const selCat = document.getElementById('edit-idcategoria');
            selCat.innerHTML = categorias.map(c =>
                `<option value="${c.idcategoria}" ${c.idcategoria == prod.idcategoria ? 'selected' : ''}>${c.descripcion}</option>`
            ).join('');
            
            const selSub = document.getElementById('edit-idsubcategoria');
            
            // Función para cargar subcategorías
            const cargarSubcategorias = (idCat, idSubSelected = null) => {
                selSub.innerHTML = '<option value="">-- Seleccionar --</option>';
                if (!idCat) return;
                fetch(`${BASE_URL}/setup/ajax/subcategorias?idcategoria=${idCat}`)
                    .then(res => res.json())
                    .then(data => {
                        data.forEach(sub => {
                            selSub.innerHTML += `<option value="${sub.idsubcategoria}" ${idSubSelected == sub.idsubcategoria ? 'selected' : ''}>${sub.nombre}</option>`;
                        });
                    });
            };

            // Cargar inicial
            cargarSubcategorias(prod.idcategoria, prod.idsubcategoria);

            // Escuchar cambios
            selCat.onchange = function() {
                cargarSubcategorias(this.value);
            };

            document.getElementById('form-editar-producto').action = `${BASE_URL}/inventario/${prod.idproducto}`;
            openModal('modal-editar-producto');
        }

        // ── Agregar Presentación ─────────────────────────────────────
        function openAddPresentacion(idProducto, nombreProducto, idCat) {
            document.getElementById('add-pres-producto-nombre').textContent = '→ ' + nombreProducto;
            document.getElementById('form-add-presentacion').action = `${BASE_URL}/inventario/${idProducto}/presentaciones`;
            
            const selTipo = document.getElementById('add-pres-tipo');
            selTipo.innerHTML = '<option value="">-- Cargando... --</option>';
            
            fetch(`${BASE_URL}/setup/ajax/tipospres?idcategoria=${idCat}`)
                .then(res => res.json())
                .then(data => {
                    selTipo.innerHTML = '<option value="">-- Seleccionar presentación --</option>';
                    data.forEach(tp => {
                        selTipo.innerHTML += `<option value="${tp.id_tipo}">${tp.nombre}</option>`;
                    });
                });
            
            openModal('modal-add-presentacion');
        }

        // ── Editar Presentación ──────────────────────────────────────
        function openEditPresentacion(pres) {
            document.getElementById('epres-tipo').value = pres.id_tipo;
            document.getElementById('epres-precio').value = pres.precio_venta;
            document.getElementById('epres-area').value = pres.id_area;
            document.getElementById('epres-disponible').checked = pres.disponible == true || pres.disponible == 1;
            
            // Mostrar imagen actual
            const imageContainer = document.getElementById('epres-current-image');
            if (pres.imagen) {
                imageContainer.innerHTML = `<img src="${BASE_URL}/storage/${pres.imagen}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 0.5rem; border: 1px solid #e5e7eb;" alt="Imagen actual">`;
            } else {
                imageContainer.innerHTML = '<p class="text-sm text-gray-500">Sin imagen</p>';
            }
            
            document.getElementById('form-edit-presentacion').action = `${BASE_URL}/presentaciones/${pres.id_presentacion}`;
            openModal('modal-edit-presentacion');
        }
    </script>

</x-app-layout>