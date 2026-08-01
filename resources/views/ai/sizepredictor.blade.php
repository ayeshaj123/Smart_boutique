<x-app-layout>
    <x-slot name="title">Size Predictor</x-slot>

    <div class="glass-card rounded-2xl p-6 animate-fade-up">
        <h3 class="font-heading text-xl text-royal-lavender mb-4">AI Size Predictor 📏</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Input Form -->
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-royal-lavender/70 mb-1.5">Height (cm)</label>
                    <input type="number" class="input-field" placeholder="e.g., 165">
                </div>
                <div>
                    <label class="block text-sm font-medium text-royal-lavender/70 mb-1.5">Weight (kg)</label>
                    <input type="number" class="input-field" placeholder="e.g., 60">
                </div>
                <div>
                    <label class="block text-sm font-medium text-royal-lavender/70 mb-1.5">Body Type</label>
                    <select class="input-field">
                        <option>Slim</option>
                        <option>Athletic</option>
                        <option>Curvy</option>
                        <option>Plus Size</option>
                    </select>
                </div>
                <button class="btn-hero w-full">Predict My Size</button>
            </div>
            <!-- Result Area -->
            <div class="rounded-2xl bg-blush/20 p-6 text-center flex flex-col items-center justify-center">
                <i class="fas fa-tshirt text-6xl text-royal-lavender/30 mb-4"></i>
                <p class="text-royal-lavender/60 text-sm">Your Recommended Size</p>
                <h2 class="font-heading text-5xl font-bold text-gold mt-2">M</h2>
                <p class="text-xs text-royal-lavender/50 mt-2">Based on standard boutiques</p>
            </div>
        </div>
    </div>
</x-app-layout>