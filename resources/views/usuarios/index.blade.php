<x-app-layout>
    <x-slot name="header">
        {{ __('Gestión de Personal') }}
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Empleados Registrados</h3>
                <p class="text-sm text-gray-500">Gestiona el acceso y los perfiles del personal del restaurante.</p>
            </div>
            <a href="{{ route('usuarios.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold rounded-lg transition shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Nuevo Empleado
            </a>
        </div>

        @if (session('success'))
            <div class="mx-6 mt-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded shadow-sm flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mx-6 mt-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
                <p class="font-bold">Error del Sistema:</p>
                <p class="text-sm mt-1">{{ session('error') }}</p>
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 text-slate-500 text-xs uppercase font-bold border-b border-gray-100">
                        <th class="p-4 pl-6">N°</th>
                        <th class="p-4">Nombre Completo</th>
                        <th class="p-4">Email</th>
                        <th class="p-4 text-center">Teléfono</th>
                        <th class="p-4 text-center">Perfil / Rol</th>
                        <th class="p-4 text-center">Estado</th>
                        <th class="p-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50 text-sm">
                    @forelse($usuarios as $user)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="p-4 pl-6 font-semibold text-gray-400">N°{{ $user->id }}</td>
                            <td class="p-4">
                                <div class="font-bold text-gray-800">
                                    {{ $user->persona->nombre ?? explode(' ', $user->name)[0] }}
                                    {{ $user->persona->paterno ?? '' }}
                                    {{ $user->persona->materno ?? '' }}
                                </div>
                                <div class="text-xs text-gray-400">{{ $user->persona->mail ?? $user->email }}</div>
                            </td>
                            <td class="p-4 text-gray-600">{{ $user->email }}</td>
                            <td class="p-4 text-center text-gray-500">{{ $user->persona->telefono ?? '—' }}</td>
                            <td class="p-4 text-center">
                                @if($user->rol === 'Admin')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-purple-100 text-purple-700 border border-purple-200">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                                        Admin
                                    </span>
                                @elseif($user->perfil)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700 border border-blue-200">
                                        {{ $user->perfil->nombre }}
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-500 border border-gray-200">
                                        Sin Perfil
                                    </span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                @if($user->estado)
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">● Activo</span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">● Inactivo</span>
                                @endif
                            </td>
                            <td class="p-4 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('usuarios.edit', $user->id) }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-blue-50 hover:border-blue-300 hover:text-blue-700 text-xs font-semibold transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Editar
                                    </a>

                                    @if($user->id !== auth()->id())
                                        <button type="button"
                                                onclick="confirmarEliminar({{ $user->id }}, '{{ addslashes($user->persona->nombre ?? $user->name) }} {{ addslashes($user->persona->paterno ?? '') }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white border border-gray-200 text-gray-600 rounded-lg hover:bg-red-50 hover:border-red-300 hover:text-red-700 text-xs font-semibold transition">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Eliminar
                                        </button>
                                    @else
                                        <span class="px-3 py-1.5 text-xs text-gray-300 italic">Tú</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center text-gray-400">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mx-auto mb-3 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="font-medium">No hay empleados registrados aún.</p>
                                <p class="text-xs mt-1">Haz clic en "Nuevo Empleado" para agregar al personal.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de Confirmación -->
    <div id="modal-eliminar" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6 transform transition-all">
            <div class="flex items-center gap-4 mb-4">
                <div class="flex-shrink-0 w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Eliminar Usuario</h3>
                    <p class="text-sm text-gray-500">Esta acción no se puede deshacer.</p>
                </div>
            </div>
            <p class="text-sm text-gray-700 bg-gray-50 rounded-lg p-3 mb-6">
                ¿Estás seguro que deseas eliminar a <strong id="nombre-usuario" class="text-gray-900"></strong>? Se eliminarán todos sus datos del sistema.
            </p>
            <div class="flex gap-3 justify-end">
                <button type="button" onclick="cerrarModal()"
                        class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-semibold text-sm transition">
                    Cancelar
                </button>
                <form id="form-eliminar" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold text-sm transition shadow-sm">
                        Sí, eliminar
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function confirmarEliminar(id, nombre) {
            document.getElementById('nombre-usuario').textContent = nombre;
            document.getElementById('form-eliminar').action = '/usuarios/' + id;
            document.getElementById('modal-eliminar').classList.remove('hidden');
        }
        function cerrarModal() {
            document.getElementById('modal-eliminar').classList.add('hidden');
        }
        // Cerrar al hacer click fuera del modal
        document.getElementById('modal-eliminar').addEventListener('click', function(e) {
            if (e.target === this) cerrarModal();
        });
    </script>
</x-app-layout>