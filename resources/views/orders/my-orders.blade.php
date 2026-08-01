<x-guest-layout>
    <div class="flex items-center justify-center p-4 relative z-10 min-h-screen pt-20 pb-10">
        <div class="glass rounded-2xl p-8 md:p-10 w-full max-w-4xl shadow-2xl relative">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-block p-3 rounded-2xl bg-gradient-to-br from-lav/10 to-gold/10 mb-3">
                    <i class="fas fa-box-open text-3xl text-gold"></i>
                </div>
                <h1 class="font-cor font-bold text-3xl text-lav-deep">My Orders</h1>
                <p class="text-sm text-char/60 mt-1 font-kar">Track your placed orders and their status</p>
            </div>

            <!-- Orders List -->
            @if($orders->isEmpty())
                <div class="text-center py-10">
                    <i class="fas fa-shopping-bag text-5xl text-lav-light mb-4"></i>
                    <p class="font-cor text-xl text-char/50">You haven't placed any orders yet.</p>
                    <a href="/" class="btn-h inline-block mt-6 text-sm">Start Shopping</a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($orders as $order)
                        <div class="bg-white/40 rounded-xl p-5 border border-lav-light/30">
                            <div class="flex flex-wrap justify-between items-center mb-3 pb-3 border-b border-lav-light/30">
                                <div>
                                    <p class="font-cor font-bold text-lg text-lav-deep">Order #{{ $order->id }}</p>
                                    <p class="text-xs text-char/50">Placed on: {{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-kar font-bold text-xl text-gold">Rs {{ $order->total_amount }}</p>
                                    @if($order->status == 'processing')
                                        <span class="text-[10px] px-2 py-1 rounded-full bg-yellow-100 text-yellow-700 capitalize">{{ $order->status }}</span>
                                    @elseif($order->status == 'shipped')
                                        <span class="text-[10px] px-2 py-1 rounded-full bg-blue-100 text-blue-700 capitalize">{{ $order->status }}</span>
                                    @elseif($order->status == 'delivered')
                                        <span class="text-[10px] px-2 py-1 rounded-full bg-green-100 text-green-700 capitalize">{{ $order->status }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <!-- Shipping Details -->
                            <div class="text-sm text-char/70 space-y-1">
                                <p><i class="fas fa-user mr-2 text-lav-deep/60"></i> {{ $order->shipping_name }}</p>
                                <p><i class="fas fa-phone mr-2 text-lav-deep/60"></i> {{ $order->shipping_phone }}</p>
                                <p><i class="fas fa-map-marker-alt mr-2 text-lav-deep/60"></i> {{ $order->shipping_address }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
            
            <div class="text-center mt-8">
                <a href="/" class="btn-og text-sm">Back to Home</a>
            </div>
        </div>
    </div>
</x-guest-layout>