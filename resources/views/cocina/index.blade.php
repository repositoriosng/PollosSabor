<x-app-layout>
    <x-slot name="header">
        <div style="display:flex; align-items:center; gap:8px;">
            <svg xmlns="http://www.w3.org/2000/svg" style="width:22px;height:22px;color:#991b1b" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <h2 style="font-weight:800; font-size:20px; color:#1f2937;">Panel de Cocina — Comandas</h2>
        </div>
    </x-slot>

    <div style="padding: 16px 0;">

        {{-- ALERTAS --}}
        @if (session('success'))
            <div id="alert-success" style="margin-bottom:16px; padding:12px 16px; background:#065f46; color:#ffffff; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,.15); display:flex; justify-content:space-between; align-items:center; font-size:14px; font-weight:600;">
                <div style="display:flex; align-items:center; gap:8px;">
                    <svg xmlns="http://www.w3.org/2000/svg" style="width:18px;height:18px;flex-shrink:0" fill="none" viewBox="0 0 24 24" stroke="#ffffff" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="document.getElementById('alert-success').remove()" style="background:none;border:none;color:#ffffff;font-size:22px;cursor:pointer;padding:0 4px;line-height:1;">&times;</button>
            </div>
        @endif
        @if (session('error'))
            <div style="margin-bottom:16px; padding:12px 16px; background:#991b1b; color:#ffffff; border-radius:10px; box-shadow:0 2px 6px rgba(0,0,0,.15); font-size:14px; font-weight:600;">
                {{ session('error') }}
            </div>
        @endif

        {{-- LEYENDA DE ESTADOS --}}
        <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:20px;">
            <div style="display:flex; align-items:center; gap:6px; padding:5px 14px; background:#3f3f46; border-radius:999px;">
                <span style="width:8px;height:8px;border-radius:50%;background:#a1a1aa;display:inline-block;"></span>
                <span style="font-size:12px; font-weight:700; color:#ffffff;">Pendiente</span>
            </div>
            <div style="display:flex; align-items:center; gap:6px; padding:5px 14px; background:#b45309; border-radius:999px;">
                <span style="width:8px;height:8px;border-radius:50%;background:#fde68a;display:inline-block;"></span>
                <span style="font-size:12px; font-weight:700; color:#ffffff;">En Preparación</span>
            </div>
            <div style="display:flex; align-items:center; gap:6px; padding:5px 14px; background:#065f46; border-radius:999px;">
                <span style="width:8px;height:8px;border-radius:50%;background:#a7f3d0;display:inline-block;"></span>
                <span style="font-size:12px; font-weight:700; color:#ffffff;">Listo</span>
            </div>
            <div style="display:flex; align-items:center; gap:6px; padding:5px 14px; background:#075985; border-radius:999px;">
                <span style="width:8px;height:8px;border-radius:50%;background:#bae6fd;display:inline-block;"></span>
                <span style="font-size:12px; font-weight:700; color:#ffffff;">Entregado</span>
            </div>
        </div>

        {{-- CONTENIDO PRINCIPAL --}}
        @if(empty($comandas))
            <div style="display:flex; flex-direction:column; align-items:center; justify-content:center; border-radius:16px; border:2px dashed #d1d5db; padding:60px 20px; text-align:center;">
                <svg xmlns="http://www.w3.org/2000/svg" style="width:56px;height:56px;color:#d1d5db;margin-bottom:16px" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                </svg>
                <p style="font-size:18px; font-weight:700; color:#6b7280;">Sin comandas activas</p>
                <p style="font-size:13px; color:#9ca3af; margin-top:6px;">Las órdenes del POS aparecerán aquí en tiempo real.</p>
            </div>
        @else
            <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(380px, 1fr)); gap:20px;">
                @foreach($comandas as $comanda)
                    @php
                        $est = $comanda['estado_comanda'];
                        $hBg = match($est) {
                            'EnPreparacion' => '#92400e',
                            'Listo'         => '#065f46',
                            'Entregado'     => '#0c4a6e',
                            default         => '#7f1d1d',
                        };
                        $borderColor = match($est) {
                            'EnPreparacion' => '#b45309',
                            'Listo'         => '#047857',
                            'Entregado'     => '#0369a1',
                            default         => '#991b1b',
                        };
                        $badgeStyle = match($est) {
                            'EnPreparacion' => 'background:#fef3c7;color:#78350f',
                            'Listo'         => 'background:#d1fae5;color:#064e3b',
                            'Entregado'     => 'background:#dbeafe;color:#1e3a5f',
                            default         => 'background:#fecaca;color:#7f1d1d',
                        };
                        $badgeLabel = $est === 'EnPreparacion' ? 'En Prep.' : $est;
                    @endphp

                    <div style="border-radius:14px; overflow:hidden; border:2px solid {{ $borderColor }}; box-shadow:0 3px 10px rgba(0,0,0,.1); display:flex; flex-direction:column; background:#ffffff;">

                        {{-- ENCABEZADO DE COMANDA --}}
                        <div style="background:{{ $hBg }}; padding:14px 16px; display:flex; justify-content:space-between; align-items:flex-start; gap:12px; border-bottom: 4px solid {{ strtolower($comanda['tipo_orden']) === 'llevar' ? '#f97316' : 'transparent' }};">
                            <div style="flex: 1;">
                                <div style="display:flex; justify-content:space-between; margin-bottom: 8px;">
                                    <span style="color:#ffffff; font-size:28px; font-weight:900; line-height:1;">
                                        Pedido #{{ $comanda['idorden'] ?? '—' }}
                                    </span>
                                    <span style="flex-shrink:0; padding:4px 12px; border-radius:999px; font-size:11px; font-weight:800; {{ $badgeStyle }}; height: fit-content;">
                                        {{ $badgeLabel }}
                                    </span>
                                </div>

                                <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px;">
                                    <div style="color:rgba(255,255,255,0.8); font-size:11px; font-weight:700; text-transform:uppercase;">
                                        Comanda #{{ $comanda['idcomanda'] }} &middot; {{ $comanda['area_cocina'] }}
                                    </div>
                                    <div style="color:#fde047; font-size:12px; font-weight:800;">
                                        ⏱ {{ \Carbon\Carbon::parse($comanda['hora_entrada'])->format('H:i') }}
                                        &middot; Prioridad: {{ $comanda['prioridad'] }}
                                    </div>
                                </div>
                                
                                <div style="margin-top:10px; display:flex; align-items:center; gap:8px;">
                                    @if(strtolower($comanda['tipo_orden']) === 'llevar' || strtolower($comanda['tipo_orden']) === 'delivery')
                                        <span style="background:#ea580c; color:#fff; padding:4px 10px; border-radius:6px; font-weight:900; font-size:13px; text-transform:uppercase; letter-spacing:1px; display:inline-flex; align-items:center; gap:5px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                                            PARA LLEVAR (ENVASES)
                                        </span>
                                    @else
                                        <span style="background:rgba(255,255,255,0.2); color:#fff; padding:4px 10px; border-radius:6px; font-weight:800; font-size:13px; display:inline-flex; align-items:center; gap:5px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 6h18M3 14h18M3 18h18"/></svg>
                                            Mesa {{ $comanda['idmesa'] ?? '—' }} (PLATOS LOCAL)
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- NOTA --}}
                        @if($comanda['nota_comanda'])
                            <div style="background:#fffbeb; border-bottom:1px solid #fde68a; padding:8px 16px; font-size:12px; color:#92400e; font-weight:600; display:flex; gap:7px; align-items:flex-start;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px;flex-shrink:0;margin-top:1px" fill="none" viewBox="0 0 24 24" stroke="#92400e" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                                <span>{{ $comanda['nota_comanda'] }}</span>
                            </div>
                        @endif

                        {{-- TABLA DE ITEMS --}}
                        <div style="flex:1; overflow-x:auto;">
                            <table style="width:100%; border-collapse:collapse; font-size:13px;">
                                <thead>
                                    <tr style="background:#1e293b;">
                                        <th style="padding:10px 14px; text-align:left; color:#ffffff; font-size:10px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase;">Producto</th>
                                        <th style="padding:10px 8px; text-align:center; color:#ffffff; font-size:10px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; width:50px;">Cant</th>
                                        <th style="padding:10px 8px; text-align:center; color:#ffffff; font-size:10px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase; width:85px;">Estado</th>
                                        <th style="padding:10px 8px; text-align:left; color:#ffffff; font-size:10px; font-weight:700; letter-spacing:0.08em; text-transform:uppercase;">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($comanda['items'] as $i => $item)
                                        @php
                                            $rowBg = $i % 2 === 0 ? '#ffffff' : '#f8fafc';
                                            $itBadge = match($item['estado_item']) {
                                                'EnPreparacion' => 'background:#fef3c7;color:#78350f',
                                                'Listo'         => 'background:#d1fae5;color:#064e3b',
                                                'Entregado'     => 'background:#dbeafe;color:#1e3a5f',
                                                'Cancelado'     => 'background:#e2e8f0;color:#475569',
                                                default         => 'background:#fecaca;color:#7f1d1d',
                                            };
                                            $itLabel = $item['estado_item'] === 'EnPreparacion' ? 'En Prep.' : $item['estado_item'];
                                        @endphp
                                        <tr style="background:{{ $rowBg }}; border-bottom:1px solid #e5e7eb;">
                                            <td style="padding:10px 14px;">
                                                <div style="font-weight:700; color:#111827; font-size:13px; line-height:1.3;">{{ $item['producto'] }}</div>
                                                @if(!empty($item['presentacion']))
                                                    <div style="font-size:11px; color:#6b7280; margin-top:2px;">{{ $item['presentacion'] }}</div>
                                                @endif
                                                @if(!empty($item['observaciones']))
                                                    <div style="font-size:11px; color:#b45309; margin-top:3px; font-style:italic;">{{ $item['observaciones'] }}</div>
                                                @endif
                                            </td>
                                            <td style="padding:10px 8px; text-align:center;">
                                                <span style="display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background:#7f1d1d;color:#ffffff;font-weight:900;font-size:14px;">
                                                    {{ $item['cantidad'] }}
                                                </span>
                                            </td>
                                            <td style="padding:10px 8px; text-align:center;">
                                                <span style="display:inline-block; padding:3px 10px; border-radius:999px; font-size:10px; font-weight:700; {{ $itBadge }};">
                                                    {{ $itLabel }}
                                                </span>
                                            </td>
                                            <td style="padding:10px 8px;">
                                                <form action="{{ route('cocina.item.update', $item['iditemcomanda']) }}" method="POST" style="display:flex;align-items:center;gap:5px;">
                                                    @csrf
                                                    <select name="estado" style="border:1px solid #cbd5e1;border-radius:6px;padding:5px 7px;font-size:11px;background:#ffffff;color:#1e293b;max-width:105px;cursor:pointer;">
                                                        <option value="Pendiente"     {{ $item['estado_item'] === 'Pendiente'    ? 'selected' : '' }}>Pendiente</option>
                                                        <option value="EnPreparacion" {{ $item['estado_item'] === 'EnPreparacion' ? 'selected' : '' }}>En Prep.</option>
                                                        <option value="Listo"         {{ $item['estado_item'] === 'Listo'         ? 'selected' : '' }}>Listo</option>
                                                        <option value="Entregado"     {{ $item['estado_item'] === 'Entregado'     ? 'selected' : '' }}>Entregado</option>
                                                        <option value="Cancelado"     {{ $item['estado_item'] === 'Cancelado'     ? 'selected' : '' }}>Cancelado</option>
                                                    </select>
                                                    <button type="submit" title="Guardar" style="width:30px;height:30px;display:inline-flex;align-items:center;justify-content:center;background:#7f1d1d;border:none;border-radius:6px;cursor:pointer;">
                                                        <svg xmlns="http://www.w3.org/2000/svg" style="width:14px;height:14px" fill="none" viewBox="0 0 24 24" stroke="#ffffff" stroke-width="3">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- PIE DE COMANDA --}}
                        <div style="background:#f1f5f9; border-top:1px solid #e2e8f0; padding:8px 16px; display:flex; justify-content:space-between; align-items:center;">
                            <span style="font-size:12px; color:#475569; font-weight:600; display:flex; align-items:center; gap:4px;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="width:13px;height:13px" fill="none" viewBox="0 0 24 24" stroke="#64748b" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                                {{ count($comanda['items']) }} {{ count($comanda['items']) === 1 ? 'ítem' : 'ítems' }}
                            </span>
                            <span style="font-size:11px; color:#94a3b8;">Orden #{{ $comanda['idorden'] ?? '—' }}</span>
                        </div>

                    </div>
                @endforeach
            </div>
        @endif

    </div>
</x-app-layout>
