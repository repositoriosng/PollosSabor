<x-app-layout>
    <x-slot name="header">
        {{ __('Mapa de Mesas') }}
    </x-slot>

    @if (session('success'))
        <div class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-lg shadow-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gray-50/50">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Selecciona una Mesa</h3>
                <p class="text-sm text-gray-500">Haz clic en una mesa disponible para seleccionarla.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('mesas.index') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-lg font-semibold transition">
                    📋 Gestionar Mesas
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
                    <p class="text-sm mt-2">Crea mesas primero para poder seleccionarlas.</p>
                    <a href="{{ route('mesas.create') }}" class="mt-4 inline-block px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-semibold transition">
                        Crear Primera Mesa
                    </a>
                </div>
            @else
                <!-- Leyenda de estados -->
                <div class="mb-6 flex flex-wrap gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-green-500 rounded"></div>
                        <span>Disponible</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-red-500 rounded"></div>
                        <span>Ocupada</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-yellow-500 rounded"></div>
                        <span>Reservada</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-gray-500 rounded"></div>
                        <span>Mantenimiento</span>
                    </div>
                </div>

                <!-- Mapa de mesas agrupadas por ubicación -->
                @php
                    $ubicaciones = $mesas->groupBy('ubicacion');
                @endphp

                @foreach($ubicaciones as $ubicacion => $mesasUbicacion)
                    <div class="mb-8">
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">{{ $ubicacion }}</h4>
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-4">
                            @foreach($mesasUbicacion as $mesa)
                                <button type="button"
                                        onclick="seleccionarMesa({{ $mesa->idmesa }}, '{{ $mesa->descripcion }}', {{ $mesa->capacidad }})"
                                        class="mesa-btn p-4 rounded-lg border-2 transition-all duration-200 text-center
                                               @if($mesa->estado_mesa === 'Disponible') border-green-500 bg-green-50 hover:bg-green-100
                                               @elseif($mesa->estado_mesa === 'Ocupada') border-red-500 bg-red-50 cursor-not-allowed opacity-60
                                               @elseif($mesa->estado_mesa === 'Reservada') border-yellow-500 bg-yellow-50 cursor-not-allowed opacity-60
                                               @else border-gray-500 bg-gray-50 cursor-not-allowed opacity-60 @endif"
                                        @if($mesa->estado_mesa !== 'Disponible') disabled @endif>
                                    <div class="text-lg font-bold">{{ $mesa->idmesa }}</div>
                                    <div class="text-sm font-semibold">{{ $mesa->descripcion }}</div>
                                    <div class="text-xs text-gray-600">{{ $mesa->capacidad }} personas</div>
                                    <div class="text-xs mt-1 px-2 py-1 rounded-full
                                        @if($mesa->estado_mesa === 'Disponible') bg-green-200 text-green-800
                                        @elseif($mesa->estado_mesa === 'Ocupada') bg-red-200 text-red-800
                                        @elseif($mesa->estado_mesa === 'Reservada') bg-yellow-200 text-yellow-800
                                        @else bg-gray-200 text-gray-800 @endif">
                                        {{ $mesa->estado_mesa }}
                                    </div>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- Modal de confirmación de selección -->
    <div id="mesa-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-50">
        <div class="flex items-center justify-center min-h-screen p-4">
            <div class="bg-white rounded-lg max-w-md w-full p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-4">Confirmar Selección de Mesa</h3>
                <div id="mesa-info" class="mb-6">
                    <!-- Info de la mesa se insertará aquí -->
                </div>
                <div class="flex justify-end gap-4">
                    <button type="button" onclick="cerrarModal()" class="px-4 py-2 text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg font-semibold transition">
                        Cancelar
                    </button>
                    <button type="button" onclick="confirmarSeleccion()" class="px-4 py-2 bg-orange-600 hover:bg-orange-700 text-white rounded-lg font-semibold transition">
                        Confirmar
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let mesaSeleccionada = null;

        function seleccionarMesa(idmesa, descripcion, capacidad) {
            mesaSeleccionada = { idmesa, descripcion, capacidad };
            document.getElementById('mesa-info').innerHTML = `
                <div class="bg-gray-50 p-4 rounded-lg">
                    <p class="font-semibold">Mesa #${idmesa}</p>
                    <p class="text-sm text-gray-600">${descripcion}</p>
                    <p class="text-sm text-gray-600">Capacidad: ${capacidad} personas</p>
                </div>
            `;
            document.getElementById('mesa-modal').classList.remove('hidden');
        }

        function cerrarModal() {
            document.getElementById('mesa-modal').classList.add('hidden');
            mesaSeleccionada = null;
        }

        function confirmarSeleccion() {
            if (mesaSeleccionada) {
                // Aquí puedes enviar la selección a donde necesites
                // Por ejemplo, redirigir al POS con la mesa seleccionada
                window.location.href = `/pos?mesa=${mesaSeleccionada.idmesa}`;
            }
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('mesa-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                cerrarModal();
            }
        });
    </script>
</x-app-layout>