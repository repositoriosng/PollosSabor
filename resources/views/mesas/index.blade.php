<x-app-layout>
    <x-slot name="header">
        {{ __('Gestión de Mesas') }}
    </x-slot>

    @if (session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-lg shadow-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Mesas Registradas</h3>
                <p class="text-sm text-gray-500">Administra las mesas del restaurante.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('mesas.mapa') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                    🗺️ Mapa de Mesas
                </a>
                <a href="{{ route('mesas.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-semibold transition">
                    ➕ Nueva Mesa
                </a>
            </div>
        </div>

        <div class="p-6">
            @if($mesas->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 p-10 text-center text-gray-500">
                    <p class="text-lg font-semibold">No hay mesas registradas.</p>
                    <p class="text-sm mt-2">Crea tu primera mesa para comenzar.</p>
                </div>
            @else
                <div class="overflow-x-auto rounded-xl border border-gray-200">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-100">
                            <tr>
                                <th class="p-4">ID</th>
                                <th class="p-4">Descripción</th>
                                <th class="p-4">Capacidad</th>
                                <th class="p-4">Ubicación</th>
                                <th class="p-4">Estado</th>
                                <th class="p-4">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 bg-white text-sm">
                            @foreach($mesas as $mesa)
                                <tr>
                                    <td class="p-4 font-semibold">{{ $mesa->idmesa }}</td>
                                    <td class="p-4">
                                        <div class="font-semibold text-slate-800">{{ $mesa->descripcion }}</div>
                                    </td>
                                    <td class="p-4">{{ $mesa->capacidad }} personas</td>
                                    <td class="p-4">{{ $mesa->ubicacion }}</td>
                                    <td class="p-4">
                                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                                            @if($mesa->estado_mesa === 'Disponible') bg-green-100 text-green-700
                                            @elseif($mesa->estado_mesa === 'Ocupada') bg-red-100 text-red-700
                                            @elseif($mesa->estado_mesa === 'Reservada') bg-yellow-100 text-yellow-700
                                            @else bg-gray-100 text-gray-700 @endif">
                                            {{ $mesa->estado_mesa }}
                                        </span>
                                    </td>
                                    <td class="p-4">
                                        <div class="flex gap-2">
                                            <a href="{{ route('mesas.edit', $mesa) }}" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Editar</a>
                                            <form action="{{ route('mesas.destroy', $mesa) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar esta mesa?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-semibold">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>