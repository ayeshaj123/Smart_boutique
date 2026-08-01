<x-app-layout>
    <x-slot name="title">
        {{ ucfirst(auth()->user()->role) }} Dashboard
    </x-slot>

    <!-- Welcome Banner -->
    <div class="glass-card rounded-2xl p-6 mb-6 bg-gradient-to-r from-blush to-soft-pink/30 animate-fade-up">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h2 class="font-heading text-2xl md:text-3xl text-royal-lavender">
                    Welcome back, {{ auth()->user()->name }}! 👋
                </h2>
                <p class="text-royal-lavender/60">
                    You have <span class="font-semibold text-gold">{{ auth()->user()->points }}</span> reward points
                </p>
            </div>
            <div class="flex gap-2">
                @if(auth()->user()->role === 'admin')
                    <span class="px-3 py-1 bg-royal-lavender/10 text-royal-lavender rounded-full text-xs flex items-center gap-1"><i class="fas fa-shield-alt"></i> Super Admin</span>
                @elseif(auth()->user()->role === 'vendor')
                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs flex items-center gap-1"><i class="fas fa-check-circle"></i> Verified Vendor</span>
                @else
                    <span class="px-3 py-1 bg-gold/10 text-gold rounded-full text-xs flex items-center gap-1"><i class="fas fa-crown"></i> Gold Member</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div class="glass-card rounded-2xl p-4 stat-card">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-royal-lavender/10 flex items-center justify-center text-royal-lavender text-lg">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-royal-lavender/60">Total Orders</p>
                    <p class="text-xl font-heading font-semibold text-royal-lavender">{{ $orders->count() }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card rounded-2xl p-4 stat-card">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-royal-lavender/10 flex items-center justify-center text-royal-lavender text-lg">
                    <i class="fas fa-star"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-royal-lavender/60">Points</p>
                    <p class="text-xl font-heading font-semibold text-royal-lavender">{{ auth()->user()->points }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card rounded-2xl p-4 stat-card">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-royal-lavender/10 flex items-center justify-center text-royal-lavender text-lg">
                    <i class="fas fa-user-tag"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-royal-lavender/60">Role</p>
                    <p class="text-xl font-heading font-semibold text-royal-lavender capitalize">{{ auth()->user()->role }}</p>
                </div>
            </div>
        </div>
        <div class="glass-card rounded-2xl p-4 stat-card">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-green-100 flex items-center justify-center text-green-600 text-lg">
                    <i class="fas fa-circle-check"></i>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-wider text-royal-lavender/60">Status</p>
                    <p class="text-xl font-heading font-semibold text-royal-lavender">Active</p>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>