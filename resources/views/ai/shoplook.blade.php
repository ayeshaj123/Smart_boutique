<x-app-layout>
    <x-slot name="title">Shop The Look</x-slot>

    <div class="glass-card rounded-2xl p-6 animate-fade-up">
        <h3 class="font-heading text-xl text-royal-lavender mb-4">Shop The Look 📸</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Upload Image -->
            <div>
                <div class="border-2 border-dashed border-soft-pink/30 rounded-2xl p-8 text-center hover:border-royal-lavender/30 transition h-full flex flex-col items-center justify-center">
                    <i class="fas fa-camera text-5xl text-royal-lavender/30 mb-3"></i>
                    <p class="text-royal-lavender/60 mb-3">Upload a photo of a look you love</p>
                    <button class="btn-hero text-xs px-4 py-1.5"><i class="fas fa-upload mr-1"></i> Upload Image</button>
                </div>
            </div>
            <!-- Matched Products -->
            <div>
                <h4 class="font-semibold text-royal-lavender mb-3">Matched Items</h4>
                <div class="space-y-3">
                    <div class="flex items-center gap-3 p-2 rounded-xl bg-blush/20 hover:bg-blush/40 transition cursor-pointer">
                        <div class="w-12 h-12 rounded-lg bg-soft-pink/30 flex items-center justify-center text-royal-lavender"><i class="fas fa-tshirt"></i></div>
                        <div class="flex-1"><p class="font-semibold text-sm text-royal-lavender">Floral Summer Dress</p><p class="text-xs text-gold">$129</p></div>
                        <button class="btn-ghost-lavender text-xs px-3 py-1">Add</button>
                    </div>
                    <div class="flex items-center gap-3 p-2 rounded-xl bg-blush/20 hover:bg-blush/40 transition cursor-pointer">
                        <div class="w-12 h-12 rounded-lg bg-soft-pink/30 flex items-center justify-center text-royal-lavender"><i class="fas fa-shoe-prints"></i></div>
                        <div class="flex-1"><p class="font-semibold text-sm text-royal-lavender">White Heels</p><p class="text-xs text-gold">$89</p></div>
                        <button class="btn-ghost-lavender text-xs px-3 py-1">Add</button>
                    </div>
                    <div class="flex items-center gap-3 p-2 rounded-xl bg-blush/20 hover:bg-blush/40 transition cursor-pointer">
                        <div class="w-12 h-12 rounded-lg bg-soft-pink/30 flex items-center justify-center text-royal-lavender"><i class="fas fa-ring"></i></div>
                        <div class="flex-1"><p class="font-semibold text-sm text-royal-lavender">Gold Pendant</p><p class="text-xs text-gold">$45</p></div>
                        <button class="btn-ghost-lavender text-xs px-3 py-1">Add</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>