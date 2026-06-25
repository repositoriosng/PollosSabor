<x-app-layout>
    <x-slot name="header">
        {{ __('Punto de Venta') }}
    </x-slot>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/pos.css') }}">
    @endpush

    {{-- ── Alertas de sesión ── --}}
    @if(session('success'))
        <div class="pos-alert pos-alert-success">
            <span>✓ {{ session('success') }}</span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    @endif
    @if(session('error'))
        <div class="pos-alert pos-alert-error">
            <span>✕ {{ session('error') }}</span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    @endif
    @if($errors->any())
        <div class="pos-alert pos-alert-error">
            <span>✕ {{ $errors->first() }}</span>
            <button onclick="this.parentElement.remove()">×</button>
        </div>
    @endif

    <div id="pos-root">

        {{-- ── Top bar ── --}}
        <div id="pos-topbar">
            <div class="tb-left">
                <span class="tb-badge">POS</span>
                @if($menu)
                    <span class="tb-menu-name">
                        {{ $menu->nombre_menu }} &mdash; {{ date('d/m/Y', strtotime($menu->fecha)) }}
                    </span>
                @endif
            </div>
            <div class="tb-right">
                <div class="tb-dot"></div>
                <span class="tb-user">{{ auth()->user()->name ?? 'Usuario' }}</span>
            </div>
        </div>

        {{-- ── Sin menú activo ── --}}
        @if(!$menu || $menu->items->isEmpty())
            <div class="pos-empty-state">
                <div class="big-icon">🍽️</div>
                <h3>Sin menú activo</h3>
                <p>El administrador debe activar un menú del día<br>para comenzar a tomar pedidos.</p>
            </div>

        @else
            <div id="pos-body">

                {{-- ── Catálogo ── --}}
                <div id="pos-catalog">

                    <div class="cat-header">
                        <span class="cat-title">Productos</span>
                        <span class="cat-count">{{ count($menu->items) }} disponibles</span>
                    </div>

                    <div class="cat-search-wrap">
                        <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                        <input type="text" id="cat-search" placeholder="Buscar producto…" oninput="filterProducts(this.value)">
                    </div>

                    <div id="catalog-grid">
                        @foreach($menu->items as $item)
                            @php
                                $pres     = $item->presentacion;
                                $producto = $pres->producto;
                                $precio   = $item->precio_oferta ?: $pres->precio_venta;
                            @endphp

                            <div class="prod-card"
                                 data-name="{{ strtolower($producto->nombre) }}"
                                 data-pres-id="{{ $pres->id_presentacion }}"
                                 onclick="addToCart(
                                     {{ $pres->id_presentacion }},
                                     '{{ addslashes($producto->nombre) }}',
                                     '{{ addslashes($pres->tipoPresentacion->nombre ?? 'Normal') }}',
                                     {{ $precio }},
                                     {{ $menu->idmenu }}
                                 )">

                                @if($pres->imagen)
                                    <img src="{{ asset('storage/' . $pres->imagen) }}"
                                         alt="{{ $producto->nombre }}"
                                         loading="lazy">
                                @else
                                    <div class="no-img">
                                        <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                @endif

                                <div class="prod-overlay">
                                    @if($item->precio_oferta)
                                        <span class="prod-badge">Oferta</span>
                                    @endif
                                    <div class="prod-add-btn">+</div>
                                    <div class="prod-name">{{ $producto->nombre }}</div>
                                    <div class="prod-tipo">{{ $pres->tipoPresentacion->nombre ?? 'Normal' }}</div>
                                    <div class="prod-price">Bs. {{ number_format($precio, 2) }}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>{{-- /pos-catalog --}}

                {{-- ── Panel de orden ── --}}
                <div id="pos-order">

                    <div class="order-header">
                        <div class="order-header-top">
                            <span class="order-title">Orden</span>
                            <span class="order-count-badge" id="cart-count">0</span>
                        </div>
                        <div class="order-meta">
                            <div>
                                <div class="meta-label">Tipo</div>
                                <select id="meta-tipo" class="meta-input meta-select">
                                    <option value="DineIn">Local</option>
                                    <option value="Llevar">Para Llevar</option>
                                    <option value="Delivery">Delivery</option>
                                </select>
                            </div>
                            <div>
                                <div class="meta-label">Mesa</div>
                                <input type="number" id="meta-mesa" min="1" placeholder="—" class="meta-input">
                            </div>
                            <div class="order-meta-full">
                                <div class="meta-label">Comensales</div>
                                <input type="number" id="meta-comensales" min="1" placeholder="—" class="meta-input">
                            </div>
                        </div>
                    </div>

                    {{-- Lista de ítems --}}
                    <div id="cart-items-list">
                        <div class="cart-empty" id="cart-empty-msg">
                            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-1.5 2.052-3.286 2.652-5.165m0 0A48.108 48.108 0 007.5 6.75"/>
                            </svg>
                            <p>Toca un producto<br>para agregar a la orden</p>
                        </div>
                    </div>

                    <div class="order-sep"></div>

                    {{-- Footer con total y botón --}}
                    <div class="order-footer">
                        <div class="total-row">
                            <span class="total-label">Total</span>
                            <span id="cart-total">Bs. 0.00</span>
                        </div>

                        <form id="pos-form" action="{{ route('menu.order.store') }}" method="POST">
                            @csrf
                            {{-- Campos sincronizados por JS al submit --}}
                            <input type="hidden" name="tipo_orden"     id="hidden-tipo">
                            <input type="hidden" name="idmesa"         id="hidden-mesa">
                            <input type="hidden" name="nro_comensales" id="hidden-comensales">
                            <div id="hidden-inputs-container"></div>
                            
                            {{-- Campos del Checkout Modal --}}
                            <input type="hidden" name="ci_nit" id="hidden-ci_nit">
                            <input type="hidden" name="razon_social" id="hidden-razon_social">
                            <input type="hidden" name="metodo_pago" id="hidden-metodo_pago">
                            <input type="hidden" name="monto_recibido" id="hidden-monto_recibido">
                            <input type="hidden" name="nro_transaccion" id="hidden-nro_transaccion">

                            <button type="button" id="btn-submit-order" onclick="openCheckoutModal()" disabled>
                                Cobrar y Enviar Orden
                            </button>
                        </form>
                    </div>

                </div>{{-- /pos-order --}}

            </div>{{-- /pos-body --}}
        @endif

    </div>{{-- /pos-root --}}

    {{-- ── Checkout Modal ── --}}
    <div id="checkout-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-lg overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50">
                <h3 class="text-xl font-bold text-gray-800">Completar Cobro</h3>
                <button onclick="closeCheckoutModal()" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-6 space-y-6">
                <!-- Total a Pagar -->
                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 text-center">
                    <span class="text-orange-600 text-sm font-bold uppercase tracking-wide">Total a Cobrar</span>
                    <div class="text-4xl font-black text-orange-600 mt-1" id="checkout-total-display">Bs. 0.00</div>
                </div>

                <!-- Cliente -->
                <div>
                    <h4 class="text-sm font-bold text-gray-700 mb-3 border-b pb-1">Datos del Cliente (Factura)</h4>
                    <div class="flex gap-3 mb-3">
                        <div class="flex-1">
                            <label class="block text-xs text-gray-500 mb-1">CI / NIT</label>
                            <div class="flex gap-2">
                                <input type="text" id="chk-ci" class="w-full rounded border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500" placeholder="Ej. 1234567">
                                <button type="button" onclick="buscarCliente()" class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 rounded font-medium text-sm transition">Buscar</button>
                            </div>
                        </div>
                        <div class="flex-1">
                            <label class="block text-xs text-gray-500 mb-1">Razón Social / Nombre</label>
                            <input type="text" id="chk-nombre" class="w-full rounded border-gray-300 text-sm focus:border-orange-500 focus:ring-orange-500" placeholder="Ej. Juan Perez">
                        </div>
                    </div>
                    <button type="button" onclick="setConsumidorFinal()" class="text-xs text-blue-600 hover:underline">S/N - Consumidor Final</button>
                </div>

                <!-- Método de Pago -->
                <div>
                    <h4 class="text-sm font-bold text-gray-700 mb-3 border-b pb-1">Método de Pago</h4>
                    <div class="grid grid-cols-3 gap-3 mb-4">
                        <label class="flex flex-col items-center justify-center border-2 border-gray-200 rounded-lg p-3 cursor-pointer hover:border-orange-500 transition chk-metodo-label" data-metodo="Efectivo">
                            <input type="radio" name="metodo_pago_sel" value="Efectivo" class="hidden" checked onchange="togglePaymentMethod()">
                            <span class="text-2xl mb-1">💵</span>
                            <span class="text-xs font-bold text-gray-700">Efectivo</span>
                        </label>
                        <label class="flex flex-col items-center justify-center border-2 border-gray-200 rounded-lg p-3 cursor-pointer hover:border-orange-500 transition chk-metodo-label" data-metodo="QR">
                            <input type="radio" name="metodo_pago_sel" value="QR" class="hidden" onchange="togglePaymentMethod()">
                            <span class="text-2xl mb-1">📱</span>
                            <span class="text-xs font-bold text-gray-700">Pago QR</span>
                        </label>
                        <label class="flex flex-col items-center justify-center border-2 border-gray-200 rounded-lg p-3 cursor-pointer hover:border-orange-500 transition chk-metodo-label" data-metodo="Tarjeta">
                            <input type="radio" name="metodo_pago_sel" value="Tarjeta" class="hidden" onchange="togglePaymentMethod()">
                            <span class="text-2xl mb-1">💳</span>
                            <span class="text-xs font-bold text-gray-700">Tarjeta</span>
                        </label>
                    </div>

                    <!-- Detalles Efectivo -->
                    <div id="chk-efectivo-panel" class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="flex items-center gap-4">
                            <div class="flex-1">
                                <label class="block text-xs font-bold text-gray-700 mb-1">Monto Entregado (Bs)</label>
                                <input type="number" step="0.01" id="chk-monto-recibido" class="w-full text-lg font-bold rounded border-gray-300 focus:border-orange-500 focus:ring-orange-500" placeholder="0.00" oninput="calcularCambio()">
                            </div>
                            <div class="flex-1 text-right">
                                <label class="block text-xs font-bold text-gray-500 mb-1">Vuelto / Cambio</label>
                                <div id="chk-cambio-display" class="text-2xl font-black text-gray-900">Bs. 0.00</div>
                            </div>
                        </div>
                    </div>

                    <!-- Detalles QR / Tarjeta -->
                    <div id="chk-digital-panel" class="hidden bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <label class="block text-xs font-bold text-gray-700 mb-1">Nro. de Transacción / Autorización (Opcional)</label>
                        <input type="text" id="chk-nro-transaccion" class="w-full text-sm rounded border-gray-300 focus:border-orange-500 focus:ring-orange-500" placeholder="Ej. 123456789">
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end gap-3">
                <button type="button" onclick="closeCheckoutModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded font-medium hover:bg-gray-300 transition">Cancelar</button>
                <button type="button" onclick="confirmCheckout()" class="px-6 py-2 bg-orange-600 text-white rounded font-bold hover:bg-orange-700 transition shadow flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    Confirmar Pago
                </button>
            </div>
        </div>
    </div>

    {{-- Abrir recibo en ventana emergente tras crear orden --}}
    @if(session('orden_id'))
        @push('scripts')
        <script>
            window.addEventListener('load', function () {
                window.open(
                    "{{ route('orden.recibo', session('orden_id')) }}",
                    'Recibo',
                    'width=400,height=600'
                );
            });
        </script>
        @endpush
    @endif

    @push('scripts')
        @if(isset($mesaSeleccionada) && $mesaSeleccionada)
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    document.getElementById('meta-mesa').value = '{{ $mesaSeleccionada->idmesa }}';
                    // También podríamos mostrar un mensaje de confirmación
                    console.log('Mesa seleccionada: {{ $mesaSeleccionada->descripcion }}');
                });
            </script>
        @endif
        <script src="{{ asset('js/pos.js') }}"></script>
    @endpush

</x-app-layout>
