<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

        <title>{{ config('app.name', 'SIMBA') }} - Admin</title>

        <!-- Font -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Script -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <!-- Scrollbar Kustom -->
        <style>
            ::-webkit-scrollbar { width: 6px; height: 6px; }
            ::-webkit-scrollbar-track { background: transparent; }
            ::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
            ::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
            [x-cloak] { display: none !important; }
            body { background-color: #f8fafc; }
        </style>

        
        @stack('head')
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 overflow-x-hidden" x-data="{ openSidebar: false }">
        <div class="flex h-screen overflow-hidden relative">
            <!-- Sidebar -->
            @include('layouts.admin.sidebar')

            <!-- Overlay untuk tampilan mobile -->
            <div x-show="openSidebar" 
                 x-cloak
                 @click="openSidebar = false" 
                 class="fixed inset-0 z-[1040] bg-slate-900/60 backdrop-blur-sm md:hidden" 
                 x-transition:enter="transition ease-out duration-300" 
                 x-transition:enter-start="opacity-0" 
                 x-transition:enter-end="opacity-100" 
                 x-transition:leave="transition ease-in duration-200" 
                 x-transition:leave-start="opacity-100" 
                 x-transition:leave-end="opacity-0"></div>

            <!-- Area Konten -->
            <div class="flex-1 flex flex-col min-w-0 overflow-y-auto overflow-x-hidden transition-all duration-300 md:ml-64">
                <!-- Navbar -->
                @include('layouts.admin.navbar')

                <!-- Konten Utama -->
                <main class="p-4 md:p-8">
                    @isset($header)
                        <div class="mb-8">
                            {{ $header }}
                        </div>
                    @endisset

                    {{ $slot }}
                </main>
                
                <footer class="mt-auto p-6 text-center text-xs text-gray-400">
                    &copy; {{ date('Y') }} Sistem Informasi Magang Bapenda v1.0. All rights reserved.
                </footer>
            </div>
        </div>
        
        @include('layouts.notifications')
        @stack('scripts')
    </body>
</html>
