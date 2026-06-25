<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Perfil') }}: {{ $perfil->nombre }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('perfiles.update', $perfil->idperfil) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Nombre del Perfil -->
                        <div class="mb-6">
                            <label for="nombre" class="block mb-2 text-sm font-medium text-gray-900">Nombre del Perfil <span class="text-red-500">*</span></label>
                            <input type="text" name="nombre" id="nombre" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" value="{{ old('nombre', $perfil->nombre) }}" required>
                        </div>

                        <!-- Permisos -->
                        <div class="mb-6">
                            <label class="block mb-2 text-sm font-medium text-gray-900">Asignar Permisos a Módulos</label>
                            <p class="text-sm text-gray-500 mb-4">Selecciona las áreas del sistema a las que este perfil tendrá acceso.</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 bg-gray-50 p-4 rounded-lg border border-gray-200">
                                @php
                                    $modulos = [
                                        'dashboard' => 'Dashboard Principal',
                                        'pos' => 'POS (Punto de Venta)',
                                        'cocina' => 'Comandas en Cocina',
                                        'menu' => 'Menú del Día',
                                        'mesas' => 'Gestión de Mesas',
                                        'inventario' => 'Inventario (Productos/Insumos)',
                                        'almacen' => 'Almacén y Stock',
                                        'setup' => 'Configuración (Setup)',
                                        'usuarios' => 'Gestión de Usuarios / Personal',
                                        'reportes' => 'Reportes y Estadísticas',
                                        'caja' => 'Control de Caja'
                                    ];
                                    
                                    $permisosActuales = is_array(old('permisos')) ? old('permisos') : ($perfil->permisos ?? []);
                                @endphp

                                @foreach($modulos as $key => $label)
                                    <label class="flex items-center space-x-3 cursor-pointer">
                                        <input type="checkbox" name="permisos[]" value="{{ $key }}" class="w-5 h-5 text-blue-600 bg-white border-gray-300 rounded focus:ring-blue-500 focus:ring-2" {{ in_array($key, $permisosActuales) ? 'checked' : '' }}>
                                        <span class="text-sm font-medium text-gray-700">{{ $label }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Usuarios Asignados -->
                        <div class="mb-6">
                            <label class="block mb-2 text-sm font-medium text-gray-900">Usuarios Asignados a este Perfil</label>
                            <p class="text-sm text-gray-500 mb-4">Selecciona los empleados que obtendrán este perfil. Al desmarcar a un usuario, dejará de tener este perfil.</p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 bg-white p-4 rounded-lg border border-gray-200 max-h-48 overflow-y-auto">
                                @php
                                    // Usuarios actualmente asignados si falla la validación, si no, los de la BD
                                    $usuariosAsignados = old('usuarios_ids', $perfil->users->pluck('id')->toArray());
                                @endphp
                                @forelse($usuarios as $user)
                                    <label class="flex items-center space-x-3 cursor-pointer">
                                        <input type="checkbox" name="usuarios_ids[]" value="{{ $user->id }}" class="w-4 h-4 text-orange-600 bg-gray-100 border-gray-300 rounded focus:ring-orange-500" {{ in_array($user->id, $usuariosAsignados) ? 'checked' : '' }}>
                                        <div class="flex flex-col">
                                            <span class="text-sm font-medium text-gray-900">{{ $user->persona->nombre ?? explode(' ', $user->name)[0] }} {{ $user->persona->paterno ?? '' }}</span>
                                            <span class="text-xs text-gray-500">{{ $user->email }}</span>
                                        </div>
                                    </label>
                                @empty
                                    <p class="text-sm text-gray-500 col-span-full">No hay usuarios disponibles para asignar (excepto Admin).</p>
                                @endforelse
                            </div>
                        </div>

                       {{-- Estado --}}
                        <div class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center gap-3">
                            {{-- Aislamos el peer en su propio div para que no afecte siblings --}}
                            <div class="relative inline-flex items-center">
                            <input 
                                type="checkbox" 
                                name="estado" 
                                id="estado_toggle"
                                value="1" 
                                class="sr-only peer" 
                                {{ old('estado', $perfil->estado) ? 'checked' : '' }}
                            >
                                <label 
                                    for="estado_toggle"
                                    class="w-11 h-6 bg-gray-300 rounded-full cursor-pointer
                                    peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-300
                                    peer-checked:bg-blue-600
                                    after:content-[''] after:absolute after:top-[2px] after:left-[2px]
                                    after:bg-white after:border-gray-300 after:border after:rounded-full
                                    after:h-5 after:w-5 after:transition-all
                                    peer-checked:after:translate-x-full peer-checked:after:border-white"
                                ></label>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Perfil Activo</p>
                                <p class="text-xs text-gray-500">Los usuarios con este perfil podrán acceder al sistema.</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Botones -->
                        <div class="flex items-center gap-3 pt-4 border-t border-gray-100">
                            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 bg-blue-700 hover:bg-blue-800 text-white font-semibold rounded-lg text-sm shadow-sm transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Actualizar Perfil
                            </button>
                            <a href="{{ route('perfiles.index') }}" class="inline-flex items-center gap-2 px-6 py-2.5 bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 font-semibold rounded-lg text-sm transition">
                                Cancelar
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
