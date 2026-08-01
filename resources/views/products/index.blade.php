<x-app-layout>
    <x-slot name="title">
        All  Products
    </x-slot>

    <div class="flex items-center justify-between mb-6">
        <h2 class="font-heading text-2xl md:text-3xl text-royal-lavender">My Products Inventory</h2>
        <a href="{{ route('products.create') }}" class="btn-hero text-xs px-4 py-2">+ Add New Product</a>
    </div>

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
                        <th class="py-3 px-4 text-royal-lavender font-medium">ID</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Image</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Title</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Category</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Eco Score</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Price</th>
                        <th class="py-3 px-4 text-royal-lavender font-medium">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @if($products->isEmpty())
                        <tr>
                            <td colspan="6" class="py-8 text-center text-royal-lavender/50">No products found. Click "Add New Product" to add one.</td>
                        </tr>
                    @else
                        @foreach($products as $product)
                            <tr class="border-b border-soft-pink/10 hover:bg-blush/20 transition">
                                <td class="py-3 px-4 text-royal-lavender font-semibold">#{{ $product->id }}</td>
                                <td class="py-3 px-4"><img src="{{ $product->image }}" alt="{{ $product->title }}" class="w-12 h-14 object-cover rounded-lg"></td>
                                <td class="py-3 px-4 text-gray-700 font-medium">{{ $product->title }}</td>
                                <td class="py-3 px-4 text-gray-700 capitalize">{{ $product->cat }}</td>
                                <td class="py-3 px-4 text-gray-700">{{ $product->eco }}/10</td>
                                <td class="py-3 px-4 text-gold font-bold">Rs {{ $product->price }}</td>
<td class="py-3 px-4 flex gap-2">
    <a href="{{ route('products.edit', $product->id) }}" class="bg-lav-deep text-white px-3 py-1 rounded-full text-xs hover:bg-lav">Edit</a>
    <form action="{{ route('products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded-full text-xs hover:bg-red-600">Delete</button>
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