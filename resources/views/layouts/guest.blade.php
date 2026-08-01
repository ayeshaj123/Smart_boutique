<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Smart Boutique AI') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
        <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Karla:wght@300;400;600;700&display=swap" rel="stylesheet" />
        
        <!-- Icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <!-- Styles -->
        @livewireStyles
    </head>
    <body class="bg-blush-light font-body min-h-screen">
        
        <!-- Floating Particles Background for Auth Pages -->
        <div class="fixed inset-0 pointer-events-none overflow-hidden z-0">
            @for($i = 1; $i <= 20; $i++)
                <div class="floating-particle" style="
                    width: {{ rand(2, 8) }}px;
                    height: {{ rand(2, 8) }}px;
                    left: {{ rand(0, 100) }}%;
                    top: {{ rand(0, 100) }}%;
                    background: rgba(212,175,55,0.15);
                    animation-delay: {{ rand(0, 4) }}s;
                    animation-duration: {{ rand(4, 8) }}s;">
                </div>
            @endfor
        </div>

        <!-- Page Content -->
        <div class="font-sans text-gray-900 dark:text-gray-100 antialiased relative z-10">
            {{ $slot }}
        </div>

        @livewireScripts
    </body>
</html>