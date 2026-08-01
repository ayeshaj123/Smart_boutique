<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Boutique AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Karla:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Laravel Vite (CSS & JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Alpine JS (Laravel Jetstream isko apne saath laata hai) -->
    @livewireStyles
</head>
<body class="font-kar bg-blush text-char min-h-screen overflow-x-hidden" x-data="sb()" x-init="init()">
<canvas id="pC" class="fixed inset-0 z-0 pointer-events-none" aria-hidden="true"></canvas>

<!-- ============================================== -->
<!-- YAHAN APNA PURA HTML PASTE KAREIN (NAV, MAIN, MODALS WAGERA) -->
<!-- ============================================== -->

<!-- Jahan "Sign In" ka button hai, usko Laravel ke login page par point karein -->
<!-- Example: <button onclick="window.location='{{ route('login') }}'" class="btn-gl text-xs px-3 py-1.5">Sign In</button> -->

@livewireScripts
</body>
</html>