<x-app-layout>
    <x-slot name="header">
        {{ __('Nuevo Producto') }}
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
    {{-- FORMULARIO DE NUEVO PRODUCTO --}}
    {{-- ============================================================ --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gray-50/50">
            <div class="flex items-center gap-3 mb-2">
                <h3 class="text-2xl font-bold text-gray-800">Registrar Nuevo Producto</h3>
            </div>
            <p class="text-sm text-gray-500">Completa la información básica del producto y su primera presentación con precio.</p>
        </div>

        <form action="{{ route('inventario.store') }}" method="POST" enctype="multipart/form-data" class="p-8">
            @csrf

            {{-- ======== INFORMACIÓN DEL PRODUCTO ======== --}}
            <div class="mb-8">
                <h4 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b-2 border-orange-200">Información del Producto</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Nombre del Producto --}}
                    <div class="md:col-span-2">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Nombre del Plato / Producto <span class="text-red-500">*</span></label>
                        <input type="text" name="nombre" placeholder="Ej: Pollo a la Brasa" value="{{ old('nombre') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition @error('nombre') border-red-500 @enderror">
                        @error('nombre')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Categoría --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Categoría <span class="text-red-500">*</span></label>
                        <select name="idcategoria" id="select-categoria" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition @error('idcategoria') border-red-500 @enderror">
                            <option value="">-- Seleccionar categoría --</option>
                            @foreach($categorias as $cat)
                                <option value="{{ $cat->idcategoria }}" {{ old('idcategoria') == $cat->idcategoria ? 'selected' : '' }}>
                                    {{ $cat->descripcion }}
                                </option>
                            @endforeach
                        </select>
                        @error('idcategoria')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Subcategoría --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Subcategoría (Opcional)</label>
                        <select name="idsubcategoria" id="select-subcategoria"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition @error('idsubcategoria') border-red-500 @enderror">
                            <option value="">-- Seleccionar primero categoría --</option>
                        </select>
                        @error('idsubcategoria')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Descripción --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Descripción Opcional</label>
                        <textarea name="descripcion" rows="3" placeholder="Detalles de preparación, acompañamientos..." 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition">{{ old('descripcion') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- ======== PRIMERA PRESENTACIÓN ======== --}}
            <div class="mb-8">
                <h4 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b-2 border-orange-200">Primera Presentación y Precio</h4>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    {{-- Tipo de Presentación --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Tipo de Presentación <span class="text-red-500">*</span></label>
                        <select name="id_tipo" id="select-tipopres" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition @error('id_tipo') border-red-500 @enderror">
                            <option value="">-- Seleccionar categoría primero --</option>
                        </select>
                        @error('id_tipo')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Precio de Venta --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Precio Venta (Bs.) <span class="text-red-500">*</span></label>
                        <input type="number" name="precio_venta" step="0.01" min="0" placeholder="0.00" value="{{ old('precio_venta') }}" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition @error('precio_venta') border-red-500 @enderror">
                        @error('precio_venta')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Área de Preparación --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Área de Preparación <span class="text-red-500">*</span></label>
                        <select name="id_area" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition @error('id_area') border-red-500 @enderror">
                            <option value="">-- Seleccionar área --</option>
                            @foreach($areasCocina as $area)
                                <option value="{{ $area->id_area }}" {{ old('id_area') == $area->id_area ? 'selected' : '' }}>
                                    {{ $area->nombre }}
                                </option>
                            @endforeach
                        </select>
                        @error('id_area')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Imagen de la Presentación --}}
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Imagen de la Presentación</label>
                        <input type="file" name="imagen" accept="image/*"
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition @error('imagen') border-red-500 @enderror">
                        <p class="text-xs text-gray-500 mt-1">Formatos permitidos: JPG, JPEG, PNG. Tamaño máximo: 2MB.</p>
                        @error('imagen')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- ======== RECETA / INSUMOS ======== --}}
            <div class="mb-8">
                <h4 class="text-lg font-bold text-gray-800 mb-4 pb-2 border-b-2 border-orange-200">Receta e Insumos</h4>
                <p class="text-sm text-gray-500 mb-4">Agrega los ingredientes necesarios para esta presentación. Puedes registrar varias materias primas aquí.</p>

                <div id="insumos-rows" class="space-y-4">
                    @if(old('insumos'))
                        @foreach(old('insumos') as $index => $rows)
                            <div class="grid grid-cols-12 gap-3 items-end border border-gray-200 rounded-xl p-4">
                                <div class="col-span-6">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Insumo <span class="text-red-500">*</span></label>
                                    <select name="insumos[{{ $index }}][id_insumo]" required
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition">
                                        <option value="">-- Seleccionar insumo --</option>
                                        @foreach($insumos as $ins)
                                            <option value="{{ $ins->id_insumo }}" {{ isset($rows['id_insumo']) && $rows['id_insumo'] == $ins->id_insumo ? 'selected' : '' }}>
                                                {{ $ins->nombre }} ({{ $ins->unidadMedida->nombre ?? 'N/A' }})
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-span-4">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Cantidad <span class="text-red-500">*</span></label>
                                    <input type="number" name="insumos[{{ $index }}][cantidad_requerida]" step="0.01" min="0.01" placeholder="0.00" required
                                        value="{{ $rows['cantidad_requerida'] ?? '' }}"
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition">
                                </div>
                                <div class="col-span-2">
                                    <button type="button" onclick="removeInsumoRow(this)"
                                        class="w-full px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition">
                                        ✕</button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p id="empty-insumos-msg" class="text-gray-400 italic text-sm py-4 px-2">No se han agregado insumos. El producto se registrará sin receta (ideal para bebidas o productos envasados).</p>
                    @endif
                </div>

                <button type="button" onclick="addInsumoRow()"
                    class="px-5 py-2 bg-white border border-orange-300 text-orange-700 rounded-lg font-semibold hover:bg-orange-50 transition">
                    ➕ Agregar ingrediente</button>
            </div>

            {{-- ======== BOTONES DE ACCIÓN ======== --}}
            <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                <a href="{{ route('inventario') }}"
                    class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition">
                    ← Cancelar
                </a>
                <button type="submit"
                    class="px-6 py-2.5 bg-orange-600 text-white rounded-lg font-semibold hover:bg-orange-700 transition shadow-sm">
                    💾 Guardar Producto
                </button>
            </div>
        </form>
    </div>

    <script>
        let insumoIndex = {{ old('insumos') ? count(old('insumos')) : 0 }};
        
        function addInsumoRow() {
            const container = document.getElementById('insumos-rows');
            
            // Remove the empty state message if it exists
            const emptyMsg = document.getElementById('empty-insumos-msg');
            if (emptyMsg) {
                emptyMsg.remove();
            }

            const html = `
                <div class="grid grid-cols-12 gap-3 items-end border border-gray-200 rounded-xl p-4">
                    <div class="col-span-6">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Insumo <span class="text-red-500">*</span></label>
                        <select name="insumos[${insumoIndex}][id_insumo]" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition">
                            <option value="">-- Seleccionar insumo --</option>
                            @foreach($insumos as $ins)
                                <option value="{{ $ins->id_insumo }}">{{ $ins->nombre }} ({{ $ins->unidadMedida->nombre ?? 'N/A' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-span-4">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Cantidad <span class="text-red-500">*</span></label>
                        <input type="number" name="insumos[${insumoIndex}][cantidad_requerida]" step="0.01" min="0.01" placeholder="0.00" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring-2 focus:ring-orange-200 transition">
                    </div>
                    <div class="col-span-2">
                        <button type="button" onclick="removeInsumoRow(this)"
                            class="w-full px-4 py-2 bg-red-600 text-white rounded-lg font-semibold hover:bg-red-700 transition">
                            ✕</button>
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            insumoIndex++;
        }

        function removeInsumoRow(button) {
            button.closest('.grid').remove();
            const container = document.getElementById('insumos-rows');
            if (container.children.length === 0) {
                container.innerHTML = '<p id="empty-insumos-msg" class="text-gray-400 italic text-sm py-4 px-2">No se han agregado insumos. El producto se registrará sin receta (ideal para bebidas o productos envasados).</p>';
            }
        }

        // AJAX para Subcategorías y Tipos de Presentación
        const selectCategoria = document.getElementById('select-categoria');
        const selectSubcategoria = document.getElementById('select-subcategoria');
        const selectTipopres = document.getElementById('select-tipopres');

        selectCategoria.addEventListener('change', function() {
            const idCat = this.value;
            
            // Limpiar selects
            selectSubcategoria.innerHTML = '<option value="">-- Seleccionar subcategoría --</option>';
            selectTipopres.innerHTML = '<option value="">-- Seleccionar presentación --</option>';

            if (!idCat) return;

            // Fetch Subcategorías
            fetch(`{{ route('setup.ajax.subcategorias') }}?idcategoria=${idCat}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(sub => {
                        selectSubcategoria.innerHTML += `<option value="${sub.idsubcategoria}">${sub.nombre}</option>`;
                    });
                });

            // Fetch Tipos de Presentación
            fetch(`{{ route('setup.ajax.tipospres') }}?idcategoria=${idCat}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(tp => {
                        selectTipopres.innerHTML += `<option value="${tp.id_tipo}">${tp.nombre}</option>`;
                    });
                });
        });

        // Trigger change si ya hay una categoría seleccionada (ej. old input)
        if (selectCategoria.value) {
            // Nota: Aquí se debería setear el selected de subcategoría y tipo_pres con old(), 
            // pero para simplificar, se recomienda seleccionar de nuevo
            selectCategoria.dispatchEvent(new Event('change'));
        }
    </script>
</x-app-layout>
