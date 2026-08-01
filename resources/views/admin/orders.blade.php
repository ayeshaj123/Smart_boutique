<x-app-layout>
    <x-slot name="title">
        All Orders
    </x-slot>

    <div class="mb-6">
        <h2 class="font-heading text-2xl md:text-3xl text-royal-lavender">Placed Orders Management</h2>
        <p class="text-sm text-royal-lavender/60">View and manage all customer orders here.</p>
    </div>

    <!-- Success Message (Ab sahi jagah par hai) -->
    @if(session('success'))
        <div class="mb-4 p-3 rounded-xl bg-green-100 text-green-700 text-sm text-center">
            {{ session('success') }}
        </div>
    @endif

    <div class="glass-card rounded-2xl p-6 animate-fade-up">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-soft-pink/20">
                        <th class="py-3 px-4 text-royal-lavender font-medium">Order ID</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Customer Name</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Phone</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Address</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Total</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Update Status</th>
                    </tr>
                </thead>
                <tbody>
                    @if($orders->isEmpty())
                        <tr>
                            <td colspan="6" class="py-8 text-center text-royal-lavender/50">No orders placed yet.</td>
                        </tr>
                    @else
                        @foreach($orders as $order)
                            <tr class="border-b border-soft-pink/10 hover:bg-blush/20 transition">
                                <td class="py-3 px-4 text-royal-lavender font-semibold">#{{ $order->id }}</td>
                                <td class="py-3 px-4 text-gray-700">{{ $order->shipping_name }}</td>
                                <td class="py-3 px-4 text-gray-700">{{ $order->shipping_phone }}</td>
                                <td class="py-3 px-4 text-gray-700 text-xs">{{ $order->shipping_address }}</td>
                                <td class="py-3 px-4 text-gold font-bold">Rs {{ $order->total_amount }}</td>
                                <td class="py-3 px-4">
                                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH') {{-- Update ke liye PATCH method --}}
                                        <select name="status" onchange="this.form.submit()" class="text-xs px-2 py-1 rounded-lg border border-lav-light/40 bg-white/50 font-kar focus:outline-none focus:border-lav-deep capitalize">
                                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>