<x-app-layout>
    <x-slot name="title">
        AI Virtual Try-On
    </x-slot>

    <div class="glass-card rounded-2xl p-6 animate-fade-up">
        <h3 class="font-heading text-xl text-royal-lavender mb-4">AI Virtual Try-On ✨</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column: Upload & Select -->
            <div>
                <div class="border-2 border-dashed border-soft-pink/30 rounded-2xl p-8 text-center hover:border-royal-lavender/30 transition">
                    <i class="fas fa-cloud-upload-alt text-4xl text-royal-lavender/40 mb-3"></i>
                    <p class="text-royal-lavender/60">Upload your photo</p>
                    <button class="btn-hero text-xs mt-3 px-4 py-1.5">
                        <i class="fas fa-camera mr-1"></i> Choose Image
                    </button>
                </div>
                
                <div class="mt-4">
                    <h4 class="font-semibold text-royal-lavender mb-2">Select Outfit</h4>
                    <div class="grid grid-cols-3 gap-2">
                        <div class="p-2 rounded-lg bg-blush/20 hover:bg-blush/40 transition cursor-pointer text-center">
                            <i class="fas fa-tshirt text-xl text-royal-lavender"></i>
                            <p class="text-[10px] text-royal-lavender/60 mt-1">Kurta</p>
                        </div>
                        <div class="p-2 rounded-lg bg-blush/20 hover:bg-blush/40 transition cursor-pointer text-center">
                            <i class="fas fa-tshirt text-xl text-royal-lavender"></i>
                            <p class="text-[10px] text-royal-lavender/60 mt-1">Dress</p>
                        </div>
                        <div class="p-2 rounded-lg bg-blush/20 hover:bg-blush/40 transition cursor-pointer text-center">
                            <i class="fas fa-tshirt text-xl text-royal-lavender"></i>
                            <p class="text-[10px] text-royal-lavender/60 mt-1">Saree</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Preview -->
            <div>
                <div class="rounded-2xl bg-blush/20 p-4 text-center">
                    <div class="w-full h-64 rounded-xl bg-gradient-to-br from-blush to-soft-pink/30 flex items-center justify-center text-4xl text-royal-lavender/30">
                        <i class="fas fa-user"></i>
                    </div>
                    <button class="btn-hero mt-4">
                        <i class="fas fa-wand-magic-sparkles mr-2"></i> Generate
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>