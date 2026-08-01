<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Boutique AI</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&family=Karla:wght@200;300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- User Data -->
    <meta name="user-data" content='@json(auth()->check() ? ["name" => auth()->user()->name, "email" => auth()->user()->email] : null)'>
    
    <!-- Database Products Data -->
    <meta name="db-products" content='@json($products ?? [])'>

    <!-- Laravel Vite (CSS & JS) -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        [x-cloak]{display:none!important}
        body::after{content:'';position:fixed;inset:0;z-index:9999;pointer-events:none;opacity:.03;background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");background-size:128px}
        .glass{background:rgba(255,255,255,.20);backdrop-filter:blur(20px) saturate(1.8);-webkit-backdrop-filter:blur(20px) saturate(1.8);border:1px solid rgba(255,255,255,.2)}
        .glass-dk{background:rgba(45,45,58,.55);backdrop-filter:blur(20px) saturate(1.6);-webkit-backdrop-filter:blur(20px) saturate(1.6);border:1px solid rgba(201,160,220,.2)}
        .btn-h{background:linear-gradient(135deg,#d4af37 0%,#9b72cf 100%);color:#fff;padding:.75rem 2rem;border-radius:9999px;font-family:Karla,sans-serif;font-weight:600;letter-spacing:.05em;box-shadow:0 4px 20px rgba(155,114,207,.35),0 2px 8px rgba(212,175,55,.25);transition:all .3s;position:relative;overflow:hidden}
        .btn-h::before{content:'';position:absolute;inset:0;background:linear-gradient(120deg,transparent 30%,rgba(255,255,255,.25) 50%,transparent 70%);transform:translateX(-100%);transition:transform .5s}
        .btn-h:hover::before{transform:translateX(100%)}
        .btn-h:hover{transform:translateY(-2px);box-shadow:0 8px 30px rgba(155,114,207,.45)}
        .btn-og{border:2px solid #d4af37;color:#d4af37;padding:.6rem 1.8rem;border-radius:9999px;font-family:Karla,sans-serif;font-weight:500;background:0;transition:all .3s}
        .btn-og:hover{background:rgba(212,175,55,.12);transform:translateY(-1px)}
        .btn-gl{color:#9b72cf;padding:.5rem 1.5rem;border-radius:9999px;font-family:Karla,sans-serif;font-weight:500;background:0;transition:all .3s}
        .btn-gl:hover{background:rgba(232,197,208,.35)}
        @keyframes silkDrop{0%{transform:translateY(-80px) scaleY(.3);opacity:0;filter:blur(8px)}40%{transform:translateY(8px) scaleY(1.08);opacity:.8;filter:blur(2px)}70%{transform:translateY(-4px) scaleY(.97);opacity:1}100%{transform:translateY(0) scaleY(1);opacity:1}}
        @keyframes shimmerGold{0%{background-position:-200% center}100%{background-position:200% center}}
        .shim-t{background:linear-gradient(90deg,#9b72cf 0%,#d4af37 25%,#fff 50%,#d4af37 75%,#9b72cf 100%);background-size:200% auto;-webkit-background-clip:text;-webkit-text-fill-color:transparent;animation:shimmerGold 3s ease-in-out infinite}
        @keyframes fadeUp{0%{transform:translateY(30px);opacity:0}100%{transform:translateY(0);opacity:1}}
        .rev{opacity:0;transform:translateY(30px);transition:all .6s ease-out}.rev.vis{opacity:1;transform:translateY(0)}
        @keyframes rippleC{0%{box-shadow:0 0 0 0 rgba(201,160,220,.4)}100%{box-shadow:0 0 0 20px rgba(201,160,220,0)}}
        @keyframes spinM{0%{transform:rotateY(0)}100%{transform:rotateY(360deg)}}
        @keyframes floatP{0%{transform:translateY(0) rotate(0) translateX(0);opacity:.7}50%{transform:translateY(-30vh) rotate(90deg) translateX(-15px);opacity:.6}100%{transform:translateY(-60vh) rotate(180deg) translateX(10px);opacity:0}}
        .pcard{transition:transform .3s,box-shadow .3s}.pcard:hover{transform:scale(1.05);box-shadow:0 12px 40px rgba(155,114,207,.25);animation:rippleC .6s ease-out}
        .eco-b{height:6px;border-radius:3px;background:linear-gradient(90deg,#e8c5d0,#c9a0dc,#9b72cf)}.eco-f{height:100%;border-radius:3px;background:linear-gradient(90deg,#d4af37,#9b72cf);transition:width .5s}
        .snap-s{scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch}.snap-i{scroll-snap-align:center}
        .cbot{background:linear-gradient(135deg,rgba(232,197,208,.5),rgba(201,160,220,.3));border-radius:16px 16px 16px 4px}
        .cusr{background:linear-gradient(135deg,rgba(155,114,207,.8),rgba(212,175,55,.6));color:#fff;border-radius:16px 16px 4px 16px}
        ::-webkit-scrollbar{width:6px;height:6px}::-webkit-scrollbar-track{background:#f8e8ee}::-webkit-scrollbar-thumb{background:#c9a0dc;border-radius:3px}
        .stch{transition:all .25s;cursor:pointer}.stch.act{background:rgba(155,114,207,.2);border-color:#9b72cf}
        .mmatch-item{transition:all .3s;cursor:pointer;border:3px solid transparent}.mmatch-item:hover{transform:translateY(-4px)}.mmatch-item.sel{border-color:#d4af37;box-shadow:0 8px 24px rgba(212,175,55,.4)}
        .trk-line{position:relative}.trk-line::before{content:'';position:absolute;top:5px;left:6px;right:6px;height:2px;background:#e8c5d0}.trk-line-done::before{background:linear-gradient(90deg,#d4af37,#9b72cf)}
        @media(prefers-reduced-motion:reduce){*,*::before,*::after{animation-duration:.01ms!important;transition-duration:.01ms!important}}
        
        .carousel-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100vh;
            z-index: 0;
            overflow: hidden;
        }
        .carousel-slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transition: opacity 1.2s ease-in-out;
            z-index: 1;
        }
        .carousel-slide.active {
            opacity: 1;
            z-index: 2;
        }
        .carousel-slide video,
        .carousel-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .carousel-overlay {
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: 3;
            pointer-events: none;
        }
        .carousel-dots {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 0.75rem;
            z-index: 10;
        }
        .carousel-dots button {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            border: 2px solid rgba(255,255,255,0.2);
            cursor: pointer;
            transition: all 0.3s;
            padding: 0;
        }
        .carousel-dots button.active {
            background: #d4af37;
            border-color: #d4af37;
            transform: scale(1.2);
        }
        .carousel-dots button:hover {
            background: rgba(255,255,255,0.6);
        }
        .carousel-arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
            background: rgba(0,0,0,0.3);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 300;
        }
        .carousel-arrow:hover {
            background: rgba(255,255,255,0.2);
            transform: translateY(-50%) scale(1.05);
        }
        .carousel-arrow.prev { left: 1.5rem; }
        .carousel-arrow.next { right: 1.5rem; }
        
        .hero-section {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            z-index: 5;
            background: transparent;
        }
        .hero-content {
            position: relative;
            z-index: 5;
            color: white;
        }
        .hero-content h1 .text-white {
            color: white !important;
        }
        .hero-content p {
            color: rgba(255,255,255,0.85) !important;
        }
        .hero-content .text-char\/70 {
            color: rgba(255,255,255,0.7) !important;
        }
        
        .navbar-dark {
            background: rgba(0,0,0,0.8) !important;
            backdrop-filter: blur(16px) !important;
            -webkit-backdrop-filter: blur(16px) !important;
            border-bottom: 1px solid rgba(255,255,255,0.06) !important;
        }
        .navbar-dark .text-char {
            color: white !important;
        }
        .navbar-dark .text-lav-deep {
            color: #c9a0dc !important;
        }
        .navbar-dark .hover\:text-lav-deep:hover {
            color: #c9a0dc !important;
        }
        .navbar-dark .text-char\/70 {
            color: rgba(255,255,255,0.7) !important;
        }

        /* Boutique Image Style - Clean & Elegant */
        .boutique-image {
            width: 100%;
            max-width: 420px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.35), 0 0 60px rgba(212,175,55,0.08);
            border: 2px solid rgba(255,255,255,0.1);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            animation: floatP 6s ease-in-out infinite;
        }
        .boutique-image:hover {
            transform: scale(1.02) translateY(-5px);
            box-shadow: 0 30px 80px rgba(0,0,0,0.4), 0 0 80px rgba(212,175,55,0.15);
        }
        .boutique-image img {
            width: 100%;
            height: 100%;
            min-height: 380px;
            max-height: 450px;
            object-fit: cover;
            display: block;
        }
        @keyframes floatP {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
    </style>
</head>

<body class="font-kar text-char min-h-screen overflow-x-hidden" x-data="sb()" x-init="init()">

    <!-- ═══ HERO CAROUSEL ═══ -->
    <div class="carousel-container" x-data="carousel()" x-init="startAutoPlay()">
        <div class="carousel-slide" :class="{ active: currentSlide === 0 }">
            <img src="https://images.unsplash.com/photo-1546213290-e1b492ab3eee?fm=jpg&q=60&w=3000&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxzZWFyY2h8MTR8fGJvdXRpcXVlfGVufDB8fDB8fHww" alt="Fashion Slide 1">
        </div>
        <div class="carousel-slide" :class="{ active: currentSlide === 1 }">
            <img src="https://oscar.pk/_next/image?url=https%3A%2F%2Foscarpos.s3.ap-southeast-1.amazonaws.com%2Foriginal_images%2FBoutique_Inventory_Management.png&w=3840&q=90" alt="Fashion Slide 2">
        </div>
        <div class="carousel-slide" :class="{ active: currentSlide === 2 }">
            <img src="https://ghazalabukhari.com/wp-content/uploads/2026/06/Custom-made-dresses-in-Islamabad-by-GB-Studio-1024x725.png" alt="Fashion Slide 3">
        </div>
        <div class="carousel-overlay"></div>
        
    
        <button class="carousel-arrow prev" @click="prev()">‹</button>
        <button class="carousel-arrow next" @click="next()">›</button>
    </div>

    <!-- NAV -->
    <nav class="fixed top-0 left-0 right-0 z-50 navbar-dark" role="navigation" aria-label="Main nav">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
            <a @click="pg='home'" class="flex items-center gap-2 cursor-pointer" aria-label="Home">
                <svg viewBox="0 0 44 44" class="w-10 h-10" fill="none"><circle cx="22" cy="22" r="20" stroke="#c9a0dc" stroke-width="1.5" fill="rgba(201,160,220,.15)"/><path d="M22 6C16 14,10 20,14 28C17 33,22 36,22 36C22 36,27 33,30 28C34 20,28 14,22 6Z" fill="#c9a0dc" opacity=".6"/><path d="M22 10C18 16,14 22,17 28C19 32,22 34,22 34C22 34,25 32,27 28C30 22,26 16,22 10Z" fill="#9b72cf" opacity=".8"/><circle cx="22" cy="22" r="3" fill="#d4af37"/><line x1="22" y1="19" x2="22" y2="25" stroke="#d4af37" stroke-width="1.2"/><line x1="19" y1="22" x2="25" y2="22" stroke="#d4af37" stroke-width="1.2"/></svg>
                <div><span class="font-cor font-bold text-lg text-white tracking-wide">Smart Boutique</span><span class="font-kar font-bold text-xs text-[#d4af37] tracking-widest ml-1">AI</span></div>
            </a>
            <div class="hidden md:flex items-center gap-5">
                <a @click="pg='home'" class="font-kar text-xs font-medium text-white/70 hover:text-white transition cursor-pointer" :class="pg==='home'?'text-[#d4af37] border-b-2 border-[#d4af37]':''">Home</a>
                <a @click="pg='coll'" class="font-kar text-xs font-medium text-white/70 hover:text-white transition cursor-pointer" :class="pg==='coll'?'text-[#d4af37] border-b-2 border-[#d4af37]':''">Collections</a>
                <a @click="pg='tryon'" class="font-kar text-xs font-medium text-white/70 hover:text-white transition cursor-pointer" :class="pg==='tryon'?'text-[#d4af37] border-b-2 border-[#d4af37]':''">AR Try-On</a>
                <a @click="pg='mixmatch'" class="font-kar text-xs font-medium text-white/70 hover:text-white transition cursor-pointer" :class="pg==='mixmatch'?'text-[#d4af37] border-b-2 border-[#d4af37]':''">Mix-Match</a>
                <a @click="pg='vendors'" class="font-kar text-xs font-medium text-white/70 hover:text-white transition cursor-pointer" :class="pg==='vendors'?'text-[#d4af37] border-b-2 border-[#d4af37]':''">Vendors</a>
                <a @click="pg='eco'" class="font-kar text-xs font-medium text-white/70 hover:text-white transition cursor-pointer" :class="pg==='eco'?'text-[#d4af37] border-b-2 border-[#d4af37]':''">Eco-Meter</a>
                <a @click="pg='prel'" class="font-kar text-xs font-medium text-white/70 hover:text-white transition cursor-pointer" :class="pg==='prel'?'text-[#d4af37] border-b-2 border-[#d4af37]':''">Pre-Loved</a>
                <a @click="pg='stl'" class="font-kar text-xs font-medium text-white/70 hover:text-white transition cursor-pointer" :class="pg==='stl'?'text-[#d4af37] border-b-2 border-[#d4af37]':''">Shop Look</a>
                <a @click="pg='abt'" class="font-kar text-xs font-medium text-white/70 hover:text-white transition cursor-pointer" :class="pg==='abt'?'text-[#d4af37] border-b-2 border-[#d4af37]':''">About</a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                <a href="{{ route('customer.orders') }}" class="relative p-2 hover:bg-white/10 rounded-full transition" aria-label="My Orders">
                    <svg class="w-5 h-5 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </a>
                @endauth

                <button @click="usr?pg='dash':sAuth=true" class="relative p-2 hover:bg-white/10 rounded-full transition" aria-label="Wishlist">
                    <svg class="w-5 h-5 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    <span x-show="wl.length" class="absolute -top-1 -right-1 w-4 h-4 bg-[#d4af37] text-white text-xs rounded-full flex items-center justify-center font-bold" x-text="wl.length"></span>
                </button>
                
                <button @click="sCart=true" class="relative p-2 hover:bg-white/10 rounded-full transition" aria-label="Cart">
                    <svg class="w-5 h-5 text-white/70" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    <span x-show="ct.length" class="absolute -top-1 -right-1 w-4 h-4 bg-[#9b72cf] text-white text-xs rounded-full flex items-center justify-center font-bold" x-text="ct.length"></span>
                </button>

                @guest
                    <a href="{{ route('login') }}" class="text-xs px-3 py-1.5 hidden md:block text-white/70 hover:text-white transition">Login</a>
                    <a href="{{ route('register') }}" class="btn-h text-xs px-3 py-1.5 hidden md:block">Register</a>
                @endguest
                @auth
                    @if(auth()->user()->role === 'admin' || auth()->user()->role === 'vendor')
                        <a href="{{ route('dashboard') }}" class="text-xs px-3 py-1.5 hidden md:block text-white/70 hover:text-white transition">Dashboard</a>
                    @endif
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs px-3 py-1.5 hidden md:block text-white/70 hover:text-white transition">Logout</button>
                    </form>
                @endauth

                <button @click="sMob=!sMob" class="md:hidden p-2 hover:bg-white/10 rounded-full" aria-label="Menu">
                    <svg class="w-5 h-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path x-show="!sMob" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/><path x-show="sMob" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </nav>

<!-- TOASTS -->
<div class="fixed top-20 right-4 z-[60] flex flex-col gap-2" aria-live="polite"><template x-for="t in tst" :key="t.id"><div x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-x-full opacity-0" x-transition:enter-end="translate-x-0 opacity-100" class="glass rounded-xl px-4 py-3 flex items-center gap-3 shadow-lg min-w-[260px]" :class="t.tp==='success'?'border-l-4 border-green-400':t.tp==='error'?'border-l-4 border-red-400':'border-l-4 border-gold'"><span class="text-sm font-medium" x-text="t.msg"></span><button @click="rmT(t.id)" class="ml-auto text-char/50 hover:text-char"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button></div></template></div>

<!-- CART DRAWER -->
<div x-show="sCart" class="fixed inset-0 z-[55]">
<div @click="sCart=false" class="absolute inset-0 bg-char/40 backdrop-blur-sm" x-transition:enter="transition ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"></div>
<div class="absolute right-0 top-0 bottom-0 w-full max-w-md bg-blush shadow-2xl flex flex-col" x-transition:enter="transition ease-out duration-350" x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0" x-transition:leave="transition ease-in duration-250" x-transition:leave-start="translate-x-0" x-transition:leave-end="translate-x-full">
<div class="flex items-center justify-between px-6 py-4 border-b border-lav-light/40"><h2 class="font-cor font-bold text-xl text-lav-deep">Your Cart</h2><button @click="sCart=false" class="p-2 hover:bg-lav-light/30 rounded-full"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button></div>
<div class="flex-1 overflow-y-auto px-6 py-4 space-y-4"><template x-for="i in ct" :key="i.ck"><div class="glass rounded-xl p-3 flex gap-3 items-center"><img :src="i.image" :alt="i.title" class="w-16 h-20 object-cover rounded-lg"><div class="flex-1 min-w-0"><p class="font-cor font-semibold text-sm truncate" x-text="i.title"></p><p class="text-xs text-char/60" x-text="'Size: '+i.size+' | Stitch: '+i.stitch"></p><div class="flex items-center gap-2 mt-1"><button @click="ctQty(i,-1)" class="w-6 h-6 rounded-full bg-lav-light/40 hover:bg-lav text-xs flex items-center justify-center">-</button><span class="text-sm font-medium" x-text="i.qty"></span><button @click="ctQty(i,1)" class="w-6 h-6 rounded-full bg-lav-light/40 hover:bg-lav text-xs flex items-center justify-center">+</button></div></div><div class="text-right"><p class="font-kar font-bold text-sm text-lav-deep" x-text="fmt(i.tp*i.qty)"></p><button @click="rmCt(i)" class="text-xs text-char/40 hover:text-red-500 mt-1">Remove</button></div></div></template>
<div x-show="ct.length===0" class="text-center py-12"><svg class="w-16 h-16 mx-auto text-lav-light mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17"/></svg><p class="font-cor text-lg text-char/50">Your cart is empty</p><button @click="sCart=false;pg='coll'" class="btn-og mt-4 text-xs">Explore Collections</button></div>
</div>
<div class="mb-4 space-y-2">
    <input type="text" x-model="checkoutForm.name" placeholder="Full Name" class="w-full px-4 py-2 rounded-lg bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm">
    <input type="text" x-model="checkoutForm.phone" placeholder="Phone Number" class="w-full px-4 py-2 rounded-lg bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm">
    <textarea x-model="checkoutForm.address" placeholder="Delivery Address" rows="2" class="w-full px-4 py-2 rounded-lg bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm"></textarea>
</div>
<div x-show="ct.length" class="px-6 py-4 border-t border-lav-light/40 space-y-3"><div class="flex justify-between font-kar"><span class="text-sm text-char/60">Subtotal</span><span class="font-bold text-lav-deep" x-text="fmt(ctTot)"></span></div><button @click="checkout()" class="btn-h w-full text-center block">Proceed to Checkout</button><p class="text-xs text-center text-char/40">Eco-friendly packaging included</p></div>
</div></div>

<!-- AUTH MODAL -->
<div x-show="sAuth" class="fixed inset-0 z-[55] flex items-center justify-center p-4">
<div @click="sAuth=false" class="absolute inset-0 bg-char/40 backdrop-blur-sm"></div>
<div class="relative glass rounded-2xl p-8 w-full max-w-md shadow-2xl" x-transition:enter="transition ease-out" x-transition:enter-start="scale-95 opacity-0" x-transition:enter-end="scale-100 opacity-100">
<button @click="sAuth=false" class="absolute top-4 right-4 p-1 hover:bg-lav-light/30 rounded-full"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
<h2 class="font-cor font-bold text-2xl text-lav-deep mb-6" x-text="am==='login'?'Welcome Back':'Create Account'"></h2>
<button @click="googSI()" class="w-full flex items-center justify-center gap-3 border border-char/15 rounded-xl py-3 hover:bg-white/50 transition mb-4"><svg class="w-5 h-5" viewBox="0 0 24 24"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08 1.92 3.28 4.74 3.28 8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg><span class="font-kar text-sm font-medium">Continue with Google</span></button>
<div class="flex items-center gap-3 mb-4"><div class="h-px bg-char/15 flex-1"></div><span class="text-xs text-char/40">or</span><div class="h-px bg-char/15 flex-1"></div></div>
<form @submit.prevent="emlSI()" class="space-y-4">
<div x-show="am==='register'"><input x-model="af.name" type="text" placeholder="Full Name" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" required></div>
<input x-model="af.email" type="email" placeholder="Email Address" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" required>
<input x-model="af.pw" type="password" placeholder="Password" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" required>
<button type="submit" class="btn-h w-full text-center" x-text="am==='login'?'Sign In':'Create Account'"></button>
</form>
<p class="text-center mt-4 text-xs text-char/50"><span x-text="am==='login'?'Need an account?':'Already have an account?'"></span><button @click="am=am==='login'?'register':'login'" class="text-lav-deep font-medium hover:underline ml-1" x-text="am==='login'?'Register':'Sign In'"></button></p>
</div></div>

<!-- CHATBOT -->
<div class="fixed bottom-4 right-4 z-[40]">
<button @click="sChat=!sChat" class="w-14 h-14 rounded-full btn-h flex items-center justify-center shadow-lg" :class="sChat?'ring-2 ring-gold':''" aria-label="AI Stylist">
<svg x-show="!sChat" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
<svg x-show="sChat" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
</button>
<div x-show="sChat" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-8 opacity-0 scale-95" x-transition:enter-end="translate-y-0 opacity-100 scale-100" class="absolute bottom-16 right-0 w-80 max-w-[calc(100vw-2rem)] glass rounded-2xl shadow-2xl flex flex-col overflow-hidden" style="height:420px">
<div class="px-4 py-3 border-b border-lav-light/40 flex items-center gap-2"><div class="w-8 h-8 rounded-full bg-gradient-to-br from-lav-deep to-gold flex items-center justify-center"><svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M10 2a8 8 0 100 16 8 8 0 000-16zM8 9a1 1 0 100-2 1 1 0 000 2zm4 0a1 1 0 100-2 1 1 0 000 2zm-3 4a3 3 0 01-3-3h6a3 3 0 01-3 3z"/></svg></div><div><p class="font-kar font-semibold text-sm text-lav-deep">AI Stylist Chatbot</p><p class="text-xs text-char/40">Fashion advice at your fingertips</p></div></div>
<div class="flex-1 overflow-y-auto px-4 py-3 space-y-3" id="cMsg"><template x-for="(m,i) in cMs" :key="i"><div class="flex" :class="m.f==='user'?'justify-end':'justify-start'"><div class="max-w-[85%] px-3 py-2 text-sm" :class="m.f==='user'?'cusr':'cbot'" x-text="m.t"></div></div></template></div>
<div class="px-4 py-2 flex gap-2 overflow-x-auto" x-show="cMs.length<=1"><template x-for="p in qPr" :key="p"><button @click="sndC(p)" class="text-xs px-3 py-1.5 rounded-full bg-lav-light/30 hover:bg-lav/20 whitespace-nowrap font-medium text-lav-deep transition" x-text="p"></button></template></div>
<div class="px-4 py-3 border-t border-lav-light/40 flex gap-2"><input x-model="cIn" @keydown.enter="sndC(cIn)" type="text" placeholder="Ask about styles..." class="flex-1 px-3 py-2 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm"><button @click="sndC(cIn)" class="w-9 h-9 rounded-xl bg-lav-deep hover:bg-lav text-white flex items-center justify-center transition"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg></button></div>
</div></div>

<!-- SIZE PREDICTOR MODAL -->
<div x-show="sSzP" x-cloak class="fixed inset-0 z-[55] flex items-center justify-center p-4">
<div @click="sSzP=false" class="absolute inset-0 bg-char/40 backdrop-blur-sm"></div>
<div class="relative glass rounded-2xl p-6 w-full max-w-md shadow-2xl" x-transition>
<button @click="sSzP=false" class="absolute top-3 right-3 p-1 hover:bg-lav-light/30 rounded-full"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg></button>
<h3 class="font-cor font-bold text-xl text-lav-deep mb-2">AI Smart Size & Measurement Predictor</h3>
<p class="text-xs text-char/50 mb-4">Enter your measurements for AI-powered size recommendation.</p>
<div class="space-y-3">
<div class="grid grid-cols-2 gap-3"><div><label class="text-xs font-medium text-char/60">Height (cm)</label><input x-model.number="szF.h" type="number" class="w-full px-3 py-2 rounded-lg bg-white/50 border border-lav-light/40 text-sm font-kar" placeholder="165"></div><div><label class="text-xs font-medium text-char/60">Weight (kg)</label><input x-model.number="szF.w" type="number" class="w-full px-3 py-2 rounded-lg bg-white/50 border border-lav-light/40 text-sm font-kar" placeholder="55"></div></div>
<div class="grid grid-cols-2 gap-3"><div><label class="text-xs font-medium text-char/60">Bust (cm)</label><input x-model.number="szF.b" type="number" class="w-full px-3 py-2 rounded-lg bg-white/50 border border-lav-light/40 text-sm font-kar" placeholder="88"></div><div><label class="text-xs font-medium text-char/60">Waist (cm)</label><input x-model.number="szF.wa" type="number" class="w-full px-3 py-2 rounded-lg bg-white/50 border border-lav-light/40 text-sm font-kar" placeholder="72"></div></div>
<button @click="predSz()" class="btn-h w-full text-center mt-2">Predict My Size</button>
<div x-show="pSz" class="glass rounded-xl p-4 text-center mt-3" x-transition><p class="font-cor font-bold text-lg text-lav-deep" x-text="'Recommended Size: '+pSz"></p><p class="text-xs text-char/50 mt-1" x-text="szR"></p></div>
</div></div></div>

<!-- ═══ MAIN CONTENT ═══ -->
<main class="relative z-10 pt-16">

<!-- ===== HOME PAGE ===== -->
<section x-show="pg==='home'" x-transition class="hero-section">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 relative z-10 hero-content">
<div class="grid lg:grid-cols-2 gap-8 items-center">
<div class="text-center lg:text-left order-2 lg:order-1">
<h1 class="font-cor font-bold leading-tight mb-6" style="font-size:clamp(2.5rem,8vw,5rem)">
<span class="inline-block text-white" style="animation:silkDrop 1.2s cubic-bezier(.23,1,.32,1) .1s both">Smart</span>
<span class="inline-block shim-t" style="animation:silkDrop 1.2s cubic-bezier(.23,1,.32,1) .3s both,shimmerGold 3s ease-in-out 1.5s infinite">Boutique</span>
<span class="inline-block text-[#d4af37]" style="animation:silkDrop 1.2s cubic-bezier(.23,1,.32,1) .5s both;font-size:clamp(1.5rem,5vw,3rem)">AI</span>
</h1>
<p class="font-kar text-lg sm:text-xl text-white/80 mb-8 max-w-lg mx-auto lg:mx-0" style="animation:fadeUp .6s ease-out .8s both">Where intelligent fashion meets sustainable elegance. AI-powered styling, virtual try-ons, and custom stitching.</p>
<div class="flex flex-wrap gap-4 justify-center lg:justify-start" style="animation:fadeUp .6s ease-out 1s both"><button @click="pg='coll'" class="btn-h">Explore Collections</button><button @click="pg='tryon'" class="btn-og" style="border-color:rgba(255,255,255,0.4); color:#fff;">AR Virtual Try-On</button></div>
<div class="mt-10 flex gap-8 justify-center lg:justify-start" style="animation:fadeUp .6s ease-out 1.2s both"><div><span class="font-cor font-bold text-2xl text-white">12K+</span><p class="text-xs text-white/60 mt-1">Happy Clients</p></div><div><span class="font-cor font-bold text-2xl text-[#d4af37]">98%</span><p class="text-xs text-white/60 mt-1">Satisfaction</p></div><div><span class="font-cor font-bold text-2xl text-white">500+</span><p class="text-xs text-white/60 mt-1">Styles</p></div></div>
</div>

<!-- ===== RIGHT SIDE - BOUTIQUE FASHION IMAGE ===== -->
<div class="order-1 lg:order-2 flex justify-center items-center">
<div class="boutique-image">
    <img src="https://www.nameerabyfarooq.com/cdn/shop/files/ZincRedKameezLehengaforPakistaniBridalDresses_1080x.jpg?v=1683300571" alt="Boutique Fashion" loading="lazy">
</div>
</div>

</div></div>
</section>

<!-- ===== FEATURES (Only on Home) ===== -->
<div x-show="pg==='home'" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
<div class="text-center mb-12 rev"><h2 class="font-cor font-bold text-3xl sm:text-4xl text-lav-deep mb-3">9 Intelligent Fashion Features</h2><p class="font-kar text-char/60">Every tool you need for sustainable, personalized fashion.</p></div>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">

<div class="glass rounded-2xl p-5 text-center rev hover:shadow-lg transition cursor-pointer group" @click="pg='prel'"><div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gradient-to-br from-green-400 to-lav flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2A8.003 8.003 0 019 14.999"/></svg></div><h3 class="font-cor font-semibold mb-1">Pre-Loved Boutique Hub</h3><p class="text-xs text-char/50">Resell & buy sustainable fashion</p></div>

<div class="glass rounded-2xl p-5 text-center rev hover:shadow-lg transition cursor-pointer group" @click="pg='tryon'"><div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gradient-to-br from-lav to-gold flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg></div><h3 class="font-cor font-semibold mb-1">AR Virtual Dressing Room</h3><p class="text-xs text-char/50">See products on your body via AR</p></div>

<div class="glass rounded-2xl p-5 text-center rev hover:shadow-lg transition cursor-pointer group" @click="pg='mixmatch'"><div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gradient-to-br from-gold-dk to-lav-deep flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg></div><h3 class="font-cor font-semibold mb-1">Virtual Mix-and-Match Closet</h3><p class="text-xs text-char/50">Combine items to create outfits</p></div>

<div class="glass rounded-2xl p-5 text-center rev hover:shadow-lg transition cursor-pointer group" @click="pg='vendors'"><div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gradient-to-br from-lav-deep to-blush flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div><h3 class="font-cor font-semibold mb-1">Multi-Vendor Boutique Space</h3><p class="text-xs text-char/50">Discover verified artisan sellers</p></div>

<div class="glass rounded-2xl p-5 text-center rev hover:shadow-lg transition cursor-pointer group" @click="pg='dash'"><div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gradient-to-br from-lav-light to-lav-deep flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg></div><h3 class="font-cor font-semibold mb-1">Live Order Status Tracker</h3><p class="text-xs text-char/50">Step-by-step real-time tracking</p></div>

<div class="glass rounded-2xl p-5 text-center rev hover:shadow-lg transition cursor-pointer group" @click="pg='eco'"><div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gradient-to-br from-green-500 to-gold flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.457m12-9.91V9a2 2 0 00-2-2h-2m-4 0V5a2 2 0 00-2-2H9m0 8h.01M5 21h14a2 2 0 002-2v-5a2 2 0 00-2-2H5a2 2 0 00-2 2v5a2 2 0 002 2z"/></svg></div><h3 class="font-cor font-semibold mb-1">Sustainable Fashion Eco-Meter</h3><p class="text-xs text-char/50">Track your environmental impact</p></div>

<div class="glass rounded-2xl p-5 text-center rev hover:shadow-lg transition cursor-pointer group" @click="pg='stl'"><div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gradient-to-br from-lav to-gold-dk flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div><h3 class="font-cor font-semibold mb-1">Social Media Shop the Look</h3><p class="text-xs text-char/50">Instagram-style outfit feed</p></div>

<div class="glass rounded-2xl p-5 text-center rev hover:shadow-lg transition cursor-pointer group" @click="sSzP=true"><div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gradient-to-br from-lav-deep to-lav-light flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 0h.01M9 17h6m0-3V7M9 7v10a2 2 0 002 2h4a2 2 0 002-2V7a2 2 0 00-2-2h-4a2 2 0 00-2 2z"/></svg></div><h3 class="font-cor font-semibold mb-1">AI Size & Measurement Predictor</h3><p class="text-xs text-char/50">AI-powered perfect fit</p></div>

<div class="glass rounded-2xl p-5 text-center rev hover:shadow-lg transition cursor-pointer group" @click="sChat=true"><div class="w-12 h-12 mx-auto mb-3 rounded-full bg-gradient-to-br from-gold to-lav-deep flex items-center justify-center"><svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg></div><h3 class="font-cor font-semibold mb-1">AI Stylist Chatbot</h3><p class="text-xs text-char/50">Personalized fashion advice</p></div>

</div></div>

<!-- ===== FEATURED COLLECTIONS (Only on Home) ===== -->
<div x-show="pg==='home'" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
<div class="text-center mb-12 rev"><h2 class="font-cor font-bold text-3xl sm:text-4xl text-lav-deep mb-3">Featured Collections</h2><p class="font-kar text-char/60 max-w-md mx-auto">Curated by our AI stylist — sustainable, elegant, uniquely you.</p></div>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"><template x-for="p in prods.slice(0,6)" :key="p.id"><div class="pcard glass rounded-2xl overflow-hidden cursor-pointer rev" @click="vProd(p)"><div class="relative overflow-hidden"><img :src="p.image" :alt="p.title" class="w-full h-56 object-cover transition-transform duration-500 hover:scale-110"><div class="absolute top-3 right-3 glass rounded-full px-2 py-1 flex items-center gap-1"><svg class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg><span class="text-xs font-bold text-green-600" x-text="p.eco+'/10'"></span></div><button @click.stop="togWL(p)" class="absolute top-3 left-3 w-8 h-8 glass rounded-full flex items-center justify-center hover:bg-white/60 transition"><svg class="w-4 h-4 transition-colors" :class="inWL(p.id)?'text-red-500 fill-red-500':'text-char/50'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg></button></div><div class="p-4"><h3 class="font-cor font-semibold text-lg truncate" x-text="p.title"></h3><p class="text-xs text-char/50 mb-3 line-clamp-2" x-text="p.desc"></p><div class="eco-b mb-3"><div class="eco-f" :style="'width:'+p.eco*10+'%'"></div></div><div class="flex items-center justify-between"><span class="font-kar font-bold text-lav-deep" x-text="fmt(p.price)"></span><button @click.stop="qAdd(p)" class="btn-gl text-xs px-3 py-1">Add to Cart</button></div></div></div></template></div>
</div>

<!-- ===== COLLECTIONS PAGE ===== -->
<section x-show="pg==='coll'" x-transition>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="text-center mb-10"><h1 class="font-cor font-bold text-4xl text-lav-deep mb-3">All Collections</h1><p class="font-kar text-char/60">Browse our curated selection.</p></div>
<div class="glass rounded-2xl p-4 mb-8 flex flex-wrap gap-4 items-center">
<label class="font-kar text-sm font-medium text-char/70">Category:</label>
<div class="flex gap-2"><template x-for="c in cats" :key="c"><button @click="flt.cat=c" class="text-xs px-3 py-1.5 rounded-full transition font-medium" :class="flt.cat===c?'bg-lav-deep text-white':'bg-lav-light/30 text-char/60 hover:bg-lav/20'" x-text="c==='all'?'All':c.charAt(0).toUpperCase()+c.slice(1)"></button></template></div>
<div class="h-6 w-px bg-char/15 hidden sm:block"></div>
<label class="font-kar text-sm font-medium text-char/70">Eco:</label><input x-model.number="flt.eco" type="range" min="0" max="10" class="w-20 accent-lav-deep"><span class="text-xs text-lav-deep font-bold" x-text="flt.eco+'+'"></span>
<div class="h-6 w-px bg-char/15 hidden sm:block"></div>
<label class="font-kar text-sm font-medium text-char/70">Sort:</label>
<select x-model="flt.srt" class="text-xs px-2 py-1.5 rounded-lg bg-white/50 border border-lav-light/40 font-kar"><option value="def">Featured</option><option value="pl">Price: Low</option><option value="ph">Price: High</option><option value="eco">Highest Eco</option></select>
</div>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"><template x-for="p in fProds" :key="p.id"><div class="pcard glass rounded-2xl overflow-hidden cursor-pointer rev" @click="vProd(p)"><div class="relative overflow-hidden"><img :src="p.image" :alt="p.title" class="w-full h-56 object-cover transition-transform duration-500 hover:scale-110"><div class="absolute top-3 right-3 glass rounded-full px-2 py-1 flex items-center gap-1"><svg class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg><span class="text-xs font-bold text-green-600" x-text="p.eco+'/10'"></span></div><button @click.stop="togWL(p)" class="absolute top-3 left-3 w-8 h-8 glass rounded-full flex items-center justify-center"><svg class="w-4 h-4" :class="inWL(p.id)?'text-red-500 fill-red-500':'text-char/50'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg></button></div><div class="p-4"><h3 class="font-cor font-semibold text-lg truncate" x-text="p.title"></h3><p class="text-xs text-char/50 mb-2 line-clamp-2" x-text="p.desc"></p><div class="eco-b mb-2"><div class="eco-f" :style="'width:'+p.eco*10+'%'"></div></div><div class="flex items-center justify-between"><span class="font-kar font-bold text-lav-deep" x-text="fmt(p.price)"></span><button @click.stop="qAdd(p)" class="btn-gl text-xs px-3 py-1">Add to Cart</button></div></div></div></template></div>
</div></section>

<!-- ===== PRODUCT DETAIL PAGE ===== -->
<section x-show="pg==='prod'" x-transition>
<template x-if="sProd">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<button @click="pg='coll'" class="btn-gl text-xs mb-6 inline-flex items-center gap-1"><svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>Back</button>
<div class="grid lg:grid-cols-2 gap-10">
<div class="space-y-4"><div class="glass rounded-2xl overflow-hidden"><img :src="sProd.imgs[0]||sProd.image" :alt="sProd.title" class="w-full h-[400px] sm:h-[500px] object-cover" id="mImg"></div><div class="flex gap-3"><template x-for="(im,i) in sProd.imgs" :key="i"><button @click="document.getElementById('mImg').src=im" class="w-20 h-24 rounded-lg overflow-hidden border-2 border-transparent hover:border-lav-deep transition"><img :src="im" :alt="'Thumb '+i" class="w-full h-full object-cover"></button></template></div></div>
<div>
<h1 class="font-cor font-bold text-3xl sm:text-4xl text-char mb-2" x-text="sProd.title"></h1>
<div class="flex items-center gap-3 mb-4"><svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg><span class="font-kar font-bold text-sm text-green-600" x-text="sProd.eco+'/10 Eco Score'"></span><div class="eco-b w-24"><div class="eco-f" :style="'width:'+sProd.eco*10+'%'"></div></div></div>
<p class="font-kar text-char/60 mb-6 leading-relaxed" x-text="sProd.desc"></p>
<div class="mb-6"><span class="font-kar font-bold text-2xl text-lav-deep" x-text="fmt(calcP)"></span><span x-show="stA>0" class="text-xs text-char/40 ml-2" x-text="'(base '+fmt(sProd.price)+' + stitch '+fmt(stA)+')'"></span></div>
<div class="mb-6"><label class="font-kar text-sm font-medium text-char/70 mb-2 block">Size:</label><div class="flex gap-2"><template x-for="s in ['XS','S','M','L','XL','XXL']" :key="s"><button @click="selSz=s" class="w-10 h-10 rounded-lg border-2 font-kar text-sm font-medium transition flex items-center justify-center" :class="selSz===s?'border-lav-deep bg-lav-deep text-white':'border-lav-light/40 bg-white/30 text-char/60 hover:border-lav'" x-text="s"></button></template></div><button @click="sSzP=true" class="btn-gl text-xs mt-3 inline-flex items-center gap-1"><svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 0h.01M9 17h6m0-3V7"/></svg>AI Size Predictor</button></div>
<div class="mb-6"><label class="font-kar text-sm font-medium text-char/70 mb-2 block">Stitch Option:</label><div class="flex gap-3"><template x-for="o in pStch(sProd.stch)" :key="o.tp"><button @click="selSt=o.tp;stA=o.pr" class="stch glass rounded-xl px-4 py-3 text-center border-2 border-transparent" :class="selSt===o.tp?'act border-lav-deep':'border-lav-light/30'"><p class="font-kar font-semibold text-sm" x-text="o.tp.charAt(0).toUpperCase()+o.tp.slice(1)"></p><p class="text-xs mt-1" :class="o.pr===0?'text-green-500':'text-char/50'" x-text="o.pr===0?'Included':'+'+fmt(o.pr)"></p></button></template></div></div>
<div class="flex gap-4 mb-6"><button @click="addCt(sProd)" class="btn-h flex-1 text-center">Add to Cart</button><button @click="togWL(sProd)" class="btn-og px-4 py-3"><svg class="w-5 h-5" :class="inWL(sProd.id)?'fill-red-500 text-red-500':''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg></button></div>
<button @click="pg='tryon';trPid=sProd.id" class="w-full glass-dk rounded-xl py-4 text-center flex items-center justify-center gap-3 hover:shadow-lg transition cursor-pointer group"><svg class="w-6 h-6 text-gold group-hover:scale-110 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg><span class="font-kar font-semibold text-white">AR Virtual Dressing Room</span></button>
<div class="mt-6 glass rounded-xl p-4 flex items-center gap-3"><div class="w-10 h-10 rounded-full bg-gradient-to-br from-lav to-gold flex items-center justify-center text-white font-bold text-sm" x-text="gVen(sProd.vid)?.name?.charAt(0)||'V'"></div><div><p class="font-kar font-semibold text-sm" x-text="gVen(sProd.vid)?.name||'Verified Vendor'"></p><p class="text-xs text-char/40">Verified Sustainable Seller</p></div></div>
</div></div>
</div></template>
</section>

<!-- ===== AR VIRTUAL DRESSING ROOM ===== -->
<section x-show="pg==='tryon'" x-transition>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="text-center mb-10"><h1 class="font-cor font-bold text-4xl text-lav-deep mb-3">AR Virtual Dressing Room</h1><p class="font-kar text-char/60">Upload your photo and see how products look on you via AR simulation.</p></div>
<div class="grid md:grid-cols-2 gap-8">
<div class="glass rounded-2xl p-6"><h3 class="font-cor font-semibold text-lg mb-4">Step 1: Upload Your Photo</h3>
<div class="relative border-2 border-dashed border-lav-light/40 rounded-xl h-64 flex items-center justify-center cursor-pointer hover:border-lav-deep transition group" @click="$refs.si.click()" @dragover.prevent @dragleave.prevent @drop.prevent="hDrop($event)">
<input x-ref="si" type="file" accept="image/*" class="hidden" @change="hUp($event)">
<template x-if="!trSlf"><div class="text-center"><svg class="w-12 h-12 mx-auto text-lav-light mb-3 group-hover:text-lav-deep transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg><p class="font-kar text-sm text-char/50">Drop selfie or click to upload</p></div></template>
<template x-if="trSlf"><img :src="trSlf" alt="Selfie" class="w-full h-full object-cover rounded-xl"></template>
</div></div>
<div class="glass rounded-2xl p-6"><h3 class="font-cor font-semibold text-lg mb-4">Step 2: Select Product</h3>
<div class="grid grid-cols-2 gap-3 mb-6 max-h-48 overflow-y-auto"><template x-for="p in prods" :key="p.id"><button @click="trPid=p.id" class="rounded-lg overflow-hidden border-2 transition" :class="trPid===p.id?'border-gold shadow-md':'border-transparent hover:border-lav-light/40'"><img :src="p.image" :alt="p.title" class="w-full h-20 object-cover"><p class="text-xs font-medium p-1 truncate" x-text="p.title"></p></button></template></div>
<button @click="genTry()" class="btn-h w-full text-center" :class="(!trSlf||!trPid)?'opacity-50 cursor-not-allowed':''">Generate AR Try-On</button>
<div x-show="trProc" class="mt-4 text-center"><div class="w-8 h-8 mx-auto rounded-full border-2 border-lav-deep border-t-transparent animate-spin"></div><p class="text-xs text-char/50 mt-2">AR is dressing you up...</p></div>
</div></div>
<div x-show="trRes&&!trProc" class="mt-10 glass rounded-2xl p-6" x-transition>
<h3 class="font-cor font-semibold text-xl text-center mb-6">Your AR Result</h3>
<div class="flex justify-center gap-6">
<div class="text-center"><img :src="trSlf" alt="Original" class="w-48 h-64 object-cover rounded-xl border border-lav-light/40"><p class="text-xs text-char/50 mt-2">Original</p></div>
<div class="text-center"><div class="w-48 h-64 rounded-xl border-2 border-gold overflow-hidden relative"><img :src="trRes" alt="Result" class="w-full h-full object-cover"><div class="absolute inset-0 bg-gradient-to-t from-lav-deep/20 to-transparent"></div></div><p class="text-xs text-gold mt-2 font-medium">AR Styled Result</p></div>
</div>
<div class="flex justify-center gap-4 mt-6"><button @click="svTr()" class="btn-og text-xs">Save to Gallery</button><button @click="qAdd(gProd(trPid))" class="btn-h text-xs" x-show="trPid">Add to Cart</button></div>
</div></div></section>

<!-- ===== VIRTUAL MIX-AND-MATCH CLOSET ===== -->
<section x-show="pg==='mixmatch'" x-transition>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="text-center mb-10"><h1 class="font-cor font-bold text-4xl text-lav-deep mb-3">Virtual Mix-and-Match Closet</h1><p class="font-kar text-char/60">Select a top, bottom, and accessory to create your perfect outfit combination.</p></div>
<div class="grid md:grid-cols-3 gap-6 mb-8">
<div><h3 class="font-cor font-semibold text-lg mb-3 text-center">Select Top</h3>
<div class="space-y-3 max-h-[320px] overflow-y-auto"><template x-for="p in prods.filter(x=>x.cat==='kurta'||x.cat==='saree'||x.cat==='ensemble')" :key="p.id"><div @click="mmTop=p" class="mmatch-item glass rounded-xl p-3 flex gap-3 items-center" :class="mmTop?.id===p.id?'sel':''"><img :src="p.image" :alt="p.title" class="w-14 h-18 object-cover rounded-lg"><div class="flex-1 min-w-0"><p class="font-cor font-semibold text-sm truncate" x-text="p.title"></p><p class="text-xs text-char/50" x-text="fmt(p.price)"></p></div></div></template></div></div>
<div><h3 class="font-cor font-semibold text-lg mb-3 text-center">Select Bottom</h3>
<div class="space-y-3 max-h-[320px] overflow-y-auto"><template x-for="p in prods.filter(x=>x.cat==='dress'||x.cat==='ensemble')" :key="'b'+p.id"><div @click="mmBot=p" class="mmatch-item glass rounded-xl p-3 flex gap-3 items-center" :class="mmBot?.id===p.id?'sel':''"><img :src="p.image" :alt="p.title" class="w-14 h-18 object-cover rounded-lg"><div class="flex-1 min-w-0"><p class="font-cor font-semibold text-sm truncate" x-text="p.title"></p><p class="text-xs text-char/50" x-text="fmt(p.price)"></p></div></div></template></div></div>
<div><h3 class="font-cor font-semibold text-lg mb-3 text-center">Select Accessory</h3>
<div class="space-y-3 max-h-[320px] overflow-y-auto"><template x-for="p in prods.filter(x=>x.cat==='accessory')" :key="'a'+p.id"><div @click="mmAcc=p" class="mmatch-item glass rounded-xl p-3 flex gap-3 items-center" :class="mmAcc?.id===p.id?'sel':''"><img :src="p.image" :alt="p.title" class="w-14 h-18 object-cover rounded-lg"><div class="flex-1 min-w-0"><p class="font-cor font-semibold text-sm truncate" x-text="p.title"></p><p class="text-xs text-char/50" x-text="fmt(p.price)"></p></div></div></template></div></div>
</div>
<div x-show="mmTop||mmBot||mmAcc" class="glass rounded-2xl p-6 rev">
<h3 class="font-cor font-semibold text-xl text-center mb-6">Your Combined Outfit</h3>
<div class="flex justify-center gap-4 mb-6">
<div x-show="mmTop" class="text-center"><img :src="mmTop?.image" :alt="mmTop?.title" class="w-32 h-40 object-cover rounded-xl border-2 border-lav-deep"><p class="font-cor text-sm mt-2" x-text="mmTop?.title"></p></div>
<div x-show="mmBot" class="text-center"><img :src="mmBot?.image" :alt="mmBot?.title" class="w-32 h-40 object-cover rounded-xl border-2 border-gold"><p class="font-cor text-sm mt-2" x-text="mmBot?.title"></p></div>
<div x-show="mmAcc" class="text-center"><img :src="mmAcc?.image" :alt="mmAcc?.title" class="w-32 h-40 object-cover rounded-xl border-2 border-lav"><p class="font-cor text-sm mt-2" x-text="mmAcc?.title"></p></div>
</div>
<div class="text-center"><p class="font-kar font-bold text-xl text-lav-deep mb-4" x-text="'Total: '+fmt(mmTot)"></p><p class="text-xs text-char/50 mb-4" x-text="'Combined Eco Score: '+mmEco+'/10'"></p><div class="eco-b w-40 mx-auto mb-4"><div class="eco-f" :style="'width:'+mmEco*10+'%'"></div></div><button @click="mmAddAll()" class="btn-h">Add Outfit to Cart</button></div>
</div></div></section>

<!-- ===== MULTI-VENDOR BOUTIQUE SPACE ===== -->
<section x-show="pg==='vendors'" x-transition>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="text-center mb-10"><h1 class="font-cor font-bold text-4xl text-lav-deep mb-3">Multi-Vendor Boutique Space</h1><p class="font-kar text-char/60">Discover verified artisan sellers crafting sustainable fashion.</p></div>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"><template x-for="v in vens" :key="v.id"><div class="glass rounded-2xl p-6 rev hover:shadow-lg transition">
<div class="flex items-center gap-4 mb-4"><div class="w-12 h-12 rounded-full bg-gradient-to-br from-lav-deep to-gold flex items-center justify-center text-white font-cor font-bold text-xl" x-text="v.name.charAt(0)"></div><div><h3 class="font-cor font-semibold text-lg" x-text="v.name"></h3><p class="text-xs text-char/50" x-text="v.loc+' · Verified Seller'"></p></div></div>
<div class="flex items-center gap-2 mb-3"><svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg><span class="text-xs font-medium text-green-600">Sustainability Verified</span></div>
<div class="grid grid-cols-2 gap-2 mb-4"><template x-for="p in prods.filter(x=>x.vid===v.id).slice(0,4)" :key="p.id"><div class="rounded-lg overflow-hidden cursor-pointer" @click="vProd(p)"><img :src="p.image" :alt="p.title" class="w-full h-24 object-cover"><p class="text-xs p-1 truncate font-medium" x-text="p.title"></p></div></template></div>
<p class="text-xs text-char/40" x-text="prods.filter(x=>x.vid===v.id).length+' products available'"></p>
</div></template></div>
</div></section>

<!-- ===== SUSTAINABLE FASHION ECO-METER ===== -->
<section x-show="pg==='eco'" x-transition>
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="text-center mb-10"><h1 class="font-cor font-bold text-4xl text-lav-deep mb-3">Sustainable Fashion Eco-Meter</h1><p class="font-kar text-char/60">Track your environmental impact and explore our sustainability metrics.</p></div>
<div class="glass rounded-2xl p-8 mb-8 rev">
<h2 class="font-cor font-bold text-2xl mb-6">Overall Eco Score Distribution</h2>
<div class="space-y-4"><template x-for="sc in [{l:'10/10 — Zero Impact',c:prods.filter(p=>p.eco===10).length,w:'100%',cl:'#22c55e'},,{l:'9/10 — Excellent',c:prods.filter(p=>p.eco===9).length,w:'90%',cl:'#4ade80'},,{l:'8/10 — Very Good',c:prods.filter(p=>p.eco===8).length,w:'80%',cl:'#86efac'},,{l:'7/10 — Good',c:prods.filter(p=>p.eco===7).length,w:'70%',cl:'#d4af37'},,{l:'6/10 — Moderate',c:prods.filter(p=>p.eco===6).length,w:'60%',cl:'#c9a0dc'}]" :key="sc.l"><div class="flex items-center gap-4"><span class="font-kar text-xs font-medium w-36 text-right" x-text="sc.l"></span><div class="flex-1 h-8 rounded-lg bg-lav-light/20 overflow-hidden"><div class="h-full rounded-lg transition-all duration-500 flex items-center px-3" :style="'width:'+sc.w+';background:linear-gradient(90deg,'+sc.cl+',#9b72cf)'"><span class="font-kar text-xs font-bold text-white" x-text="sc.c+' products'"></span></div></div></div></template></div>
</div>
<div class="grid sm:grid-cols-3 gap-6 mb-8">
<div class="glass rounded-2xl p-6 text-center rev"><span class="font-cor font-bold text-3xl text-green-600" x-text="Math.round(prods.reduce((s,p)=>s+p.eco,0)/prods.length*10)/10"></span><p class="font-kar text-sm text-char/50 mt-2">Avg Eco Score</p></div>
<div class="glass rounded-2xl p-6 text-center rev"><span class="font-cor font-bold text-3xl text-gold" x-text="prods.filter(p=>p.eco>=9).length"></span><p class="font-kar text-sm text-char/50 mt-2">Top Eco Products</p></div>
<div class="glass rounded-2xl p-6 text-center rev"><span class="font-cor font-bold text-3xl text-lav-deep">85%</span><p class="font-kar text-sm text-char/50 mt-2">Natural Fabrics</p></div>
</div>
<div class="glass rounded-2xl p-8 rev">
<h2 class="font-cor font-bold text-2xl mb-4">Your Shopping Impact</h2>
<p class="font-kar text-char/70 mb-4">Based on items in your cart:</p>
<div x-show="ct.length===0" class="text-center py-8"><p class="font-cor text-lg text-char/40">Add items to your cart to see your eco impact</p><button @click="pg='coll'" class="btn-og mt-4 text-xs">Browse Collections</button></div>
<div x-show="ct.length>0"><div class="flex items-center gap-4 mb-4"><span class="font-kar font-semibold">Cart Eco Average:</span><div class="eco-b w-48"><div class="eco-f" :style="'width:'+Math.round(ct.reduce((s,i)=>{const p=gProd(i.id);return s+(p?p.eco:0)},0)/ct.length*10)+'%'"></div></div><span class="font-kar font-bold text-lav-deep" x-text="Math.round(ct.reduce((s,i)=>{const p=gProd(i.id);return s+(p?p.eco:0)},0)/ct.length*10)/10+'/10'"></span></div><div class="grid grid-cols-2 gap-4"><div class="rounded-xl bg-green-50/50 p-4 text-center"><svg class="w-8 h-8 mx-auto text-green-500 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.457"/></svg><p class="font-kar text-xs font-medium text-green-700">Estimated CO₂ Saved</p><p class="font-cor font-bold text-lg text-green-600" x-text="'~'+ct.length*2.3+'kg'"></p></div><div class="rounded-xl bg-lav-light/20 p-4 text-center"><svg class="w-8 h-8 mx-auto text-lav-deep mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9"/></svg><p class="font-kar text-xs font-medium text-lav-deep">Water Saved</p><p class="font-cor font-bold text-lg text-lav-deep" x-text="'~'+ct.length*120+'L'"></p></div></div></div>
</div></div></section>

<!-- ===== LOOKBOOK ===== -->
<section x-show="pg==='look'" x-transition>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="text-center mb-10"><h1 class="font-cor font-bold text-4xl text-lav-deep mb-3">Lookbook</h1><p class="font-kar text-char/60">Swipe through editorial collections.</p></div>
<div class="snap-s flex gap-6 overflow-x-auto pb-6 px-4" style="scroll-padding:2rem"><template x-for="(l,i) in lbk" :key="i"><div class="snap-i flex-shrink-0 w-80 sm:w-96 glass rounded-2xl overflow-hidden rev"><img :src="l.img" :alt="l.t" class="w-full h-96 object-cover"><div class="p-5"><h3 class="font-cor font-bold text-xl mb-2" x-text="l.t"></h3><p class="font-kar text-sm text-char/60 mb-4" x-text="l.d"></p><div class="flex gap-2"><template x-for="pid in l.prods" :key="pid"><button @click="vProd(gProd(pid))" class="text-xs px-3 py-1.5 rounded-full bg-lav-light/30 hover:bg-lav-deep hover:text-white text-lav-deep transition font-medium" x-text="gProd(pid)?.title?.split(' ').slice(0,2).join(' ')||'View'"></button></template></div></div></div></template></div>
</div></section>

<!-- ===== SOCIAL MEDIA SHOP THE LOOK ===== -->
<section x-show="pg==='stl'" x-transition>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="text-center mb-10"><h1 class="font-cor font-bold text-4xl text-lav-deep mb-3">Social Media 'Shop the Look' Feed</h1><p class="font-kar text-char/60">Instagram-style outfit inspiration. Tap products to shop the full look.</p></div>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6"><template x-for="po in stl" :key="po.id"><div class="glass rounded-2xl overflow-hidden rev"><div class="relative"><img :src="po.img" :alt="po.cap" class="w-full h-64 object-cover"><div class="absolute bottom-3 left-3 glass rounded-lg px-2 py-1"><svg class="w-3 h-3 text-red-500 inline mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 015.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z"/></svg><span class="text-xs font-bold" x-text="Math.floor(Math.random()*200+50)+' likes'"></span></div></div><div class="p-4"><p class="font-kar text-sm text-char/70 mb-3" x-text="po.cap"></p><div class="flex gap-2 mb-4"><template x-for="pid in po.tp" :key="pid"><button @click="vProd(gProd(pid))" class="text-xs px-3 py-1.5 rounded-full bg-lav-light/30 hover:bg-lav-deep hover:text-white text-lav-deep transition font-medium cursor-pointer" x-text="gProd(pid)?.title?.split(' ').slice(0,2).join(' ')||'View'"></button></template></div><button @click="po.tp.forEach(pid=>qAdd(gProd(pid)))" class="btn-h text-xs w-full text-center">Shop Full Look</button></div></div></template></div>
</div></section>

<!-- ===== ABOUT ===== -->
<section x-show="pg==='abt'" x-transition>
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="text-center mb-12"><h1 class="font-cor font-bold text-4xl text-lav-deep mb-3">About Smart Boutique AI</h1><p class="font-kar text-char/60 max-w-md mx-auto">Fashion that understands you. Sustainability that matters.</p></div>
<div class="glass rounded-2xl p-8 mb-8 rev"><h2 class="font-cor font-bold text-2xl mb-4">Our Vision</h2><p class="font-kar text-char/70 leading-relaxed">Smart Boutique AI was born from the belief that every woman deserves fashion tailored not just to her body, but to her lifestyle, values, and aspirations. We combine cutting-edge AI with South Asian craftsmanship for a deeply personal, sustainably conscious experience.</p></div>
<div class="glass rounded-2xl p-8 mb-8 rev"><h2 class="font-cor font-bold text-2xl mb-4">Sustainability Promise</h2><p class="font-kar text-char/70 leading-relaxed mb-4">Every product carries an Eco Score — our transparent environmental metric. We prioritize natural fabrics, ethical production, and minimal waste through our Pre-Loved Hub.</p><div class="grid sm:grid-cols-3 gap-4"><div class="text-center p-4 rounded-xl bg-lav-light/20"><span class="font-cor font-bold text-2xl text-green-600">85%</span><p class="text-xs text-char/50 mt-1">Natural Fabrics</p></div><div class="text-center p-4 rounded-xl bg-lav-light/20"><span class="font-cor font-bold text-2xl text-gold">Zero</span><p class="text-xs text-char/50 mt-1">Fast Fashion Waste</p></div><div class="text-center p-4 rounded-xl bg-lav-light/20"><span class="font-cor font-bold text-2xl text-lav-deep">100%</span><p class="text-xs text-char/50 mt-1">Ethical Sourcing</p></div></div></div>
</div></section>

<!-- ===== DASHBOARD ===== -->
<section x-show="pg==='dash'" x-transition>
<div x-show="!usr" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
<div class="text-center"><div class="glass rounded-2xl p-12 max-w-md mx-auto">
<div class="w-20 h-20 mx-auto mb-6 rounded-full bg-gradient-to-br from-lav-deep to-gold flex items-center justify-center"><svg class="w-10 h-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
<h2 class="font-cor font-bold text-2xl text-lav-deep mb-3">Sign In to Access Dashboard</h2><p class="font-kar text-sm text-char/60 mb-6">Your orders, wishlist, try-on gallery, and pre-loved listings are all here.</p>
<button @click="sAuth=true" class="btn-h">Sign In Now</button>
</div></div>
</div>
<div x-show="usr" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="mb-10 flex items-center gap-4">
<div class="w-14 h-14 rounded-full bg-gradient-to-br from-lav-deep to-gold flex items-center justify-center text-white font-cor font-bold text-xl" x-text="usr.name.charAt(0)"></div>
<div><h1 class="font-cor font-bold text-3xl sm:text-4xl text-lav-deep mb-1" x-text="'Welcome, ' + (usr?.name || 'Guest')"></h1><p class="font-kar text-char/60 text-sm" x-text="usr.email"></p></div>
<button @click="usr=null;addToast('Signed out','info');pg='home'" class="ml-auto btn-og text-xs">Sign Out</button>
</div>
<div class="flex gap-2 mb-8 overflow-x-auto"><template x-for="t in dTabs" :key="t.k"><button @click="dTab=t.k" class="text-sm px-4 py-2 rounded-full font-medium transition whitespace-nowrap" :class="dTab===t.k?'bg-lav-deep text-white':'bg-lav-light/30 text-char/60'" x-text="t.l"></button></template></div>

<div x-show="dTab==='orders'" class="space-y-6"><template x-for="o in ords" :key="o.id"><div class="glass rounded-2xl p-6">
<div class="flex items-center justify-between mb-4"><div><span class="font-kar font-semibold" x-text="'Order #'+o.id"></span><span class="text-xs text-char/40 ml-2" x-text="o.dt"></span></div><span class="text-xs px-3 py-1 rounded-full font-medium" :class="o.st==='delivered'?'bg-green-100 text-green-700':o.st==='shipped'?'bg-blue-100 text-blue-700':'bg-lav-light/40 text-lav-deep'" x-text="o.st.charAt(0).toUpperCase()+o.st.slice(1)"></span></div>
<div class="flex items-center justify-between mb-2 relative">
<template x-for="(tk,i) in o.trk" :key="tk.s">
<div class="flex-1 text-center relative trk-line" :class="tk.c?'trk-line-done':''">
<div class="w-12 h-12 mx-auto rounded-full flex items-center justify-center relative z-10 transition-all" :class="tk.c?'bg-gradient-to-br from-gold to-lav-deep text-white shadow-lg':'bg-lav-light/30 text-char/30'">
<template x-if="tk.c"><svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg></template>
<template x-if="!tk.c"><span class="text-xs font-bold" x-text="i+1"></span></template>
</div>
<p class="text-xs mt-2 font-medium" :class="tk.c?'text-lav-deep':'text-char/30'" x-text="tk.s"></p>
</div>
</template>
</div>
<p class="font-kar font-bold text-sm text-lav-deep mt-3" x-text="fmt(o.tot)"></p>
</div></template></div>

<div x-show="dTab==='wishlist'" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4"><template x-for="i in wl" :key="i.id"><div class="glass rounded-xl overflow-hidden cursor-pointer" @click="vProd(i)"><img :src="i.image" :alt="i.title" class="w-full h-40 object-cover"><div class="p-3 flex items-center justify-between"><span class="font-cor font-semibold text-sm truncate" x-text="i.title"></span><button @click.stop="togWL(i)" class="text-red-400 hover:text-red-600"><svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg></button></div></div></template><div x-show="wl.length===0" class="col-span-full text-center py-12 glass rounded-2xl"><p class="font-cor text-lg text-char/40">No wishlist items yet</p><button @click="pg='coll'" class="btn-og mt-4 text-xs">Browse Collections</button></div></div>
<div x-show="dTab==='tryons'" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4"><template x-for="r in trGal" :key="r.id"><div class="glass rounded-xl overflow-hidden"><div class="grid grid-cols-2 h-48"><img :src="r.in" alt="Original" class="w-full h-full object-cover"><img :src="r.out" alt="Result" class="w-full h-full object-cover border-l border-gold/30"></div><div class="p-3"><p class="text-xs text-char/50" x-text="r.pt+' — '+r.dt"></p></div></div></template><div x-show="trGal.length===0" class="col-span-full text-center py-12 glass rounded-2xl"><p class="font-cor text-lg text-char/40">No try-on results yet</p><button @click="pg='tryon'" class="btn-og mt-4 text-xs">Try It Now</button></div></div>
<div x-show="dTab==='preloved'" class="space-y-4"><template x-for="l in plLst" :key="l.id"><div class="glass rounded-xl p-4 flex gap-4 items-center"><img :src="l.img" :alt="l.title" class="w-20 h-24 object-cover rounded-lg"><div class="flex-1"><p class="font-cor font-semibold" x-text="l.title"></p><p class="text-xs text-char/50" x-text="l.desc"></p><span class="font-kar font-bold text-sm text-lav-deep" x-text="fmt(l.price)"></span></div><span class="text-xs px-2 py-1 rounded-full" :class="l.st==='active'?'bg-green-100 text-green-700':'bg-char/10 text-char/40'" x-text="l.st"></span></div></template></div>
</div>
</section>

<!-- ===== PRE-LOVED ===== -->
<section x-show="pg==='prel'" x-transition>
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="text-center mb-10"><h1 class="font-cor font-bold text-4xl text-lav-deep mb-3">Pre-Loved Boutique Hub</h1><p class="font-kar text-char/60">Give fashion a second life.</p></div>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"><template x-for="l in plLst.filter(x=>x.st==='active')" :key="l.id"><div class="pcard glass rounded-2xl overflow-hidden cursor-pointer rev"><div class="relative overflow-hidden"><img :src="l.img" :alt="l.title" class="w-full h-56 object-cover transition-transform duration-500 hover:scale-110"><div class="absolute top-3 left-3 glass rounded-full px-2 py-1"><span class="text-xs font-bold text-gold">Pre-Loved</span></div><div class="absolute top-3 right-3 glass rounded-full px-2 py-1 flex items-center gap-1"><svg class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg><span class="text-xs font-bold text-green-600" x-text="l.eco+'/10'"></span></div></div><div class="p-4"><h3 class="font-cor font-semibold text-lg truncate" x-text="l.title"></h3><p class="text-xs text-char/50 mb-2" x-text="l.desc"></p><p class="text-xs text-char/40 mb-3" x-text="'Condition: '+l.cond"></p><div class="flex items-center justify-between"><span class="font-kar font-bold text-lav-deep" x-text="fmt(l.price)"></span><button @click="addToast('Added to cart','success')" class="btn-gl text-xs px-3 py-1">Add to Cart</button></div></div></div></template></div>
<div class="text-center mt-10 glass rounded-2xl p-8 rev"><h3 class="font-cor font-bold text-2xl text-lav-deep mb-3">Sell Your Pre-Loved Items</h3><p class="font-kar text-char/60 mb-4">List your gently-used fashion and earn.</p><button @click="usr?addToast('Listing coming soon!','info'):sAuth=true" class="btn-h">Start Selling</button></div>
</div></section>

</main>

<!-- FOOTER -->
<footer class="relative z-10 bg-char/90 backdrop-blur-sm text-white/70 mt-8 border-t border-white/5">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
<div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
<div><div class="flex items-center gap-2 mb-4"><svg viewBox="0 0 44 44" class="w-10 h-10" fill="none"><circle cx="22" cy="22" r="20" stroke="#c9a0dc" stroke-width="1.5" fill="rgba(201,160,220,.15)"/><path d="M22 6C16 14,10 20,14 28C17 33,22 36,22 36C22 36,27 33,30 28C34 20,28 14,22 6Z" fill="#c9a0dc" opacity=".6"/><circle cx="22" cy="22" r="3" fill="#d4af37"/></svg><span class="font-cor font-bold text-lg text-lav-light">Smart Boutique <span class="text-gold text-xs">AI</span></span></div><p class="font-kar text-sm text-white/50">Where intelligent fashion meets sustainable elegance.</p></div>
<div><h4 class="font-cor font-semibold text-lg text-lav-light mb-4">Features</h4><div class="space-y-2"><a @click="pg='prel'" class="block text-sm hover:text-gold transition cursor-pointer">Pre-Loved Hub</a><a @click="pg='tryon'" class="block text-sm hover:text-gold transition cursor-pointer">AR Dressing Room</a><a @click="pg='mixmatch'" class="block text-sm hover:text-gold transition cursor-pointer">Mix-and-Match Closet</a><a @click="pg='vendors'" class="block text-sm hover:text-gold transition cursor-pointer">Vendor Space</a><a @click="pg='eco'" class="block text-sm hover:text-gold transition cursor-pointer">Eco-Meter</a></div></div>
<div><h4 class="font-cor font-semibold text-lg text-lav-light mb-4">Quick Links</h4><div class="space-y-2"><a @click="pg='coll'" class="block text-sm hover:text-gold transition cursor-pointer">Collections</a><a @click="pg='dash'" class="block text-sm hover:text-gold transition cursor-pointer">Dashboard</a><a @click="pg='stl'" class="block text-sm hover:text-gold transition cursor-pointer">Shop the Look</a><a @click="pg='abt'" class="block text-sm hover:text-gold transition cursor-pointer">About</a></div></div>
<div><h4 class="font-cor font-semibold text-lg text-lav-light mb-4">Stay Connected</h4><p class="text-sm text-white/50 mb-3">AI-curated style updates.</p><div class="flex gap-2"><input type="email" placeholder="Your email" class="flex-1 px-3 py-2 rounded-lg bg-white/10 border border-white/20 text-sm font-kar text-white placeholder-white/40 focus:border-lav focus:outline-none"><button @click="addToast('Subscribed!','success')" class="px-3 py-2 rounded-lg bg-lav-deep hover:bg-lav text-white text-sm font-medium transition">Join</button></div></div>
</div>
<div class="border-t border-white/10 mt-8 pt-6 text-center"><p class="text-xs text-white/40">2025 Smart Boutique AI. Sustainable fashion, powered by intelligence.</p></div>
</div></footer>
<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('carousel', () => ({
            currentSlide: 0,
            totalSlides: 3,
            autoPlayInterval: null,
            
            init() {
                this.currentSlide = 0;
            },
            
            startAutoPlay() {
                this.autoPlayInterval = setInterval(() => {
                    this.next();
                }, 5000);
            },
            
            stopAutoPlay() {
                if (this.autoPlayInterval) {
                    clearInterval(this.autoPlayInterval);
                    this.autoPlayInterval = null;
                }
            },
            
            goTo(index) {
                this.stopAutoPlay();
                this.currentSlide = index;
                this.startAutoPlay();
            },
            
            next() {
                this.currentSlide = (this.currentSlide + 1) % this.totalSlides;
            },
            
            prev() {
                this.currentSlide = (this.currentSlide - 1 + this.totalSlides) % this.totalSlides;
            }
        }));
    });

    window.userData = @json(auth()->check() ? ['name' => auth()->user()->name, 'email' => auth()->user()->email] : null);
</script>
@livewireScripts

</body>
</html>