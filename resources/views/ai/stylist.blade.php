<x-app-layout>
    <x-slot name="title">
        AI Stylist
    </x-slot>

    <div class="glass-card rounded-2xl p-6 animate-fade-up">
        <h3 class="font-heading text-xl text-royal-lavender mb-4">AI Stylist Assistant 🤖</h3>
        
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4">
            <!-- Chat Area -->
            <div class="lg:col-span-3">
                <!-- Chat Messages Box -->
                <div class="h-96 rounded-xl bg-blush/20 p-4 overflow-y-auto space-y-4">
                    <!-- Bot Message -->
                    <div class="flex justify-start">
                        <div class="max-w-[80%] rounded-2xl px-4 py-2 bg-white/70 text-gray-700">
                            <p class="text-sm">Hello! I'm your AI stylist. How can I help you today?</p>
                            <p class="text-[10px] opacity-60 mt-1">10:30 AM</p>
                        </div>
                    </div>
                    <!-- User Message -->
                    <div class="flex justify-end">
                        <div class="max-w-[80%] rounded-2xl px-4 py-2 bg-royal-lavender text-white">
                            <p class="text-sm">I need an outfit for a wedding</p>
                            <p class="text-[10px] opacity-60 mt-1">10:32 AM</p>
                        </div>
                    </div>
                    <!-- Bot Message -->
                    <div class="flex justify-start">
                        <div class="max-w-[80%] rounded-2xl px-4 py-2 bg-white/70 text-gray-700">
                            <p class="text-sm">Great! What's your budget and color preference?</p>
                            <p class="text-[10px] opacity-60 mt-1">10:32 AM</p>
                        </div>
                    </div>
                </div>
                
                <!-- Input Area -->
                <div class="flex gap-2 mt-4">
                    <input type="text" placeholder="Ask about style..." class="input-field flex-1">
                    <button class="btn-hero">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>

            <!-- Suggestions Sidebar -->
            <div>
                <h4 class="font-semibold text-royal-lavender mb-2">Occasions</h4>
                <div class="flex flex-wrap gap-2">
                    <button class="px-3 py-1 rounded-full bg-royal-lavender/10 text-royal-lavender text-xs hover:bg-royal-lavender/20 transition">Wedding</button>
                    <button class="px-3 py-1 rounded-full bg-gold/10 text-gold text-xs hover:bg-gold/20 transition">Party</button>
                    <button class="px-3 py-1 rounded-full bg-soft-pink/20 text-soft-pink text-xs hover:bg-soft-pink/30 transition">Casual</button>
                    <button class="px-3 py-1 rounded-full bg-royal-lavender/10 text-royal-lavender text-xs hover:bg-royal-lavender/20 transition">Office</button>
                    <button class="px-3 py-1 rounded-full bg-gold/10 text-gold text-xs hover:bg-gold/20 transition">Eid</button>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>