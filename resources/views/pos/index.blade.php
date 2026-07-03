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
                <button type="button" onclick="openHistorialModal()" 
                    style="background:var(--card-bg); border:1px solid var(--border); border-radius:6px; padding:.3rem .75rem; font-size:.75rem; font-weight:700; color:var(--txt-1); cursor:pointer; display:flex; align-items:center; gap:4px; margin-right:.5rem; box-shadow:0 1px 2px rgba(0,0,0,0.05);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Historial Hoy
                </button>
                <button type="button" onclick="openMesasModal()" 
                    style="background:var(--card-bg); border:1px solid var(--border); border-radius:6px; padding:.3rem .75rem; font-size:.75rem; font-weight:700; color:var(--txt-1); cursor:pointer; display:flex; align-items:center; gap:4px; margin-right:.5rem; box-shadow:0 1px 2px rgba(0,0,0,0.05);">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Mesas
                </button>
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
                                    @php
                                        $stockMostrado = $producto->es_de_almacen 
                                            ? ($producto->almacen->stock ?? 0) 
                                            : $item->stock_diario;
                                    @endphp
                                    <div style="position:absolute; top:8px; right:8px; background:rgba(0,0,0,0.7); color:#fff; font-size:11px; font-weight:bold; padding:2px 6px; border-radius:4px; z-index:10;">
                                        {{ $stockMostrado }} disp.
                                    </div>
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

                        {{-- Tipo de Pedido con botones grandes --}}
                        <div style="margin-bottom: .75rem;">
                            <div class="meta-label" style="font-size:.7rem; margin-bottom:.4rem;">Tipo de Pedido</div>
                            <div style="display:flex; gap:.4rem;">
                                <button type="button" id="tipo-local" onclick="setTipo('DineIn')"
                                    style="flex:1; padding:.55rem .3rem; border-radius:6px; border:2px solid var(--accent); background:var(--accent); color:#fff; font-size:.75rem; font-weight:800; cursor:pointer; transition:all .15s; display:flex; flex-direction:column; align-items:center; gap:4px;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                                    <span>Local</span>
                                </button>
                                <button type="button" id="tipo-llevar" onclick="setTipo('Llevar')"
                                    style="flex:1; padding:.55rem .3rem; border-radius:6px; border:2px solid var(--border); background:var(--card-bg); color:var(--txt-2); font-size:.75rem; font-weight:800; cursor:pointer; transition:all .15s; display:flex; flex-direction:column; align-items:center; gap:4px;">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                    <span>Llevar</span>
                                </button>
                            </div>
                        </div>

                        {{-- Mesa --}}
                        <div id="mesa-row" style="display:grid; grid-template-columns:1fr; gap:.5rem;">
                            <div>
                                <div class="meta-label" style="font-size:.7rem; margin-bottom:.3rem;">🪑 Mesa Seleccionada</div>
                                <div style="display:flex; gap:0.5rem; align-items:center;">
                                    <input type="hidden" id="meta-mesa" value="">
                                    <div id="mesa-display" style="flex:1; padding:.5rem .6rem; border:1px solid var(--border); border-radius:6px; background:var(--card-bg); font-size:.85rem; color:var(--txt-1); font-weight:600;">
                                        — Sin mesa
                                    </div>
                                    <button type="button" onclick="openMesasModal()" style="padding:.5rem .75rem; background:var(--accent); color:#fff; border:none; border-radius:6px; cursor:pointer; font-weight:bold; font-size:.8rem; transition:all 0.2s;">
                                        Elegir Mesa
                                    </button>
                                </div>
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
                            <span class="total-label">Total a Cobrar</span>
                            <span id="cart-total" style="font-size:2rem; font-weight:900;">Bs. 0.00</span>
                        </div>

                        {{-- Botones de monto rápido --}}
                        <div id="quick-cash-row" style="display:flex; gap:.35rem; margin-bottom:.65rem; display:none;">
                            <span style="font-size:.65rem; color:var(--txt-3); font-weight:600; align-self:center; white-space:nowrap;">💵 Rápido:</span>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(20)" style="flex:1; padding:.35rem .2rem; border-radius:5px; border:1px solid var(--border); background:#f8fafc; font-size:.7rem; font-weight:700; cursor:pointer;">Bs.20</button>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(50)" style="flex:1; padding:.35rem .2rem; border-radius:5px; border:1px solid var(--border); background:#f8fafc; font-size:.7rem; font-weight:700; cursor:pointer;">Bs.50</button>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(100)" style="flex:1; padding:.35rem .2rem; border-radius:5px; border:1px solid var(--border); background:#f8fafc; font-size:.7rem; font-weight:700; cursor:pointer;">Bs.100</button>
                            <button type="button" class="quick-cash-btn" onclick="setQuickCash(200)" style="flex:1; padding:.35rem .2rem; border-radius:5px; border:1px solid var(--border); background:#f8fafc; font-size:.7rem; font-weight:700; cursor:pointer;">Bs.200</button>
                        </div>

                        <form id="pos-form" action="{{ route('menu.order.store') }}" method="POST">
                            @csrf
                            {{-- Campos sincronizados por JS al submit --}}
                            <input type="hidden" name="tipo_orden"     id="hidden-tipo" value="DineIn">
                            <input type="hidden" name="idmesa"         id="hidden-mesa">
                            <div id="hidden-inputs-container"></div>
                            
                            {{-- Campos del Checkout Modal --}}
                            <input type="hidden" name="ci_nit" id="hidden-ci_nit">
                            <input type="hidden" name="razon_social" id="hidden-razon_social">
                            <input type="hidden" name="metodo_pago" id="hidden-metodo_pago">
                            <input type="hidden" name="monto_recibido" id="hidden-monto_recibido">
                            <input type="hidden" name="nro_transaccion" id="hidden-nro_transaccion">

                            <button type="button" id="btn-submit-order" onclick="openCheckoutModal()" disabled
                                style="font-size:1rem; padding:1rem; letter-spacing:.04em; display:flex; justify-content:center; align-items:center; gap:.5rem;">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                Cobrar Orden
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
                    <div class="grid grid-cols-2 gap-3 mb-4">
                        <label class="flex flex-col items-center justify-center border-2 border-gray-200 rounded-lg p-3 cursor-pointer hover:border-orange-500 transition chk-metodo-label" data-metodo="Efectivo">
                            <input type="radio" name="metodo_pago_sel" value="Efectivo" class="hidden" checked onchange="togglePaymentMethod()">
                            <svg class="w-8 h-8 mb-1 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            <span class="text-xs font-bold text-gray-700">Efectivo</span>
                        </label>
                        <label class="flex flex-col items-center justify-center border-2 border-gray-200 rounded-lg p-3 cursor-pointer hover:border-orange-500 transition chk-metodo-label" data-metodo="QR">
                            <input type="radio" name="metodo_pago_sel" value="QR" class="hidden" onchange="togglePaymentMethod()">
                            <svg class="w-8 h-8 mb-1 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                            <span class="text-xs font-bold text-gray-700">Pago QR</span>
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

    {{-- ── Mapa de Mesas Modal ── --}}
    <div id="mesas-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl overflow-hidden" style="max-height: 90vh; display: flex; flex-direction: column;">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50 flex-shrink-0">
                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Mapa de Mesas
                </h3>
                <button onclick="closeMesasModal()" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto" style="flex: 1; background: #f8fafc;">
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 1rem;">
                    @foreach($mesas as $mesa)
                        @php 
                            $isOcupada = (strtolower($mesa->estado_mesa) === 'ocupada' || strtolower($mesa->estado_mesa) === 'ocupado'); 
                        @endphp
                        <div class="relative flex flex-col items-center justify-center p-4 rounded-xl border-2 transition shadow-sm {{ $isOcupada ? 'bg-red-50 border-red-300' : 'bg-green-50 border-green-300 hover:border-green-500' }}" 
                             style="min-height: 120px; cursor: {{ $isOcupada ? 'default' : 'pointer' }};"
                             @if(!$isOcupada) onclick="seleccionarMesa({{ $mesa->idmesa }}, '{{ $mesa->descripcion }}', '{{ $mesa->capacidad }}')" @endif>
                             
                            <div class="text-3xl mb-2">{{ $isOcupada ? '🍽️' : '🪑' }}</div>
                            <h4 class="font-bold text-gray-800 text-center text-sm">{{ $mesa->descripcion }}</h4>
                            
                            @if($mesa->capacidad)
                                <div class="text-xs text-gray-500 mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    {{ $mesa->capacidad }} pers.
                                </div>
                            @endif

                            <span class="text-xs font-semibold px-2 py-1 rounded-full mt-2 {{ $isOcupada ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700' }}">
                                {{ $isOcupada ? 'Ocupada' : 'Disponible' }}
                            </span>
                            
                            @if($isOcupada)
                                <button type="button" onclick="event.stopPropagation(); liberarMesa({{ $mesa->idmesa }}, '{{ $mesa->descripcion }}')" class="absolute inset-0 w-full h-full opacity-0 hover:opacity-100 bg-red-900 bg-opacity-80 text-white font-bold rounded-xl flex items-center justify-center transition backdrop-blur-sm">
                                    Liberar Mesa
                                </button>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-between items-center flex-shrink-0">
                <div class="flex gap-4 text-sm font-medium">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-green-400 inline-block"></span> Disponible</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded-full bg-red-400 inline-block"></span> Ocupada</span>
                </div>
                <button type="button" onclick="closeMesasModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded font-medium hover:bg-gray-300 transition">Cerrar</button>
            </div>
        </div>
    </div>

    {{-- ── Historial de Ventas Hoy Modal ── --}}
    <div id="historial-modal" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 hidden">
        <div class="bg-white rounded-lg shadow-xl w-full max-w-2xl overflow-hidden" style="max-height: 90vh; display: flex; flex-direction: column;">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center bg-gray-50 flex-shrink-0">
                <h3 class="text-xl font-bold text-gray-800 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    Historial de Ventas (Hoy)
                </h3>
                <button onclick="closeHistorialModal()" class="text-gray-400 hover:text-gray-600 focus:outline-none">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto" style="flex: 1; background: #fff;">
                @if(isset($ordenesHoy) && $ordenesHoy->count() > 0)
                    <table class="min-w-full text-left text-sm whitespace-nowrap">
                        <thead class="uppercase tracking-wider border-b-2 border-gray-200 text-gray-500 font-bold bg-gray-50">
                            <tr>
                                <th scope="col" class="px-4 py-3"># Orden</th>
                                <th scope="col" class="px-4 py-3">Hora</th>
                                <th scope="col" class="px-4 py-3">Tipo</th>
                                <th scope="col" class="px-4 py-3 text-right">Monto</th>
                                <th scope="col" class="px-4 py-3 text-center">Recibo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalDia = 0; @endphp
                            @foreach($ordenesHoy as $ord)
                                @php $totalDia += $ord->total_real; @endphp
                                <tr class="border-b border-gray-100 hover:bg-gray-50">
                                    <td class="px-4 py-3 font-bold text-gray-800"># {{ $ord->idorden }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ \Carbon\Carbon::parse($ord->fecha_hora_apertura)->format('H:i') }}</td>
                                    <td class="px-4 py-3">
                                        @if($ord->tipo_orden == 'DineIn')
                                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded-md text-xs font-bold">🍽️ Local</span>
                                        @else
                                            <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded-md text-xs font-bold">🛍️ Llevar</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right font-bold text-green-600">Bs. {{ number_format($ord->total_real, 2) }}</td>
                                    <td class="px-4 py-3 text-center">
                                        <button type="button" onclick="abrirRecibo({{ $ord->idorden }})" class="text-orange-500 hover:text-orange-700 bg-orange-50 hover:bg-orange-100 px-3 py-1 rounded-md transition font-medium text-xs">
                                            Ver Ticket
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-10 text-gray-500">
                        <div class="text-4xl mb-3">📭</div>
                        <p>No hay ventas registradas el día de hoy.</p>
                    </div>
                @endif
            </div>

            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-between items-center flex-shrink-0">
                <div class="font-bold text-gray-800">
                    Total Recaudado: <span class="text-xl text-green-600 ml-2">Bs. {{ isset($totalDia) ? number_format($totalDia, 2) : number_format($ordenesHoy->sum('total_real'), 2) }}</span>
                </div>
                <button type="button" onclick="closeHistorialModal()" class="px-4 py-2 bg-gray-200 text-gray-800 rounded font-medium hover:bg-gray-300 transition">Cerrar</button>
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
