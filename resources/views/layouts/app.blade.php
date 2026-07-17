<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        {{-- Evita parpadeo de tabs --}}
        <style>
            [x-cloak] { display: none !important; }
        </style>

        @stack('styles')

         
    </head>
    <body class="font-sans antialiased bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <aside class="w-64 bg-slate-900 text-white flex-shrink-0 hidden md:flex flex-col">
        <div class="p-6 flex items-center gap-3 border-b border-slate-800">
            <div class="w-9 h-9 rounded-lg bg-orange-600 flex items-center justify-center flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/>
                </svg>
            </div>
            <span class="text-lg font-bold text-orange-500">Pollos Sabor</span>
        </div>
            <nav class="flex-grow p-4 space-y-2 overflow-y-auto">
                @include('layouts.navigation')
            </nav>
        </aside>

        <div class="flex-1 flex flex-col overflow-y-auto">
            <header class="bg-white shadow-sm h-16 flex items-center justify-between px-8 border-b">
                <h2 class="font-semibold text-xl text-gray-800">
                    {{ $header ?? 'Panel de Control' }}
                </h2>
                
                <div class="flex items-center gap-4">
                    <span class="text-sm text-gray-600 font-medium">{{ Auth::user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm text-red-500 hover:underline">Cerrar Sesión</button>
                    </form>
                </div>
            </header>

            <main class="p-6 w-full">
    {{ $slot }}
</main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
