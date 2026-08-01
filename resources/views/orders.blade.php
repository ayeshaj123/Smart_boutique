<x-app-layout>
    <x-slot name="title">
        My Orders
    </x-slot>

    <div class="glass-card rounded-2xl p-6 animate-fade-up">
        <h3 class="font-heading text-xl text-royal-lavender mb-4">My Orders 📦</h3>
        
        <div class="space-y-3">
            <!-- Order 1 -->
            <div class="flex flex-wrap items-center justify-between p-4 rounded-xl bg-blush/20 hover:bg-blush/40 transition">
                <div>
                    <p class="font-semibold text-royal-lavender">#1243</p>
                    <p class="text-xs text-royal-lavender/60">Oct 24, 2026</p>
                    <p class="text-xs text-royal-lavender/60">2 items</p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-royal-lavender">$189</p>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-gold/10 text-gold capitalize">shipped</span>
                </div>
                <button class="btn-ghost-lavender text-xs px-3 py-1 mt-2 w-full md:w-auto md:mt-0">Track Order</button>
            </div>

            <!-- Order 2 -->
            <div class="flex flex-wrap items-center justify-between p-4 rounded-xl bg-blush/20 hover:bg-blush/40 transition">
                <div>
                    <p class="font-semibold text-royal-lavender">#1242</p>
                    <p class="text-xs text-royal-lavender/60">Oct 20, 2026</p>
                    <p class="text-xs text-royal-lavender/60">1 item</p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-royal-lavender">$429</p>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-royal-lavender/10 text-royal-lavender capitalize">processing</span>
                </div>
                <button class="btn-ghost-lavender text-xs px-3 py-1 mt-2 w-full md:w-auto md:mt-0">Track Order</button>
            </div>

            <!-- Order 3 -->
            <div class="flex flex-wrap items-center justify-between p-4 rounded-xl bg-blush/20 hover:bg-blush/40 transition">
                <div>
                    <p class="font-semibold text-royal-lavender">#1241</p>
                    <p class="text-xs text-royal-lavender/60">Oct 15, 2026</p>
                    <p class="text-xs text-royal-lavender/60">3 items</p>
                </div>
                <div class="text-right">
                    <p class="font-semibold text-royal-lavender">$72</p>
                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-green-100 text-green-700 capitalize">delivered</span>
                </div>
                <button class="btn-ghost-lavender text-xs px-3 py-1 mt-2 w-full md:w-auto md:mt-0">Track Order</button>
            </div>
        </div>
    </div>
</x-app-layout>