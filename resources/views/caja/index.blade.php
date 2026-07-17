<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Control de Caja y Arqueo') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Mensajes de Éxito o Error -->
            @if (session('success'))
                <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
                    <span class="font-medium">Éxito!</span> {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
                    <span class="font-medium">Error!</span> {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- SECCIÓN: CAJA ACTUAL -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    @if(!$turnoAbierto)
                        <!-- NO HAY CAJA ABIERTA: Mostrar Formulario de Apertura -->
                        <div class="text-center py-8">
                            <div class="mx-auto w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mb-4">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 mb-2">Caja Cerrada</h3>
                            <p class="text-gray-500 mb-6">Para empezar a registrar ventas en el POS, debes aperturar un turno de caja.</p>
                            
                            <form action="{{ route('caja.aperturar') }}" method="POST" class="max-w-sm mx-auto text-left">
                                @csrf
                                <div class="mb-4">
                                    <label class="block mb-2 text-sm font-medium text-gray-900">Monto Base (Sencillo)</label>
                                    <input type="number" step="0.01" name="monto_base" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Ej. 150.00" required>
                                </div>
                                <div class="mb-6">
                                    <label class="block mb-2 text-sm font-medium text-gray-900">Observaciones (Opcional)</label>
                                    <input type="text" name="observaciones" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" placeholder="Ej. Turno mañana">
                                </div>
                                <button type="submit" class="w-full text-white bg-blue-600 hover:bg-blue-700 font-medium rounded-lg text-sm px-5 py-2.5 text-center transition">
                                    Abrir Caja
                                </button>
                            </form>
                        </div>
                    @else
                        <!-- CAJA ABIERTA: Mostrar Dashboard / Arqueo -->
                        <div class="flex flex-col lg:flex-row justify-between items-start gap-8">
                            <div class="w-full lg:w-2/3">
                                <div class="flex justify-between items-center mb-6">
                                    <div>
                                        <h3 class="text-2xl font-bold text-gray-900">Caja Abierta (Turno #{{ $turnoAbierto->idturno }})</h3>
                                        <p class="text-sm text-gray-500">Aperturada el: {{ $turnoAbierto->fecha_apertura->format('d/m/Y H:i A') }}</p>
                                    </div>
                                    <span class="bg-green-100 text-green-800 text-xs font-semibold px-3 py-1 rounded-full border border-green-200">
                                        Estado: Abierto
                                    </span>
                                </div>

                                <!-- Cards de Arqueo -->
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                                        <p class="text-sm text-gray-500 font-medium">Base Inicial</p>
                                        <h4 class="text-xl font-bold text-gray-900 mt-1">Bs {{ number_format($turnoAbierto->monto_base, 2) }}</h4>
                                    </div>
                                    <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                                        <p class="text-sm text-green-600 font-medium">Ventas (Total)</p>
                                        <h4 class="text-xl font-bold text-green-700 mt-1">Bs {{ number_format($ventas, 2) }}</h4>
                                    </div>
                                    <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                        <p class="text-sm text-red-600 font-medium">Egresos (Retiros)</p>
                                        <h4 class="text-xl font-bold text-red-700 mt-1">Bs {{ number_format($egresos, 2) }}</h4>
                                    </div>
                                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 shadow-sm">
                                        <p class="text-sm text-blue-600 font-bold">Total en Gaveta</p>
                                        <h4 class="text-2xl font-black text-blue-700 mt-1">Bs {{ number_format($arqueo, 2) }}</h4>
                                    </div>
                                </div>

                                <!-- Formulario Registro de Egreso Rápido -->
                                <div class="bg-orange-50 border border-orange-200 rounded-lg p-5">
                                    <h4 class="font-bold text-orange-900 mb-3">Registrar Egreso Manual (Retiro de Caja)</h4>
                                    <form action="{{ route('caja.egreso') }}" method="POST" class="flex flex-col sm:flex-row gap-3 items-end">
                                        @csrf
                                        <div class="w-full sm:w-1/4">
                                            <label class="block mb-1 text-xs font-medium text-orange-900">Monto (Bs)</label>
                                            <input type="number" step="0.01" name="monto" class="bg-white border border-orange-300 text-sm rounded-lg focus:ring-orange-500 focus:border-orange-500 block w-full p-2" required>
                                        </div>
                                        <div class="w-full sm:w-2/4">
                                            <label class="block mb-1 text-xs font-medium text-orange-900">Concepto / Motivo</label>
                                            <input type="text" name="concepto" class="bg-white border border-orange-300 text-sm rounded-lg focus:ring-orange-500 focus:border-orange-500 block w-full p-2" placeholder="Ej. Compra de pan" required>
                                        </div>
                                        <div class="w-full sm:w-1/4">
                                            <button type="submit" class="w-full text-white bg-orange-600 hover:bg-orange-700 font-medium rounded-lg text-sm px-4 py-2 transition">
                                                Retirar Dinero
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Formulario de Cierre de Caja -->
                            <div class="w-full lg:w-1/3 bg-gray-50 border border-gray-200 rounded-lg p-6">
                                <h3 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-200 pb-2">Realizar Corte de Caja</h3>
                                
                                <form id="formCerrarCaja" action="{{ route('caja.cerrar') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="monto_cierre_sistema" value="{{ $arqueo }}">
                                    
                                    <div class="mb-4">
                                        <label class="block mb-2 text-sm font-medium text-gray-900">Monto Calculado por Sistema</label>
                                        <input type="text" value="Bs {{ number_format($arqueo, 2) }}" class="bg-gray-200 border border-gray-300 text-gray-600 text-lg font-bold rounded-lg block w-full p-2.5 text-center cursor-not-allowed" disabled>
                                    </div>

                                    <div class="mb-6">
                                        <label class="block mb-2 text-sm font-bold text-blue-800">Monto Físico (Conteo Real en Caja) *</label>
                                        <input type="number" step="0.01" name="monto_cierre_real" class="bg-white border-2 border-blue-300 text-blue-900 text-lg font-bold rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-3 text-center" placeholder="0.00" required>
                                        <p class="text-xs text-gray-500 mt-2">Ingresa el monto exacto de billetes y monedas que hay en la gaveta.</p>
                                    </div>

                                    <button type="button" onclick="document.getElementById('modalCerrarCaja').classList.remove('hidden')" class="w-full text-white bg-red-600 hover:bg-red-700 font-semibold rounded-lg text-sm px-5 py-3 text-center transition flex items-center justify-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8V7a4 4 0 00-8 0v4h8z" />
                                        </svg>
                                        Cerrar Turno de Caja
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- SECCIÓN: HISTORIAL DE CAJAS -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 mb-4">Historial de Turnos Recientes</h3>
                    <div class="relative overflow-x-auto shadow-sm sm:rounded-lg border border-gray-200">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3">Turno</th>
                                    <th scope="col" class="px-6 py-3">Apertura</th>
                                    <th scope="col" class="px-6 py-3">Cierre</th>
                                    <th scope="col" class="px-6 py-3">Cajero</th>
                                    <th scope="col" class="px-6 py-3">Monto Sistema</th>
                                    <th scope="col" class="px-6 py-3">Monto Real</th>
                                    <th scope="col" class="px-6 py-3">Diferencia</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($historialTurnos as $turno)
                                    <tr class="bg-white border-b hover:bg-gray-50">
                                        <td class="px-6 py-4 font-bold text-gray-900">#{{ $turno->idturno }}</td>
                                        <td class="px-6 py-4">{{ $turno->fecha_apertura->format('d/m/y H:i') }}</td>
                                        <td class="px-6 py-4">{{ $turno->fecha_cierre ? $turno->fecha_cierre->format('d/m/y H:i') : '-' }}</td>
                                        <td class="px-6 py-4">{{ $turno->cajero->nombre ?? 'N/A' }}</td>
                                        <td class="px-6 py-4 font-semibold text-gray-700">Bs {{ number_format($turno->monto_cierre_sistema, 2) }}</td>
                                        <td class="px-6 py-4 font-semibold text-gray-900">Bs {{ number_format($turno->monto_cierre_real, 2) }}</td>
                                        <td class="px-6 py-4">
                                            @if($turno->diferencia > 0)
                                                <span class="text-green-600 font-bold">+Bs {{ number_format($turno->diferencia, 2) }}</span>
                                            @elseif($turno->diferencia < 0)
                                                <span class="text-red-600 font-bold">Bs {{ number_format($turno->diferencia, 2) }}</span>
                                            @else
                                                <span class="text-gray-500 font-medium">Exacto</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="px-6 py-4 text-center text-gray-500">No hay turnos registrados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Confirmación de Cierre -->
    <div id="modalCerrarCaja" class="hidden fixed inset-0 z-[100] bg-gray-900/60 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%;">
        <div class="bg-white rounded-xl shadow-2xl max-w-md w-full overflow-hidden transform transition-all">
            <div class="p-6 sm:flex sm:items-start gap-4">
                <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-12 sm:w-12">
                    <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <div class="mt-3 text-center sm:mt-0 sm:text-left">
                    <h3 class="text-xl font-bold text-gray-900 mb-2">Confirmar Cierre de Caja</h3>
                    <p class="text-sm text-gray-600">
                        ¿Estás seguro de cerrar la caja con este monto? Esta acción no se puede deshacer y bloqueará las ventas en el POS hasta que se abra un nuevo turno.
                    </p>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex flex-col-reverse sm:flex-row sm:justify-end gap-3 border-t border-gray-100">
                <button type="button" onclick="document.getElementById('modalCerrarCaja').classList.add('hidden')" class="w-full sm:w-auto px-5 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200 transition-colors">
                    Cancelar
                </button>
                <button type="button" onclick="document.getElementById('formCerrarCaja').submit();" class="w-full sm:w-auto px-5 py-2.5 text-sm font-medium text-white bg-red-600 border border-transparent rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors">
                    Cerrar Caja
                </button>
            </div>
        </div>
    </div>
</x-app-layout>
