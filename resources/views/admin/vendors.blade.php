<x-app-layout>
    <x-slot name="title">
        All Vendors
    </x-slot>

    <div class="mb-6">
        <h2 class="font-heading text-2xl md:text-3xl text-royal-lavender">Registered Vendors</h2>
        <p class="text-sm text-royal-lavender/60">View all sellers registered on your platform.</p>
    </div>

    <div class="glass-card rounded-2xl p-6 animate-fade-up">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-soft-pink/20">
                        <th class="py-3 px-4 text-royal-lavender font-medium">ID</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Vendor Name</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Email</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Points</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if($vendors->isEmpty())
                        <tr>
                            <td colspan="5" class="py-8 text-center text-royal-lavender/50">No vendors registered yet.</td>
                        </tr>
                    @else
                        @foreach($vendors as $vendor)
                            <tr class="border-b border-soft-pink/10 hover:bg-blush/20 transition">
                                <td class="py-3 px-4 text-royal-lavender font-semibold">#{{ $vendor->id }}</td>
                                <td class="py-3 px-4 text-gray-700 font-medium">{{ $vendor->name }}</td>
                                <td class="py-3 px-4 text-gray-700">{{ $vendor->email }}</td>
                                <td class="py-3 px-4 text-gold font-bold">{{ $vendor->points }}</td>
                                <td class="py-3 px-4">
                                    <span class="text-[10px] px-2 py-0.5 rounded-full bg-green-100 text-green-700">Active</span>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>