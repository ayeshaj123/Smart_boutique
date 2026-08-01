<div class="sidebar-desktop fixed left-0 top-0 bottom-0 w-[72px] lg:w-[280px] bg-blush/60 backdrop-blur-xl border-r border-soft-pink/20 glass-card z-30 hidden md:flex flex-col items-center lg:items-start px-2 py-6 overflow-y-auto sidebar-scroll">
    
    <!-- Logo Section -->
    <div class="flex items-center gap-3 mb-6 px-2 w-full">
        <span class="text-2xl font-heading font-semibold text-royal-lavender">
            <i class="fas fa-crown text-gold"></i> <span class="hidden lg:inline">SBA</span>
        </span>
    </div>
    
    <!-- User Profile Mini Card -->
    <div class="hidden lg:flex items-center gap-3 w-full px-3 py-3 mb-4 rounded-xl bg-royal-lavender/5 border border-soft-pink/10">
        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-gold to-royal-lavender flex items-center justify-center text-white font-semibold uppercase">
            {{ substr(auth()->user()->name ?? 'U', 0, 1) }}
        </div>
        <div class="flex-1">
            <p class="text-sm font-semibold text-royal-lavender">{{ auth()->user()->name ?? 'User' }}</p>
            <p class="text-[10px] text-royal-lavender/60 capitalize">{{ auth()->user()->role ?? 'user' }} ⭐</p>
        </div>
    </div>
    
    <!-- Navigation Links -->
    <nav class="flex flex-col gap-0.5 w-full text-sm font-body">
        
        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left {{ request()->routeIs('dashboard') ? 'active' : 'text-gray-600' }}">
            <i class="fas fa-gauge-high w-5 text-center text-sm"></i>
            <span class="hidden lg:inline">Dashboard</span>
        </a>
        
        <!-- My Orders -->
        <a href="{{ route('orders.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left {{ request()->routeIs('orders.index') ? 'active' : 'text-gray-600' }}">
            <i class="fas fa-box w-5 text-center text-sm"></i>
            <span class="hidden lg:inline">My Orders</span>
            <span class="hidden lg:inline ml-auto badge-gold">12</span>
        </a>

        <!-- Wishlist -->
        <a href="{{ route('wishlist.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left {{ request()->routeIs('wishlist.index') ? 'active' : 'text-gray-600' }}">
            <i class="fas fa-heart w-5 text-center text-sm"></i>
            <span class="hidden lg:inline">Wishlist</span>
            <span class="hidden lg:inline ml-auto badge-gold">8</span>
        </a>
        
        <!-- AI Virtual Try-On -->
        <a href="{{ route('tryon.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left {{ request()->routeIs('tryon.index') ? 'active' : 'text-gray-600' }}">
            <i class="fas fa-wand-magic-sparkles w-5 text-center text-sm"></i>
            <span class="hidden lg:inline">AI Virtual Try-On</span>
        </a>
        
        <!-- AI Stylist -->
        <a href="{{ route('stylist.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left {{ request()->routeIs('stylist.index') ? 'active' : 'text-gray-600' }}">
            <i class="fas fa-comment-dots w-5 text-center text-sm"></i>
            <span class="hidden lg:inline">AI Stylist</span>
        </a>
        
        <!-- Size Predictor -->
        <a href="{{ route('sizepredictor.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left {{ request()->routeIs('sizepredictor.index') ? 'active' : 'text-gray-600' }}">
            <i class="fas fa-ruler-combined w-5 text-center text-sm"></i>
            <span class="hidden lg:inline">Size Predictor</span>
        </a>

        <!-- Shop The Look -->
        <a href="{{ route('shoplook.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left {{ request()->routeIs('shoplook.index') ? 'active' : 'text-gray-600' }}">
            <i class="fas fa-camera w-5 text-center text-sm"></i>
            <span class="hidden lg:inline">Shop The Look</span>
        </a>
        
        <!-- Divider -->
        <div class="border-t border-soft-pink/20 my-2 w-full"></div>
        
        <!-- Pre-Loved Boutique -->
        <a href="{{ route('preloved.index') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left {{ request()->routeIs('preloved.index') ? 'active' : 'text-gray-600' }}">
            <i class="fas fa-store-alt w-5 text-center text-sm"></i>
            <span class="hidden lg:inline">Pre-Loved Boutique</span>
            <span class="hidden lg:inline ml-auto badge-gold">AI</span>
        </a>
        
        <!-- Divider -->
        <div class="border-t border-soft-pink/20 my-2 w-full"></div>
        
        <!-- Profile -->
        <a href="{{ route('profile.show') }}" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left {{ request()->routeIs('profile.show') ? 'active' : 'text-gray-600' }}">
            <i class="fas fa-user w-5 text-center text-sm"></i>
            <span class="hidden lg:inline">Profile</span>
        </a>
        
        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-item flex items-center gap-3 px-3 py-2.5 rounded-xl transition-all w-full text-left text-gray-600 hover:bg-red-50 hover:text-red-500">
                <i class="fas fa-sign-out-alt w-5 text-center text-sm"></i>
                <span class="hidden lg:inline">Logout</span>
            </button>
        </form>
    </nav>
    
    <!-- Footer in Sidebar -->
    <div class="mt-auto pt-4 border-t border-soft-pink/20 w-full flex justify-center lg:justify-start px-3">
        <div class="text-[10px] text-royal-lavender/30 text-center">
            <p>© 2026 Smart Boutique AI</p>
            <p class="flex items-center justify-center gap-1">
                <i class="fas fa-circle text-green-500 text-[6px]"></i>
                <span>Powered by AI</span>
            </p>
        </div>
    </div>
</div>