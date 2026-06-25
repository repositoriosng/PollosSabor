<x-app-layout>
    <x-slot name="header">
        {{ __('Editar Mesa') }}
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gray-50/50">
                <h3 class="text-lg font-bold text-gray-800">Editar Mesa #{{ $mesa->idmesa }}</h3>
                <p class="text-sm text-gray-500">Modifica los detalles de la mesa.</p>
            </div>

            <form action="{{ route('mesas.update', $mesa) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid gap-6 md:grid-cols-2">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Descripción</label>
                        <input type="text" name="descripcion" value="{{ old('descripcion', $mesa->descripcion) }}" required
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 py-2 px-3"
                               placeholder="Ej: Mesa 01, Barra Principal, etc.">
                        @error('descripcion')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Capacidad</label>
                        <input type="number" name="capacidad" value="{{ old('capacidad', $mesa->capacidad) }}" required min="1" max="20"
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 py-2 px-3"
                               placeholder="Número de personas">
                        @error('capacidad')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Ubicación</label>
                        <input type="text" name="ubicacion" value="{{ old('ubicacion', $mesa->ubicacion) }}" required
                               class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 py-2 px-3"
                               placeholder="Ej: Terraza, Interior, Barra, etc.">
                        @error('ubicacion')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Estado</label>
                        <select name="estado_mesa" required class="w-full border-gray-300 rounded-lg shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200 py-2 px-3">
                            <option value="Disponible" {{ old('estado_mesa', $mesa->estado_mesa) === 'Disponible' ? 'selected' : '' }}>Disponible</option>
                            <option value="Ocupada" {{ old('estado_mesa', $mesa->estado_mesa) === 'Ocupada' ? 'selected' : '' }}>Ocupada</option>
                            <option value="Reservada" {{ old('estado_mesa', $mesa->estado_mesa) === 'Reservada' ? 'selected' : '' }}>Reservada</option>
                            <option value="Mantenimiento" {{ old('estado_mesa', $mesa->estado_mesa) === 'Mantenimiento' ? 'selected' : '' }}>Mantenimiento</option>
                        </select>
                        @error('estado_mesa')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-4 pt-6 border-t border-gray-100">
                    <a href="{{ route('mesas.index') }}" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-semibold transition">
                        Cancelar
                    </a>
                    <button type="submit" class="px-6 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-semibold transition">
                        Actualizar Mesa
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>