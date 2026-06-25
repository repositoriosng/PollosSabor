<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; align-items:center; gap:12px;">
            <div style="width:40px; height:40px; background-color:#ea580c; border-radius:8px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:24px; height:24px; color:#ffffff;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                </svg>
            </div>
            <div>
                <h2 style="font-weight:800; font-size:24px; color:#1f2937; margin:0; line-height:1.2;">Dashboard General</h2>
                <p style="font-size:14px; color:#6b7280; margin:0;">Resumen de operaciones y estado del restaurante</p>
            </div>
        </div>
    </x-slot>

    <div style="padding: 24px 0;">
        
        {{-- TARJETAS DE MÉTRICAS --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:24px; margin-bottom:32px;">
            
            {{-- Ventas Hoy --}}
            <div style="background:#ffffff; border-radius:16px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border-left:5px solid #059669; display:flex; align-items:center; gap:20px;">
                <div style="width:56px; height:56px; border-radius:50%; background:#d1fae5; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:28px; height:28px; color:#059669;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p style="font-size:12px; font-weight:800; color:#6b7280; text-transform:uppercase; letter-spacing:1px; margin:0;">Ventas de Hoy</p>
                    <p style="font-size:24px; font-weight:900; color:#1f2937; margin:4px 0 0 0;">Bs. {{ number_format($ventasHoy, 2) }}</p>
                </div>
            </div>

            {{-- Órdenes Hoy --}}
            <div style="background:#ffffff; border-radius:16px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border-left:5px solid #0284c7; display:flex; align-items:center; gap:20px;">
                <div style="width:56px; height:56px; border-radius:50%; background:#e0f2fe; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:28px; height:28px; color:#0284c7;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
                </div>
                <div>
                    <p style="font-size:12px; font-weight:800; color:#6b7280; text-transform:uppercase; letter-spacing:1px; margin:0;">Órdenes Hoy</p>
                    <p style="font-size:24px; font-weight:900; color:#1f2937; margin:4px 0 0 0;">{{ $ordenesHoy }} <span style="font-size:16px; font-weight:600; color:#9ca3af;">tickets</span></p>
                </div>
            </div>

            {{-- Platos Vendidos --}}
            <div style="background:#ffffff; border-radius:16px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border-left:5px solid #f97316; display:flex; align-items:center; gap:20px;">
                <div style="width:56px; height:56px; border-radius:50%; background:#ffedd5; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:28px; height:28px; color:#ea580c;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.701 2.701 0 00-1.5-.454M9 6v2m3-2v2m3-2v2M9 3h.01M12 3h.01M15 3h.01M21 21v-7a2 2 0 00-2-2H5a2 2 0 00-2 2v7h18zm-3-9v-2a2 2 0 00-2-2H8a2 2 0 00-2 2v2h12z"/></svg>
                </div>
                <div>
                    <p style="font-size:12px; font-weight:800; color:#6b7280; text-transform:uppercase; letter-spacing:1px; margin:0;">Platos Servidos</p>
                    <p style="font-size:24px; font-weight:900; color:#1f2937; margin:4px 0 0 0;">{{ $platosVendidosHoy ?? 0 }} <span style="font-size:16px; font-weight:600; color:#9ca3af;">ítems</span></p>
                </div>
            </div>

            {{-- Estado de Caja --}}
            @php 
                $cajaColor = $cajaAbierta ? '#059669' : '#dc2626'; 
                $cajaBg = $cajaAbierta ? '#d1fae5' : '#fee2e2';
            @endphp
            <div style="background:#ffffff; border-radius:16px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border-left:5px solid {{ $cajaColor }}; display:flex; align-items:center; gap:20px;">
                <div style="width:56px; height:56px; border-radius:50%; background:{{ $cajaBg }}; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:28px; height:28px; color:{{ $cajaColor }};" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/></svg>
                </div>
                <div>
                    <p style="font-size:12px; font-weight:800; color:#6b7280; text-transform:uppercase; letter-spacing:1px; margin:0;">Estado Caja</p>
                    <p style="font-size:20px; font-weight:900; color:{{ $cajaColor }}; margin:4px 0 0 0;">
                        {{ $cajaAbierta ? 'ABIERTA' : 'CERRADA' }}
                    </p>
                </div>
            </div>
        </div>

        {{-- SECCIÓN INFERIOR --}}
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:24px;">
            
            {{-- Accesos Rápidos y Alertas --}}
            <div style="display:flex; flex-direction:column; gap:24px;">
                
                {{-- Comandas en Cocina --}}
                <div style="background:#ffffff; border-radius:16px; padding:24px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border:1px solid #f3f4f6; position:relative; overflow:hidden;">
                    <div style="position:absolute; right:-20px; bottom:-20px; opacity:0.05;">
                        <svg xmlns="http://www.w3.org/2000/svg" style="width:140px; height:140px; color:#ea580c;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"/></svg>
                    </div>
                    <h3 style="color:#1f2937; font-size:18px; font-weight:800; display:flex; align-items:center; gap:8px; margin:0;">
                        <div style="background:#ffedd5; padding:6px; border-radius:8px;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:20px; height:20px; color:#ea580c;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        Cocina Activa
                    </h3>
                    <div style="margin-top:16px; display:flex; align-items:flex-end; gap:12px;">
                        <span style="font-size:56px; font-weight:900; color:#1f2937; line-height:1;">{{ $comandasActivas }}</span>
                        <span style="color:#6b7280; font-weight:600; margin-bottom:8px;">comandas en proceso</span>
                    </div>
                    <div style="margin-top:24px; position:relative; z-index:10;">
                        <a href="{{ route('cocina.index') }}" style="display:inline-flex; align-items:center; gap:8px; background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; padding:10px 20px; border-radius:8px; font-size:14px; font-weight:800; text-decoration:none;">
                            Ir a Cocina
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px; height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Accesos Directos --}}
                <div style="background:#ffffff; border-radius:16px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border:1px solid #f3f4f6; overflow:hidden;">
                    <div style="background:#f9fafb; border-bottom:1px solid #f3f4f6; padding:12px 20px;">
                        <h3 style="color:#374151; font-weight:800; margin:0;">Accesos Rápidos</h3>
                    </div>
                    <div style="padding:16px; display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                        <a href="{{ route('pos.index') }}" style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:16px; border-radius:12px; background:#fff7ed; color:#c2410c; text-decoration:none; border:1px solid #ffedd5;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:32px; height:32px; margin-bottom:8px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            <span style="font-size:14px; font-weight:800;">POS</span>
                        </a>
                        <a href="{{ route('caja.index') }}" style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:16px; border-radius:12px; background:#ecfdf5; color:#047857; text-decoration:none; border:1px solid #d1fae5;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:32px; height:32px; margin-bottom:8px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span style="font-size:14px; font-weight:800;">Caja</span>
                        </a>
                        <a href="{{ route('menu.index') }}" style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:16px; border-radius:12px; background:#eff6ff; color:#1d4ed8; text-decoration:none; border:1px solid #dbeafe;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:32px; height:32px; margin-bottom:8px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            <span style="font-size:14px; font-weight:800;">Menú Día</span>
                        </a>
                        <a href="{{ route('inventario') }}" style="display:flex; flex-direction:column; align-items:center; justify-content:center; padding:16px; border-radius:12px; background:#f5f3ff; color:#6d28d9; text-decoration:none; border:1px solid #ede9fe;">
                            <svg xmlns="http://www.w3.org/2000/svg" style="width:32px; height:32px; margin-bottom:8px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            <span style="font-size:14px; font-weight:800;">Inventario</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Últimas Órdenes (Ocupa el resto del grid) --}}
            <div style="grid-column: span 2 / span 2; background:#ffffff; border-radius:16px; box-shadow:0 1px 3px rgba(0,0,0,0.1); border:1px solid #f3f4f6; overflow:hidden;">
                <div style="background:#f9fafb; border-bottom:1px solid #f3f4f6; padding:16px 24px; display:flex; justify-content:space-between; align-items:center;">
                    <h3 style="color:#1f2937; font-weight:800; font-size:18px; margin:0;">Últimas Ventas</h3>
                    <span style="font-size:12px; font-weight:700; color:#9ca3af; background:#e5e7eb; padding:4px 8px; border-radius:6px;">Top 5</span>
                </div>
                
                <div style="overflow-x:auto;">
                    <table style="width:100%; border-collapse:collapse; text-align:left;">
                        <thead>
                            <tr style="border-bottom:1px solid #f3f4f6;">
                                <th style="padding:16px 24px; font-weight:800; color:#6b7280; text-transform:uppercase; font-size:12px; letter-spacing:1px;">Orden</th>
                                <th style="padding:16px 24px; font-weight:800; color:#6b7280; text-transform:uppercase; font-size:12px; letter-spacing:1px;">Tipo</th>
                                <th style="padding:16px 24px; font-weight:800; color:#6b7280; text-transform:uppercase; font-size:12px; letter-spacing:1px;">Monto</th>
                                <th style="padding:16px 24px; font-weight:800; color:#6b7280; text-transform:uppercase; font-size:12px; letter-spacing:1px; text-align:right;">Hora</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ultimasOrdenes as $orden)
                                @php
                                    $bgTipo = match($orden->tipo_orden) {
                                        'Delivery' => 'background:#e0e7ff; color:#4338ca;',
                                        'Para Llevar' => 'background:#fef3c7; color:#b45309;',
                                        default => 'background:#f1f5f9; color:#334155;'
                                    };
                                @endphp
                                <tr style="border-bottom:1px solid #f9fafb;">
                                    <td style="padding:16px 24px; font-weight:800; color:#1f2937;">#{{ str_pad($orden->idorden, 4, '0', STR_PAD_LEFT) }}</td>
                                    <td style="padding:16px 24px;">
                                        <span style="display:inline-block; padding:4px 10px; border-radius:8px; font-size:12px; font-weight:800; {{ $bgTipo }}">
                                            {{ $orden->tipo_orden }}
                                        </span>
                                    </td>
                                    <td style="padding:16px 24px; font-weight:900; color:#059669; font-size:16px;">Bs. {{ number_format($orden->montototal, 2) }}</td>
                                    <td style="padding:16px 24px; text-align:right;">
                                        <div style="color:#6b7280; font-size:12px; font-weight:700;">{{ \Carbon\Carbon::parse($orden->fecha_hora_apertura)->translatedFormat('d M') }}</div>
                                        <div style="color:#9ca3af; font-size:11px; font-weight:600; margin-top:2px;">{{ \Carbon\Carbon::parse($orden->fecha_hora_apertura)->format('h:i a') }}</div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding:40px 24px; text-align:center; color:#9ca3af; font-weight:600;">
                                        No hay órdenes registradas aún.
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
