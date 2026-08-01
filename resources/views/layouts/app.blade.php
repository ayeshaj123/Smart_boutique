<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Smart Boutique AI') }} - Admin</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Karla:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        [x-cloak]{display:none!important}
        .sidebar-item { transition: all 0.2s ease; }
        .sidebar-item:hover { background: rgba(232, 197, 208, 0.3); }
        .sidebar-item.active {
            background: rgba(155, 114, 207, 0.15);
            color: #9b72cf;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-blush-light font-body min-h-screen">

    <!-- Desktop Sidebar (w-64 use kiya hai) -->
    <div class="hidden md:flex flex-col fixed left-0 top-0 bottom-0 w-64 bg-blush/60 backdrop-blur-xl border-r border-soft-pink/20 z-30 px-4 py-6 overflow-y-auto">
        
        <!-- Logo Section -->
        <div class="flex items-center gap-3 mb-8 px-2">
            <a href="/" class="flex items-center gap-2">
                <span class="text-2xl font-heading font-semibold text-royal-lavender">
                    <i class="fas fa-crown text-gold"></i> Smart Boutique
                </span>
            </a>
        </div>
        
        <!-- User Profile Mini Card -->
        <div class="flex items-center gap-3 w-full px-3 py-3 mb-6 rounded-xl bg-royal-lavender/5 border border-soft-pink/10">
            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold to-royal-lavender flex items-center justify-center text-white font-semibold uppercase">
                {{ substr(auth()->user()->name, 0, 1) }}
            </div>
            <div class="flex-1">
                <p class="text-sm font-semibold text-royal-lavender">{{ auth()->user()->name }}</p>
                <p class="text-[10px] text-royal-lavender/60 capitalize">{{ auth()->user()->role }} ⭐</p>
            </div>
        </div>
        
                <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl w-full text-left {{ request()->routeIs('dashboard') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-gauge-high w-5 text-center"></i>
                <span>Dashboard</span>
            </a>

            

            <!-- Add Product Link -->
            <a href="{{ route('products.create') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl w-full text-left {{ request()->routeIs('products.create') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-plus-circle w-5 text-center"></i>
                <span>Add Product</span>
            </a>


            


              <!-- Orders (YEH NAYA LINK HAI) -->
            <a href="{{ route('admin.orders.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl w-full text-left {{ request()->routeIs('admin.orders.index') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-box w-5 text-center"></i>
                <span>Orders</span>
            </a>

                        <!-- Vendors (Sirf Admin ke liye) -->
            @if(auth()->user()->role === 'admin')
            <a href="{{ route('admin.vendors.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl w-full text-left {{ request()->routeIs('admin.vendors.index') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-users w-5 text-center"></i>
                <span>Vendors</span>
            </a>
            @endif
            
            <!-- Products (YEH NAYA LINK HAI) -->
            <a href="{{ route('products.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl w-full text-left {{ request()->routeIs('products.index') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-tags w-5 text-center"></i>
                <span> Show Products</span>
            </a>

          

            <div class="border-t border-soft-pink/20 my-3 w-full"></div>
            
            <a href="/" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl w-full text-left text-gray-600">
                <i class="fas fa-store w-5 text-center"></i>
                <span>View Website</span>
            </a>

            
            <a href="{{ route('profile.show') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl w-full text-left {{ request()->routeIs('profile.show') ? 'active' : 'text-gray-600' }}">
                <i class="fas fa-user w-5 text-center"></i>
                <span>Profile Settings</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl w-full text-left text-gray-600 hover:bg-red-50 hover:text-red-500">
                    <i class="fas fa-sign-out-alt w-5 text-center"></i>
                    <span>Logout</span>
                </button>
            </form>
        </nav>
        
        <div class="mt-auto pt-4 border-t border-soft-pink/20 w-full px-3">
            <div class="text-[10px] text-royal-lavender/30 text-center">
                <p>© 2026 Smart Boutique AI</p>
                <p>Admin Panel v1.0</p>
            </div>
        </div>
    </div>

    <!-- Mobile Top Nav -->
    <nav class="md:hidden fixed top-0 left-0 right-0 z-50 bg-blush/90 backdrop-blur-xl border-b border-soft-pink/20 px-4 py-3 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2 text-lav-deep font-heading font-bold text-lg">
            <i class="fas fa-crown text-gold"></i> SBA Admin
        </a>
        <div class="flex items-center gap-3">
            <a href="/" class="text-xs text-char font-medium">Website</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-royal-lavender text-white text-xs px-3 py-1.5 rounded-full font-medium">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Main Content Area (ml-64 use kiya hai taa ke sidebar ke baad aaye) -->
    <div class="md:ml-64 pt-20 md:pt-8 px-4 md:px-8 py-8 relative z-10">
        <!-- Page Content Inject Here -->
        {{ $slot }}
    </div>

    @livewireScripts
</body>
</html>