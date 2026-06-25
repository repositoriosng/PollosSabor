<div class="space-y-1 flex flex-col w-full">
    <!-- Dashboard -->
    <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('dashboard') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
        </svg>
        <span class="font-medium text-sm">Dashboard</span>
    </a>

    {{-- INVENTARIO --}}
    @if(auth()->user()->tienePermiso('inventario') || auth()->user()->tienePermiso('almacen') || auth()->user()->rol == 'Admin')
    <div class="pt-5 pb-1 px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Inventario</div>
    @endif

    @if(auth()->user()->tienePermiso('inventario'))
    <a href="{{ route('inventario') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('inventario') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/>
        </svg>
        <span class="font-medium text-sm">Catálogo de Productos</span>
    </a>

    <a href="{{ route('insumos.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('insumos.*') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8h1a4 4 0 010 8h-1"/><path d="M2 8h16v9a4 4 0 01-4 4H6a4 4 0 01-4-4V8z"/><line x1="6" y1="1" x2="6" y2="4"/><line x1="10" y1="1" x2="10" y2="4"/><line x1="14" y1="1" x2="14" y2="4"/>
        </svg>
        <span class="font-medium text-sm">Catálogo de Insumos</span>
    </a>
    @endif

    @if(auth()->user()->tienePermiso('almacen'))
    <a href="{{ route('almacen.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('almacen.*') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/>
        </svg>
        <span class="font-medium text-sm">Almacén y Stocks</span>
    </a>
    @endif

    {{-- ADMINISTRACIÓN --}}
    @if(auth()->user()->tienePermiso('usuarios') || auth()->user()->tienePermiso('reportes') || auth()->user()->tienePermiso('setup') || auth()->user()->tienePermiso('menu') || auth()->user()->rol == 'Admin')
    <div class="pt-5 pb-1 px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Administración</div>
    @endif

    @if(auth()->user()->tienePermiso('usuarios'))
    <a href="{{ route('usuarios.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('usuarios.*') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/>
        </svg>
        <span class="font-medium text-sm">Panel de Usuarios</span>
    </a>

    <a href="{{ route('perfiles.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('perfiles.*') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
        <span class="font-medium text-sm">Perfiles y Permisos</span>
    </a>
    @endif

    @if(auth()->user()->tienePermiso('reportes'))
    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 hover:bg-slate-800 text-slate-300">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
        </svg>
        <span class="font-medium text-sm">Reportes</span>
    </a>
    @endif

    @if(auth()->user()->tienePermiso('setup'))
    <a href="{{ route('setup.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('setup.*') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="3"/><path d="M19.07 4.93a10 10 0 010 14.14M4.93 4.93a10 10 0 000 14.14M12 2v2m0 18v-2m10-8h-2M4 12H2m15.07-7.07l-1.41 1.41M8.34 15.66l-1.41 1.41M18.66 15.66l-1.41-1.41M8.34 8.34L6.93 6.93"/>
        </svg>
        <span class="font-medium text-sm">Setup / Ajustes</span>
    </a>
    @endif

    @if(auth()->user()->tienePermiso('menu'))
    <a href="{{ route('menu.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('menu.index') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 11l19-9-9 19-2-8-8-2z"/>
        </svg>
        <span class="font-medium text-sm">Gestión Menú del Día</span>
    </a>
    @endif

    {{-- OPERACIONES --}}
    @if(auth()->user()->tienePermiso('pos') || auth()->user()->tienePermiso('cocina') || auth()->user()->tienePermiso('mesas') || auth()->user()->rol == 'Admin')
    <div class="pt-5 pb-1 px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Operaciones</div>
    @endif

    @if(auth()->user()->tienePermiso('pos'))
    <a href="{{ route('pos.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('pos.index') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
        </svg>
        <span class="font-medium text-sm">Punto de Venta (POS)</span>
    </a>
    @endif

    @if(auth()->user()->tienePermiso('cocina'))
    <a href="{{ route('cocina.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('cocina.index') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M18 8a6 6 0 0 0-6-6 6 6 0 0 0-6 6c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/>
        </svg>
        <span class="font-medium text-sm">Cocina / Comandas</span>
    </a>
    @endif

    @if(auth()->user()->tienePermiso('mesas'))
    <a href="{{ route('mesas.mapa') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 hover:bg-slate-800 text-slate-300">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
        </svg>
        <span class="font-medium text-sm">Mapa de Mesas</span>
    </a>
    @endif

    {{-- FINANZAS --}}
    @if(auth()->user()->tienePermiso('caja') || auth()->user()->rol == 'Admin')
    <div class="pt-5 pb-1 px-3 text-[10px] font-bold text-slate-500 uppercase tracking-widest">Finanzas</div>

    <a href="{{ route('caja.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-lg transition-all duration-150 {{ request()->routeIs('caja.*') ? 'bg-orange-600 text-white shadow-md' : 'hover:bg-slate-800 text-slate-300' }}">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 flex-shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
        </svg>
        <span class="font-medium text-sm">Control de Caja</span>
    </a>
    @endif
</div>
