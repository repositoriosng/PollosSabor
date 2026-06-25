<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Gestión de Perfiles y Permisos') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Mensajes de éxito o error -->
            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif

            <div class="mb-4 flex justify-end">
                <a href="{{ route('perfiles.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded shadow">
                    + Nuevo Perfil
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 overflow-x-auto">
                    <table class="w-full text-sm text-left text-gray-500">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                            <tr>
                                <th scope="col" class="px-6 py-3 rounded-tl-lg">Nombre del Perfil</th>
                                <th scope="col" class="px-6 py-3">Permisos</th>
                                <th scope="col" class="px-6 py-3 text-center">Usuarios Asignados</th>
                                <th scope="col" class="px-6 py-3 text-center">Estado</th>
                                <th scope="col" class="px-6 py-3 rounded-tr-lg text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($perfiles as $perfil)
                                <tr class="bg-white border-b hover:bg-gray-50">
                                    <td class="px-6 py-4 font-medium text-gray-900">
                                        {{ $perfil->nombre }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($perfil->permisos && count($perfil->permisos) > 0)
                                            <div class="flex flex-wrap gap-1">
                                                @foreach($perfil->permisos as $permiso)
                                                    <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2 py-0.5 rounded border border-blue-400">
                                                        {{ ucfirst($permiso) }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-gray-400 italic">Sin permisos</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($perfil->users && $perfil->users->count() > 0)
                                            <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2 py-0.5 rounded-full border border-gray-300">
                                                {{ $perfil->users->count() }} usuario(s)
                                            </span>
                                            <div class="text-[10px] text-gray-400 mt-1">
                                                @foreach($perfil->users->take(3) as $u)
                                                    {{ $u->persona->nombre ?? explode(' ', $u->name)[0] }}@if(!$loop->last), @endif
                                                @endforeach
                                                @if($perfil->users->count() > 3)...@endif
                                            </div>
                                        @else
                                            <span class="text-gray-400 text-xs italic">Ninguno</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        @if($perfil->estado)
                                            <span class="bg-green-100 text-green-800 text-xs font-semibold px-2 py-0.5 rounded">Activo</span>
                                        @else
                                            <span class="bg-red-100 text-red-800 text-xs font-semibold px-2 py-0.5 rounded">Inactivo</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-center">
                                        <div class="flex justify-center space-x-2">
                                            <a href="{{ route('perfiles.edit', $perfil->idperfil) }}" class="text-blue-600 hover:text-blue-900 font-medium">
                                                Editar
                                            </a>
                                            <form action="{{ route('perfiles.destroy', $perfil->idperfil) }}" method="POST" onsubmit="return confirm('¿Estás seguro de eliminar este perfil?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-medium">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                                        No hay perfiles registrados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
