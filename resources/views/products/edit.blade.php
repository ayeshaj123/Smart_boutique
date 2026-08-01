<x-app-layout>
    <x-slot name="title">
        Edit Product
    </x-slot>

    <div class="max-w-3xl mx-auto">
        <div class="text-center mb-8">
            <div class="inline-block p-3 rounded-2xl bg-gradient-to-br from-lav/10 to-gold/10 mb-3">
                <i class="fas fa-edit text-3xl text-gold"></i>
            </div>
            <h2 class="font-heading text-3xl font-semibold text-lav-deep">Edit Product</h2>
            <p class="text-sm text-char/60 mt-1 font-kar">Update the details of {{ $product->title }}</p>
        </div>

        <div class="glass rounded-2xl p-8 md:p-10 shadow-xl">
            <form method="POST" action="{{ route('products.update', $product->id) }}" class="space-y-5">
                @csrf
                @method('PUT') {{-- Update ke liye PUT method zaroori hai --}}

                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Product Title</label>
                    <input type="text" name="title" required value="{{ $product->title }}" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Price (Rs)</label>
                        <input type="number" name="price" required value="{{ $product->price }}" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Eco (1-10)</label>
                        <input type="number" name="eco" required min="1" max="10" value="{{ $product->eco }}" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Category</label>
                    <select name="cat" required class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm">
                        <option value="kurta" {{ $product->cat == 'kurta' ? 'selected' : '' }}>Kurta</option>
                        <option value="saree" {{ $product->cat == 'saree' ? 'selected' : '' }}>Saree</option>
                        <option value="dress" {{ $product->cat == 'dress' ? 'selected' : '' }}>Dress</option>
                        <option value="ensemble" {{ $product->cat == 'ensemble' ? 'selected' : '' }}>Ensemble</option>
                        <option value="accessory" {{ $product->cat == 'accessory' ? 'selected' : '' }}>Accessory</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Image URL</label>
                    <input type="url" name="image" required value="{{ $product->image }}" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Description</label>
                    <textarea name="desc" rows="3" class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm">{{ $product->desc }}</textarea>
                </div>

                <div class="flex gap-4 pt-2">
                    <button type="submit" class="btn-h flex-1 text-center block">Update Product</button>
                    <a href="{{ route('products.index') }}" class="btn-og text-center block px-6 py-3">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>