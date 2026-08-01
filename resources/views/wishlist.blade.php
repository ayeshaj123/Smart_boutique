<x-app-layout>
    <x-slot name="title">
        My Wishlist
    </x-slot>

    <div class="glass-card rounded-2xl p-6 animate-fade-up">
        <h3 class="font-heading text-xl text-royal-lavender mb-4">My Wishlist ❤️</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Item 1 -->
            <div class="glass-card rounded-xl p-4 preloved-item">
                <div class="w-full h-32 rounded-lg bg-soft-pink/20 flex items-center justify-center text-4xl text-royal-lavender/30 mb-3">
                    <i class="fas fa-tshirt"></i>
                </div>
                <h4 class="font-semibold text-royal-lavender">Lavender Abaya</h4>
                <p class="text-gold font-semibold">$299</p>
                <button class="btn-hero text-xs px-3 py-1 mt-2 w-full">Add to Cart</button>
            </div>

            <!-- Item 2 -->
            <div class="glass-card rounded-xl p-4 preloved-item">
                <div class="w-full h-32 rounded-lg bg-soft-pink/20 flex items-center justify-center text-4xl text-royal-lavender/30 mb-3">
                    <i class="fas fa-tshirt"></i>
                </div>
                <h4 class="font-semibold text-royal-lavender">Gold Embroidered Saree</h4>
                <p class="text-gold font-semibold">$449</p>
                <button class="btn-hero text-xs px-3 py-1 mt-2 w-full">Add to Cart</button>
            </div>

            <!-- Item 3 -->
            <div class="glass-card rounded-xl p-4 preloved-item">
                <div class="w-full h-32 rounded-lg bg-soft-pink/20 flex items-center justify-center text-4xl text-royal-lavender/30 mb-3">
                    <i class="fas fa-tshirt"></i>
                </div>
                <h4 class="font-semibold text-royal-lavender">Silk Blend Kurta</h4>
                <p class="text-gold font-semibold">$189</p>
                <button class="btn-hero text-xs px-3 py-1 mt-2 w-full">Add to Cart</button>
            </div>
        </div>
    </div>
</x-app-layout>