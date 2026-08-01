<x-app-layout>
    <x-slot name="title">
        Add New Product
    </x-slot>

    <div class="flex items-center justify-center p-4 relative z-10 min-h-screen pt-20 pb-10">
        <!-- Form Card (Bilkul Register page jaisa) -->
        <div class="glass rounded-2xl p-8 md:p-10 w-full max-w-md shadow-2xl relative">
            
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-block p-3 rounded-2xl bg-gradient-to-br from-lav/10 to-gold/10 mb-3">
                    <i class="fas fa-crown text-3xl text-gold"></i>
                </div>
                <h1 class="font-cor font-bold text-3xl text-lav-deep">Add Product</h1>
                <p class="text-sm text-char/60 mt-1 font-kar">List a new item in your boutique</p>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-4 p-3 rounded-xl bg-green-100 text-green-700 text-sm text-center animate-fade-up">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Product Title -->
                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Product Title</label>
                    <input type="text" name="title" required placeholder="e.g., Royal Blue Silk Saree" 
                           class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" required>
                </div>

                <!-- Price & Eco Score -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Price (Rs)</label>
                        <input type="number" name="price" required placeholder="4500" 
                               class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Eco (1-10)</label>
                        <input type="number" name="eco" required min="1" max="10" placeholder="8" 
                               class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm" required>
                    </div>
                </div>

                <!-- Category -->
                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Category</label>
                    <select name="cat" required 
                            class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm">
                        <option value="kurta">Kurta</option>
                        <option value="saree">Saree</option>
                        <option value="dress">Dress</option>
                        <option value="ensemble">Ensemble</option>
                        <option value="accessory">Accessory</option>
                    </select>
                </div>

                <!-- Image Upload (Choose File) -->
                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Upload Image</label>
                    <input type="file" name="image" required class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep outline-none font-kar text-sm file:mr-3 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:bg-lav-deep file:text-white hover:file:bg-lav cursor-pointer">
                </div>

                <!-- Description -->
                <div>
                    <label class="block text-sm font-medium text-char/70 mb-1.5 font-kar">Description</label>
                    <textarea name="desc" rows="3" placeholder="Fabric, fit, and care details..." 
                              class="w-full px-4 py-3 rounded-xl bg-white/50 border border-lav-light/40 focus:border-lav-deep focus:ring-1 focus:ring-lav-deep outline-none font-kar text-sm"></textarea>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-h w-full text-center block mt-2">
                    Add Product
                </button>
                
                <p class="text-center text-sm text-char/60 mt-4 font-kar">
                    <a href="{{ route('products.index') }}" class="text-lav-deep font-semibold hover:underline">Back to Inventory</a>
                </p>
            </form>
        </div>
    </div>
</x-app-layout>