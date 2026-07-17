<x-app-layout>
    <x-slot name="header">
        {{ __('Setup / Configuración del Sistema') }}
    </x-slot>

    {{-- ALERTAS --}}
    @if (session('success'))
        <div id="alert-ok" class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-lg shadow-sm flex justify-between items-center">
            <span><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>{{ session('success') }}</span>
            <button onclick="document.getElementById('alert-ok').remove()" class="text-emerald-500 hover:text-emerald-700 text-xl font-bold ml-4">×</button>
        </div>
    @endif
    @if (session('error'))
        <div id="alert-err" class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg shadow-sm flex justify-between items-center">
            <span><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>{{ session('error') }}</span>
            <button onclick="document.getElementById('alert-err').remove()" class="text-red-400 hover:text-red-600 text-xl font-bold ml-4">×</button>
        </div>
    @endif

    {{-- TAB NAVIGATION --}}
    @php $activeTab = request('tab', 'categorias'); @endphp
    <div class="mb-6 border-b border-gray-200">
        <nav class="flex gap-1 -mb-px" aria-label="Tabs">
            @foreach([
                ['id' => 'categorias', 'icon' => '<svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>', 'label' => 'Categorías'],
                ['id' => 'subcategorias', 'icon' => '<svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>', 'label' => 'Subcategorías'],
                ['id' => 'almacenes',  'icon' => '<svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1v1H9V7zm5 0h1v1h-1V7zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1z"/></svg>', 'label' => 'Almacenes'],
                ['id' => 'unidades',   'icon' => '<svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>', 'label' => 'Unidades de Medida'],
                ['id' => 'tipospres',  'icon' => '<svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"/></svg>', 'label' => 'Tipos de Presentación'],
                ['id' => 'areascoc',   'icon' => '<svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z"/></svg>', 'label' => 'Áreas de Cocina'],
            ] as $tab)
                <a href="{{ route('setup.index', ['tab' => $tab['id']]) }}"
                    class="px-5 py-3 text-sm font-semibold border-b-2 transition-all
                        {{ $activeTab === $tab['id']
                            ? 'border-orange-500 text-orange-600 bg-orange-50 rounded-t-lg'
                            : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300' }}">
                    {!! $tab['icon'] !!} {{ $tab['label'] }}
                    @if($tab['id'] === 'categorias')
                        <span class="ml-1.5 px-1.5 py-0.5 text-[10px] rounded-full {{ $activeTab === 'categorias' ? 'bg-orange-200 text-orange-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $categorias->count() }}
                        </span>
                    @endif
                    @if($tab['id'] === 'almacenes')
                        <span class="ml-1.5 px-1.5 py-0.5 text-[10px] rounded-full {{ $activeTab === 'almacenes' ? 'bg-orange-200 text-orange-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $almacenes->count() }}
                        </span>
                    @endif
                </a>
            @endforeach
        </nav>
    </div>

    {{-- ================================================================ --}}
    {{-- TAB: CATEGORÍAS --}}
    {{-- ================================================================ --}}
    @if($activeTab === 'categorias')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Formulario de nueva categoría --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-base font-bold text-gray-800 mb-4"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg> Nueva Categoría</h3>
            <form action="{{ route('setup.categorias.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre de la Categoría <span class="text-red-500">*</span></label>
                    <input type="text" name="descripcion" value="{{ old('descripcion') }}"
                        placeholder="Ej: pollos, gaseosas, ensaladas..."
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm" required>
                    @error('descripcion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold rounded-lg transition shadow-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Agregar Categoría
                </button>
            </form>
        </div>

        {{-- Lista de categorías --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-800">Categorías Registradas</h3>
                <span class="text-xs text-gray-500">{{ $categorias->count() }} en total</span>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($categorias as $cat)
                    <div class="flex items-center justify-between p-4 hover:bg-slate-50/60 transition group">
                        <div>
                            <span class="font-semibold text-gray-800">{{ $cat->descripcion }}</span>
                            <span class="ml-2 text-xs text-gray-400">
                                {{ $cat->productos_count }} {{ $cat->productos_count == 1 ? 'producto' : 'productos' }}
                            </span>
                        </div>
                        <div class="flex items-center gap-2 transition">
                            <button onclick='openEditCategoria(@json($cat))'
                                class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar
                            </button>
                            <form action="{{ route('setup.categorias.destroy', $cat->idcategoria) }}" method="POST"
                                onsubmit="return confirm('¿Eliminar la categoría «{{ $cat->descripcion }}»?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-red-600 hover:bg-red-50 rounded-lg transition
                                    {{ $cat->productos_count > 0 ? 'opacity-40 cursor-not-allowed' : '' }}"
                                    {{ $cat->productos_count > 0 ? 'disabled title=No se puede eliminar, tiene productos asignados' : '' }}>
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400">
                        <p class="text-3xl mb-2"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg></p>
                        <p class="font-medium">No hay categorías registradas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- ================================================================ --}}
    {{-- TAB: SUBCATEGORÍAS --}}
    {{-- ================================================================ --}}
    @if($activeTab === 'subcategorias')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Formulario de nueva subcategoría --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-base font-bold text-gray-800 mb-4"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg> Nueva Subcategoría</h3>
            <form action="{{ route('setup.subcategorias.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre de la Subcategoría <span class="text-red-500">*</span></label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}"
                        placeholder="Ej: Gaseosas, Jugos, Platos Criollos..."
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm" required>
                    @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Categoría Padre <span class="text-red-500">*</span></label>
                    <select name="idcategoria" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm" required>
                        <option value="">Seleccione Categoría</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->idcategoria }}" {{ old('idcategoria') == $cat->idcategoria ? 'selected' : '' }}>{{ $cat->descripcion }}</option>
                        @endforeach
                    </select>
                    @error('idcategoria') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold rounded-lg transition shadow-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Agregar Subcategoría
                </button>
            </form>
        </div>

        {{-- Lista de subcategorías --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-800">Subcategorías Registradas</h3>
                <span class="text-xs text-gray-500">{{ $subcategorias->count() }} en total</span>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($subcategorias as $sub)
                    <div class="flex items-center justify-between p-4 hover:bg-slate-50/60 transition group">
                        <div>
                            <span class="font-semibold text-gray-800">{{ $sub->nombre }}</span>
                            <span class="ml-2 text-xs text-gray-500 bg-gray-100 px-2 py-0.5 rounded-full border border-gray-200">
                                {{ $sub->categoria->descripcion ?? 'N/A' }}
                            </span>
                            <div class="text-xs text-gray-400 mt-1">
                                {{ $sub->productos_count }} {{ $sub->productos_count == 1 ? 'producto' : 'productos' }}
                            </div>
                        </div>
                        <div class="flex items-center gap-2 transition">
                            <button onclick='openEditSubcategoria(@json($sub))'
                                class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar
                            </button>
                            <form action="{{ route('setup.subcategorias.destroy', $sub->idsubcategoria) }}" method="POST"
                                onsubmit="return confirm('¿Eliminar la subcategoría «{{ $sub->nombre }}»?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-red-600 hover:bg-red-50 rounded-lg transition
                                    {{ $sub->productos_count > 0 ? 'opacity-40 cursor-not-allowed' : '' }}"
                                    {{ $sub->productos_count > 0 ? 'disabled title=No se puede eliminar, tiene productos asignados' : '' }}>
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400">
                        <p class="text-3xl mb-2"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg></p>
                        <p class="font-medium">No hay subcategorías registradas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- ================================================================ --}}
    {{-- TAB: ALMACENES --}}
    {{-- ================================================================ --}}
    @if($activeTab === 'almacenes')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Formulario de nuevo almacén --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-base font-bold text-gray-800 mb-4"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1v1H9V7zm5 0h1v1h-1V7zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1z"/></svg> Nuevo Almacén</h3>
            <form action="{{ route('setup.almacenes.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre del Almacén <span class="text-red-500">*</span></label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}"
                        placeholder="Ej: Cámara Fría, Almacén Seco..."
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm" required>
                    @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Ubicación / Dirección</label>
                    <textarea name="direccion" rows="2" placeholder="Ej: Área trasera, planta baja..."
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">{{ old('direccion') }}</textarea>
                </div>
                <button type="submit" class="w-full py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold rounded-lg transition shadow-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Agregar Almacén
                </button>
            </form>
        </div>

        {{-- Lista de almacenes --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-800">Almacenes Registrados</h3>
                <span class="text-xs text-gray-500">{{ $almacenes->count() }} en total</span>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($almacenes as $alm)
                    <div class="flex items-center justify-between p-4 hover:bg-slate-50/60 transition group">
                        <div>
                            <div class="font-semibold text-gray-800">{{ $alm->nombre }}</div>
                            @if($alm->direccion)
                                <div class="text-xs text-gray-400 mt-0.5"><svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>{{ $alm->direccion }}</div>
                            @endif
                        </div>
                        <div class="flex items-center gap-2 transition">
                            <button onclick='openEditAlmacen(@json($alm))'
                                class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar
                            </button>
                            <form action="{{ route('setup.almacenes.destroy', $alm->id_almacen) }}" method="POST"
                                onsubmit="return confirm('¿Eliminar el almacén «{{ $alm->nombre }}»?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-red-600 hover:bg-red-50 rounded-lg transition">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400">
                        <p class="text-3xl mb-2"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1v1H9V7zm5 0h1v1h-1V7zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1zm-5 4h1v1H9v-1zm5 0h1v1h-1v-1z"/></svg></p>
                        <p class="font-medium">No hay almacenes registrados.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- ================================================================ --}}
    {{-- TAB: UNIDADES DE MEDIDA --}}
    {{-- ================================================================ --}}
    @if($activeTab === 'unidades')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Formulario de nueva unidad --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-base font-bold text-gray-800 mb-4"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg> Nueva Unidad de Medida</h3>
            <form action="{{ route('setup.unidades.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre de la Unidad <span class="text-red-500">*</span></label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}"
                        placeholder="Ej: Cajas, Barriles, Onzas..."
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm" required>
                    @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold rounded-lg transition shadow-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Agregar Unidad
                </button>
            </form>
        </div>

        {{-- Lista de unidades --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-800">Unidades Disponibles</h3>
                <span class="text-xs text-gray-500">{{ $unidades->count() }} en total</span>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($unidades as $u)
                    <div class="flex items-center justify-between p-4 hover:bg-slate-50/60 transition group">
                        <div class="font-semibold text-gray-800">{{ $u->nombre }}</div>
                        <div class="flex items-center gap-2">
                            <button onclick='openEditUnidad(@json($u))'
                                class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar
                            </button>
                            <form action="{{ route('setup.unidades.destroy', $u->id_unidad) }}" method="POST"
                                onsubmit="return confirm('¿Eliminar la unidad de medida «{{ $u->nombre }}»?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-red-600 hover:bg-red-50 rounded-lg transition">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400">
                        <p class="text-3xl mb-2"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg></p>
                        <p class="font-medium">No hay unidades registradas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif


    @if($activeTab === 'tipospres')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-base font-bold text-gray-800 mb-4"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"/></svg> Nuevo Tipo de Presentación</h3>
            <form action="{{ route('setup.tipospres.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre <span class="text-red-500">*</span></label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}"
                        placeholder="Ej: Económico, Cuarto, Entero..."
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm" required>
                    @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">
                         Presas que consume <span class="text-red-500">*</span>
                    </label>
                    <input type="number" name="presas_por_unidad" value="{{ old('presas_por_unidad', 0) }}"
                        min="0" max="99" placeholder="0 = no aplica (bebidas, extras)"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm" required>
                    <p class="text-xs text-gray-400 mt-1">0 = no aplica &nbsp;|&nbsp; 1 = Económico &nbsp;|&nbsp; 2 = Cuarto &nbsp;|&nbsp; 8 = Entero</p>
                    @error('presas_por_unidad') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Limitar a Categoría (Opcional)</label>
                    <select name="id_categoria" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                        <option value="">-- Disponible en todas --</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->idcategoria }}">{{ $cat->descripcion }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold rounded-lg transition shadow-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Agregar Tipo
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-800">Tipos de Presentación Disponibles</h3>
                <span class="text-xs text-gray-500">{{ $tiposPres->count() }} en total</span>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($tiposPres as $t)
                    <div class="flex items-center justify-between p-4 hover:bg-slate-50/60 transition group">
                        <div>
                            <span class="font-semibold text-gray-800">{{ $t->nombre }}</span>
                            @if($t->presas_por_unidad > 0)
                                <span class="ml-2 inline-flex items-center gap-1 text-xs font-bold bg-orange-100 text-orange-700 px-2 py-0.5 rounded-full">
                                     {{ $t->presas_por_unidad }} {{ $t->presas_por_unidad == 1 ? 'presa' : 'presas' }}
                                </span>
                            @else
                                <span class="ml-2 inline-flex items-center gap-1 text-xs font-semibold bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">
                                    No aplica presas
                                </span>
                            @endif
                            @if($t->categoria)
                                <span class="ml-2 inline-flex items-center gap-1 text-[10px] font-semibold bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">
                                    {{ $t->categoria->descripcion }}
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick='openEditTipoPres(@json($t))'
                                class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar
                            </button>
                            <form action="{{ route('setup.tipospres.destroy', $t->id_tipo) }}" method="POST"
                                onsubmit="return confirm('¿Eliminar el tipo de presentación «{{ $t->nombre }}»?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-red-600 hover:bg-red-50 rounded-lg transition">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400">
                        <p class="text-3xl mb-2"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"/></svg></p>
                        <p class="font-medium">No hay tipos registrados.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- ================================================================ --}}
    {{-- TAB: ÁREAS DE COCINA --}}
    {{-- ================================================================ --}}
    @if($activeTab === 'areascoc')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 h-fit">
            <h3 class="text-base font-bold text-gray-800 mb-4"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z"/></svg> Nueva Área de Cocina</h3>
            <form action="{{ route('setup.areascoc.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre del Área <span class="text-red-500">*</span></label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}"
                        placeholder="Ej: Parrilla, Wok, Postres..."
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm" required>
                    @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold rounded-lg transition shadow-sm">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>Agregar Área
                </button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-5 border-b bg-gray-50/50 flex items-center justify-between">
                <h3 class="text-base font-bold text-gray-800">Áreas de Cocina Registradas</h3>
                <span class="text-xs text-gray-500">{{ $areasCocina->count() }} en total</span>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($areasCocina as $area)
                    <div class="flex items-center justify-between p-4 hover:bg-slate-50/60 transition group">
                        <div class="font-semibold text-gray-800">{{ $area->nombre }}</div>
                        <div class="flex items-center gap-2">
                            <button onclick='openEditAreaCocina(@json($area))'
                                class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar
                            </button>
                            <form action="{{ route('setup.areascoc.destroy', $area->id_area) }}" method="POST"
                                onsubmit="return confirm('¿Eliminar el área «{{ $area->nombre }}»?')">
                                @csrf @method('DELETE')
                                <button class="px-3 py-1.5 text-xs font-semibold bg-white border border-gray-200 text-red-600 hover:bg-red-50 rounded-lg transition">
                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-400">
                        <p class="text-3xl mb-2"><svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z"/></svg></p>
                        <p class="font-medium">No hay áreas de cocina registradas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
    @endif

    {{-- ================================================================ --}}
    {{-- MODAL: EDITAR CATEGORÍA --}}
    {{-- ================================================================ --}}
    <div id="modal-edit-cat" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b">
                <h2 class="text-base font-bold text-gray-800"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar Categoría</h2>
                <button onclick="closeModal('modal-edit-cat')" class="text-gray-400 hover:text-gray-600 text-2xl font-light">×</button>
            </div>
            <form id="form-edit-cat" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre de la Categoría</label>
                    <input type="text" id="edit-cat-nombre" name="descripcion" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                </div>
                <div class="flex gap-3 pt-1">
                    <button type="button" onclick="closeModal('modal-edit-cat')"
                        class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition text-sm">Cancelar</button>
                    <button type="submit"
                        class="flex-1 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-sm"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MODAL: EDITAR SUBCATEGORÍA --}}
    {{-- ================================================================ --}}
    <div id="modal-edit-subcat" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b">
                <h2 class="text-base font-bold text-gray-800"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar Subcategoría</h2>
                <button onclick="closeModal('modal-edit-subcat')" class="text-gray-400 hover:text-gray-600 text-2xl font-light">×</button>
            </div>
            <form id="form-edit-subcat" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre de la Subcategoría</label>
                    <input type="text" id="edit-subcat-nombre" name="nombre" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Categoría Padre</label>
                    <select id="edit-subcat-categoria" name="idcategoria" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm" required>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->idcategoria }}">{{ $cat->descripcion }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3 pt-1">
                    <button type="button" onclick="closeModal('modal-edit-subcat')"
                        class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition text-sm">Cancelar</button>
                    <button type="submit"
                        class="flex-1 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-sm"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MODAL: EDITAR ALMACÉN --}}
    {{-- ================================================================ --}}
    <div id="modal-edit-alm" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b">
                <h2 class="text-base font-bold text-gray-800"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar Almacén</h2>
                <button onclick="closeModal('modal-edit-alm')" class="text-gray-400 hover:text-gray-600 text-2xl font-light">×</button>
            </div>
            <form id="form-edit-alm" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre del Almacén</label>
                    <input type="text" id="edit-alm-nombre" name="nombre" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Ubicación / Dirección</label>
                    <textarea id="edit-alm-dir" name="direccion" rows="2"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm"></textarea>
                </div>
                <div class="flex gap-3 pt-1">
                    <button type="button" onclick="closeModal('modal-edit-alm')"
                        class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition text-sm">Cancelar</button>
                    <button type="submit"
                        class="flex-1 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-sm"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MODAL: EDITAR UNIDAD --}}
    {{-- ================================================================ --}}
    <div id="modal-edit-uni" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b">
                <h2 class="text-base font-bold text-gray-800"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar Unidad</h2>
                <button onclick="closeModal('modal-edit-uni')" class="text-gray-400 hover:text-gray-600 text-2xl font-light">×</button>
            </div>
            <form id="form-edit-uni" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre de la Unidad</label>
                    <input type="text" id="edit-uni-nombre" name="nombre" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                </div>
                <div class="flex gap-3 pt-1">
                    <button type="button" onclick="closeModal('modal-edit-uni')"
                        class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition text-sm">Cancelar</button>
                    <button type="submit"
                        class="flex-1 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-sm"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MODAL: EDITAR TIPO PRESENTACIÓN --}}
    {{-- ================================================================ --}}
    <div id="modal-edit-tipopres" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b">
                <h2 class="text-base font-bold text-gray-800"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar Tipo Presentación</h2>
                <button onclick="closeModal('modal-edit-tipopres')" class="text-gray-400 hover:text-gray-600 text-2xl font-light">×</button>
            </div>
            <form id="form-edit-tipopres" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre</label>
                    <input type="text" id="edit-tipopres-nombre" name="nombre" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">🍗 Presas que consume</label>
                    <input type="number" id="edit-tipopres-presas" name="presas_por_unidad"
                        min="0" max="99" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                    <p class="text-xs text-gray-400 mt-1">0 = no aplica &nbsp;|&nbsp; 1 = Económico &nbsp;|&nbsp; 2 = Cuarto &nbsp;|&nbsp; 8 = Entero</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Limitar a Categoría (Opcional)</label>
                    <select id="edit-tipopres-categoria" name="id_categoria" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                        <option value="">-- Disponible en todas --</option>
                        @foreach($categorias as $cat)
                            <option value="{{ $cat->idcategoria }}">{{ $cat->descripcion }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-3 pt-1">
                    <button type="button" onclick="closeModal('modal-edit-tipopres')"
                        class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition text-sm">Cancelar</button>
                    <button type="submit"
                        class="flex-1 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-sm"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- MODAL: EDITAR ÁREA DE COCINA --}}
    {{-- ================================================================ --}}
    <div id="modal-edit-areacoc" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-sm">
            <div class="flex items-center justify-between p-5 border-b">
                <h2 class="text-base font-bold text-gray-800"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>Editar Área de Cocina</h2>
                <button onclick="closeModal('modal-edit-areacoc')" class="text-gray-400 hover:text-gray-600 text-2xl font-light">×</button>
            </div>
            <form id="form-edit-areacoc" method="POST" class="p-5 space-y-4">
                @csrf @method('PUT')
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre del Área</label>
                    <input type="text" id="edit-areacoc-nombre" name="nombre" required
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 text-sm">
                </div>
                <div class="flex gap-3 pt-1">
                    <button type="button" onclick="closeModal('modal-edit-areacoc')"
                        class="flex-1 py-2 bg-gray-100 text-gray-700 rounded-lg font-semibold hover:bg-gray-200 transition text-sm">Cancelar</button>
                    <button type="submit"
                        class="flex-1 py-2 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition text-sm"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/></svg>Actualizar</button>
                </div>
            </form>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- JAVASCRIPT --}}
    {{-- ================================================================ --}}
    <script>
        const BASE = "{{ url('/') }}";

        function openModal(id)  { document.getElementById(id).classList.remove('hidden'); document.body.classList.add('overflow-hidden'); }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); document.body.classList.remove('overflow-hidden'); }

        document.querySelectorAll('[id^="modal-"]').forEach(m => m.addEventListener('click', e => { if(e.target===m) closeModal(m.id); }));

        function openEditCategoria(cat) {
            document.getElementById('edit-cat-nombre').value = cat.descripcion;
            document.getElementById('form-edit-cat').action = `${BASE}/setup/categorias/${cat.idcategoria}`;
            openModal('modal-edit-cat');
        }

        function openEditSubcategoria(sub) {
            document.getElementById('edit-subcat-nombre').value = sub.nombre;
            document.getElementById('edit-subcat-categoria').value = sub.idcategoria;
            document.getElementById('form-edit-subcat').action = `${BASE}/setup/subcategorias/${sub.idsubcategoria}`;
            openModal('modal-edit-subcat');
        }

        function openEditAlmacen(alm) {
            document.getElementById('edit-alm-nombre').value = alm.nombre;
            document.getElementById('edit-alm-dir').value   = alm.direccion || '';
            document.getElementById('form-edit-alm').action = `${BASE}/setup/almacenes/${alm.id_almacen}`;
            openModal('modal-edit-alm');
        }

        function openEditUnidad(uni) {
            document.getElementById('edit-uni-nombre').value = uni.nombre;
            document.getElementById('form-edit-uni').action = `${BASE}/setup/unidades/${uni.id_unidad}`;
            openModal('modal-edit-uni');
        }

        function openEditTipoPres(t) {
            document.getElementById('edit-tipopres-nombre').value  = t.nombre;
            document.getElementById('edit-tipopres-presas').value  = t.presas_por_unidad ?? 0;
            document.getElementById('edit-tipopres-categoria').value = t.id_categoria || "";
            document.getElementById('form-edit-tipopres').action   = `${BASE}/setup/tipospres/${t.id_tipo}`;
            openModal('modal-edit-tipopres');
        }

        function openEditAreaCocina(area) {
            document.getElementById('edit-areacoc-nombre').value = area.nombre;
            document.getElementById('form-edit-areacoc').action = `${BASE}/setup/areascoc/${area.id_area}`;
            openModal('modal-edit-areacoc');
        }
    </script>

</x-app-layout>
