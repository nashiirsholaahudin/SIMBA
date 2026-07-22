<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="icon" type="image/png" href="{{ asset('img/favicon.png') }}">

        <title>{{ config('app.name', 'SIMBA') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            body {
                background: radial-gradient(circle at top right, #fdfbfb 0%, #ebedee 100%);
            }
            .glass-card {
                background: rgba(255, 255, 255, 0.8);
                backdrop-filter: blur(12px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }
            .blob {
                position: absolute;
                width: 500px;
                height: 500px;
                background: linear-gradient(180deg, rgba(59, 130, 246, 0.1) 0%, rgba(37, 99, 235, 0.05) 100%);
                filter: blur(80px);
                border-radius: 50%;
                z-index: -1;
                animation: float 20s infinite alternate;
            }
            @keyframes float {
                0% { transform: translate(0, 0) scale(1); }
                100% { transform: translate(100px, 100px) scale(1.1); }
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased overflow-x-hidden relative min-h-screen">
        <div class="blob top-[-100px] left-[-100px]"></div>
        <div class="blob bottom-[-100px] right-[-100px]" style="animation-delay: -10s; background: linear-gradient(180deg, rgba(99, 102, 241, 0.1) 0%, rgba(79, 70, 229, 0.05) 100%);"></div>
        
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0">
            <div class="w-full sm:max-w-md mt-6 px-8 py-10 glass-card shadow-[0_20px_50px_rgba(0,0,0,0.05)] overflow-hidden sm:rounded-3xl">
                {{ $slot }}
            </div>
        </div>
        @include('layouts.notifications')
    </body>
</html>

