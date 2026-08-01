<x-app-layout>
    <x-slot name="title">Pre-Loved Boutique</x-slot>

    <!-- Background with gradient and pattern -->
    <div class="fixed inset-0 z-0" style="background: linear-gradient(135deg, #1a0a1a 0%, #2d1b2e 30%, #3d2a3e 60%, #2d1b2e 100%);">
        <!-- Decorative circles -->
        <div class="absolute top-20 left-10 w-64 h-64 rounded-full opacity-10" style="background: radial-gradient(circle, #c9a0dc, transparent 70%);"></div>
        <div class="absolute bottom-20 right-10 w-80 h-80 rounded-full opacity-10" style="background: radial-gradient(circle, #e8c5d0, transparent 70%);"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-96 h-96 rounded-full opacity-5" style="background: radial-gradient(circle, #d4af37, transparent 70%);"></div>
        <!-- Subtle grid pattern -->
        <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(rgba(255,255,255,0.1) 1px, transparent 1px); background-size: 40px 40px;"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Header Section -->
        <div class="text-center mb-10 animate-fade-up">
            <p class="text-xs tracking-[0.3em] text-[#e8c5d0] font-light uppercase mb-2">Sustainable Fashion</p>
            <h1 class="font-heading text-4xl md:text-5xl text-white font-bold tracking-tight">
                Pre-Loved Boutique Hub
            </h1>
            <div class="w-16 h-0.5 bg-gradient-to-r from-[#e8c5d0] to-[#c9a0dc] mx-auto my-3"></div>
            <p class="text-white/50 text-sm mt-2 font-light">Give fashion a second life. Discover pre-loved treasures.</p>
        </div>
        
        <!-- Category Filters -->
        <div class="flex flex-wrap justify-center gap-2 mb-8 animate-fade-up" style="animation-delay: 0.1s;">
            <button class="px-5 py-2 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-105" style="background: rgba(232,197,208,0.2); color: #e8c5d0; border: 1px solid rgba(232,197,208,0.2);">
                All
            </button>
            <button class="px-5 py-2 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-105" style="background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.6); border: 1px solid rgba(255,255,255,0.05);">
                Sarees
            </button>
            <button class="px-5 py-2 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-105" style="background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.6); border: 1px solid rgba(255,255,255,0.05);">
                Kurtas
            </button>
            <button class="px-5 py-2 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-105" style="background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.6); border: 1px solid rgba(255,255,255,0.05);">
                Lehengas
            </button>
            <button class="px-5 py-2 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-105" style="background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.6); border: 1px solid rgba(255,255,255,0.05);">
                Dupattas
            </button>
            <button class="px-5 py-2 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-105" style="background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.6); border: 1px solid rgba(255,255,255,0.05);">
                Accessories
            </button>
        </div>
        
        <!-- Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            
            <!-- Card 1 -->
            <div class="group relative bg-gradient-to-b from-white/10 to-white/5 backdrop-blur-xl rounded-2xl overflow-hidden border border-white/10 hover:border-[#e8c5d0]/30 transition-all duration-500 hover:transform hover:-translate-y-3 hover:shadow-2xl hover:shadow-[#c9a0dc]/10">
                <!-- Image Area -->
                <div class="relative w-full h-64 overflow-hidden bg-gradient-to-br from-purple-900/30 to-pink-900/30">
                    <div class="w-full h-full flex items-center justify-center">
                        <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?w=400&h=500&fit=crop" alt="Designer Saree" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <!-- Eco Score Badge -->
                    <div class="absolute top-3 right-3 px-3 py-1.5 rounded-full flex items-center gap-1.5" style="background: rgba(16,185,129,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(16,185,129,0.2);">
                        <svg class="w-3 h-3 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        <span class="text-xs font-bold text-emerald-400">9/10</span>
                    </div>
                    <!-- Pre-Loved Badge -->
                    <div class="absolute top-3 left-3 px-3 py-1 rounded-full" style="background: rgba(212,175,55,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(212,175,55,0.2);">
                        <span class="text-[10px] font-bold text-[#d4af37] tracking-wider">♻️ PRE-LOVED</span>
                    </div>
                    <!-- Gradient Overlay -->
                    <div class="absolute bottom-0 left-0 right-0 h-1/2 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <!-- Price on image -->
                    <div class="absolute bottom-3 left-3">
                        <span class="text-white font-bold text-lg">$99</span>
                        <span class="text-white/40 text-sm line-through ml-2">$299</span>
                    </div>
                </div>
                
                <!-- Content -->
                <div class="p-4">
                    <h4 class="font-semibold text-white text-sm group-hover:text-[#e8c5d0] transition-colors">Designer Silk Saree</h4>
                    <p class="text-white/40 text-xs mt-0.5 font-light">Handwoven · Pure Silk</p>
                    
                    <!-- Condition -->
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-[10px] text-emerald-400 font-medium">★ Excellent</span>
                        <span class="w-px h-3 bg-white/10"></span>
                        <span class="text-[10px] text-white/30">Size: M</span>
                    </div>
                    
                    <!-- Eco Meter -->
                    <div class="mt-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] text-white/30">Eco Score</span>
                            <span class="text-[10px] text-emerald-400 font-medium">9/10</span>
                        </div>
                        <div class="w-full h-1 bg-white/5 rounded-full mt-1 overflow-hidden">
                            <div class="h-full rounded-full" style="width: 90%; background: linear-gradient(90deg, #4ade80, #22c55e);"></div>
                        </div>
                    </div>
                    
                    <button class="w-full mt-3 py-2.5 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-[1.02] active:scale-95 group-hover:shadow-lg" style="background: linear-gradient(135deg, rgba(232,197,208,0.2), rgba(201,160,220,0.2)); color: #fff; border: 1px solid rgba(232,197,208,0.15);">
                        View Details →
                    </button>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="group relative bg-gradient-to-b from-white/10 to-white/5 backdrop-blur-xl rounded-2xl overflow-hidden border border-white/10 hover:border-[#e8c5d0]/30 transition-all duration-500 hover:transform hover:-translate-y-3 hover:shadow-2xl hover:shadow-[#c9a0dc]/10">
                <div class="relative w-full h-64 overflow-hidden bg-gradient-to-br from-pink-900/30 to-purple-900/30">
                    <div class="w-full h-full flex items-center justify-center">
                        <img src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=400&h=500&fit=crop" alt="Silk Kurta" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <div class="absolute top-3 right-3 px-3 py-1.5 rounded-full flex items-center gap-1.5" style="background: rgba(16,185,129,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(16,185,129,0.2);">
                        <svg class="w-3 h-3 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        <span class="text-xs font-bold text-emerald-400">8/10</span>
                    </div>
                    <div class="absolute top-3 left-3 px-3 py-1 rounded-full" style="background: rgba(212,175,55,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(212,175,55,0.2);">
                        <span class="text-[10px] font-bold text-[#d4af37] tracking-wider">♻️ PRE-LOVED</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1/2 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-3 left-3">
                        <span class="text-white font-bold text-lg">$45</span>
                        <span class="text-white/40 text-sm line-through ml-2">$120</span>
                    </div>
                </div>
                <div class="p-4">
                    <h4 class="font-semibold text-white text-sm group-hover:text-[#e8c5d0] transition-colors">Embroidered Silk Kurta</h4>
                    <p class="text-white/40 text-xs mt-0.5 font-light">Pure Silk · Hand Embroidery</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-[10px] text-emerald-400 font-medium">★ Good</span>
                        <span class="w-px h-3 bg-white/10"></span>
                        <span class="text-[10px] text-white/30">Size: L</span>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] text-white/30">Eco Score</span>
                            <span class="text-[10px] text-emerald-400 font-medium">8/10</span>
                        </div>
                        <div class="w-full h-1 bg-white/5 rounded-full mt-1 overflow-hidden">
                            <div class="h-full rounded-full" style="width: 80%; background: linear-gradient(90deg, #86efac, #4ade80);"></div>
                        </div>
                    </div>
                    <button class="w-full mt-3 py-2.5 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-[1.02] active:scale-95 group-hover:shadow-lg" style="background: linear-gradient(135deg, rgba(232,197,208,0.2), rgba(201,160,220,0.2)); color: #fff; border: 1px solid rgba(232,197,208,0.15);">
                        View Details →
                    </button>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="group relative bg-gradient-to-b from-white/10 to-white/5 backdrop-blur-xl rounded-2xl overflow-hidden border border-white/10 hover:border-[#e8c5d0]/30 transition-all duration-500 hover:transform hover:-translate-y-3 hover:shadow-2xl hover:shadow-[#c9a0dc]/10">
                <div class="relative w-full h-64 overflow-hidden bg-gradient-to-br from-amber-900/30 to-purple-900/30">
                    <div class="w-full h-full flex items-center justify-center">
                        <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?w=400&h=500&fit=crop" alt="Bridal Lehenga" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <div class="absolute top-3 right-3 px-3 py-1.5 rounded-full flex items-center gap-1.5" style="background: rgba(16,185,129,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(16,185,129,0.2);">
                        <svg class="w-3 h-3 text-emerald-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        <span class="text-xs font-bold text-emerald-400">9/10</span>
                    </div>
                    <div class="absolute top-3 left-3 px-3 py-1 rounded-full" style="background: rgba(212,175,55,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(212,175,55,0.2);">
                        <span class="text-[10px] font-bold text-[#d4af37] tracking-wider">♻️ PRE-LOVED</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1/2 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-3 left-3">
                        <span class="text-white font-bold text-lg">$299</span>
                        <span class="text-white/40 text-sm line-through ml-2">$899</span>
                    </div>
                </div>
                <div class="p-4">
                    <h4 class="font-semibold text-white text-sm group-hover:text-[#e8c5d0] transition-colors">Bridal Lehenga Set</h4>
                    <p class="text-white/40 text-xs mt-0.5 font-light">Heavy Embroidery · Red</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-[10px] text-emerald-400 font-medium">★ Excellent</span>
                        <span class="w-px h-3 bg-white/10"></span>
                        <span class="text-[10px] text-white/30">Size: S</span>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] text-white/30">Eco Score</span>
                            <span class="text-[10px] text-emerald-400 font-medium">9/10</span>
                        </div>
                        <div class="w-full h-1 bg-white/5 rounded-full mt-1 overflow-hidden">
                            <div class="h-full rounded-full" style="width: 90%; background: linear-gradient(90deg, #4ade80, #22c55e);"></div>
                        </div>
                    </div>
                    <button class="w-full mt-3 py-2.5 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-[1.02] active:scale-95 group-hover:shadow-lg" style="background: linear-gradient(135deg, rgba(232,197,208,0.2), rgba(201,160,220,0.2)); color: #fff; border: 1px solid rgba(232,197,208,0.15);">
                        View Details →
                    </button>
                </div>
            </div>

            <!-- Card 4 -->
            {{-- <div class="group relative bg-gradient-to-b from-white/10 to-white/5 backdrop-blur-xl rounded-2xl overflow-hidden border border-white/10 hover:border-[#e8c5d0]/30 transition-all duration-500 hover:transform hover:-translate-y-3 hover:shadow-2xl hover:shadow-[#c9a0dc]/10">
                <div class="relative w-full h-64 overflow-hidden bg-gradient-to-br from-emerald-900/30 to-teal-900/30">
                    <div class="w-full h-full flex items-center justify-center">
                        <img src="https://images.unsplash.com/photo-1556905055-8f358a7a47b2?w=400&h=500&fit=crop" alt="Designer Dupatta" class="w-full h-full object-cover opacity-80 group-hover:opacity-100 transition-opacity duration-500">
                    </div>
                    <div class="absolute top-3 right-3 px-3 py-1.5 rounded-full flex items-center gap-1.5" style="background: rgba(251,191,36,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(251,191,36,0.2);">
                        <svg class="w-3 h-3 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                        <span class="text-xs font-bold text-amber-400">7/10</span>
                    </div>
                    <div class="absolute top-3 left-3 px-3 py-1 rounded-full" style="background: rgba(212,175,55,0.15); backdrop-filter: blur(10px); border: 1px solid rgba(212,175,55,0.2);">
                        <span class="text-[10px] font-bold text-[#d4af37] tracking-wider">♻️ PRE-LOVED</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1/2 bg-gradient-to-t from-black/60 to-transparent"></div>
                    <div class="absolute bottom-3 left-3">
                        <span class="text-white font-bold text-lg">$65</span>
                        <span class="text-white/40 text-sm line-through ml-2">$180</span>
                    </div>
                </div>
                <div class="p-4">
                    <h4 class="font-semibold text-white text-sm group-hover:text-[#e8c5d0] transition-colors">Designer Chiffon Dupatta</h4>
                    <p class="text-white/40 text-xs mt-0.5 font-light">Chiffon · Embroidered</p>
                    <div class="flex items-center gap-2 mt-2">
                        <span class="text-[10px] text-amber-400 font-medium">★ Like New</span>
                        <span class="w-px h-3 bg-white/10"></span>
                        <span class="text-[10px] text-white/30">One Size</span>
                    </div>
                    <div class="mt-3">
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] text-white/30">Eco Score</span>
                            <span class="text-[10px] text-amber-400 font-medium">7/10</span>
                        </div>
                        <div class="w-full h-1 bg-white/5 rounded-full mt-1 overflow-hidden">
                            <div class="h-full rounded-full" style="width: 70%; background: linear-gradient(90deg, #fcd34d, #f59e0b);"></div>
                        </div>
                    </div>
                    <button class="w-full mt-3 py-2.5 rounded-full text-xs font-medium tracking-wider transition-all duration-300 hover:scale-[1.02] active:scale-95 group-hover:shadow-lg" style="background: linear-gradient(135deg, rgba(232,197,208,0.2), rgba(201,160,220,0.2)); color: #fff; border: 1px solid rgba(232,197,208,0.15);">
                        View Details →
                    </button>
                </div>
            </div> --}}
        </div>

        <!-- Bottom Section - Sell Your Items -->
        <div class="mt-10 rounded-2xl p-6 text-center animate-fade-up" style="animation-delay: 0.3s; background: linear-gradient(135deg, rgba(255,255,255,0.05), rgba(255,255,255,0.02)); backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.06);">
            <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                <div class="text-left">
                    <h4 class="font-heading text-xl text-white font-semibold">Sell Your Pre-Loved Items</h4>
                    <p class="text-white/40 text-sm mt-1">List your gently-used fashion and earn up to 70% of retail value</p>
                </div>
                <button class="px-6 py-2.5 rounded-full text-sm font-medium tracking-wider transition-all duration-300 hover:scale-105 active:scale-95 whitespace-nowrap" style="background: linear-gradient(135deg, #e8c5d0 0%, #c9a0dc 100%); color: #2d1b2e; box-shadow: 0 4px 20px rgba(201,160,220,0.3);">
                    Start Selling →
                </button>
            </div>
            
            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6 pt-6 border-t border-white/5">
                <div>
                    <p class="text-2xl font-bold text-[#d4af37]">500+</p>
                    <p class="text-xs text-white/30">Items Sold</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-[#d4af37]">93%</p>
                    <p class="text-xs text-white/30">Satisfaction Rate</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-[#d4af37]">120</p>
                    <p class="text-xs text-white/30">Active Sellers</p>
                </div>
                <div>
                    <p class="text-2xl font-bold text-[#d4af37]">4.8★</p>
                    <p class="text-xs text-white/30">Average Rating</p>
                </div>
            </div>
        </div>
        
    </div>

    <style>
        /* Smooth animations */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-up {
            animation: fadeUp 0.8s ease-out both;
        }
        
        /* Card hover effects */
        .group:hover .group-hover\:opacity-100 {
            opacity: 1 !important;
        }
        .group:hover .group-hover\:scale-105 {
            transform: scale(1.05);
        }
        
        /* Glass effect */
        .backdrop-blur-xl {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
        }
    </style>
</x-app-layout>                                         