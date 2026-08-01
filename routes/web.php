<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController; // Semicolon add kiya gaya
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;

use App\Models\Product; // Sabse upar ye add karein

Route::get('/', function () {
    $products = App\Models\Product::latest()->get()->map(function($p) {
        // Agar image http se shuru nahi hoti, toh uske aage base URL lagado
        if ($p->image && !str_starts_with($p->image, 'http')) {
            $p->image = asset($p->image);
        }
        return $p;
    });
    return view('welcome', compact('products'));
});

    // Admin Vendors List Route
    Route::get('/admin/vendors', [AdminController::class, 'vendors'])->name('admin.vendors.index');

    // Product Edit, Update, Delete Routes
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
    // Dashboard Route
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Order Route
    Route::post('/place-order', [OrderController::class, 'store'])->name('order.store');


        // Admin Orders Page ka Route
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    // Product Routes (Ab auth group ke andar hain)
        // Admin Orders Routes
    Route::get('/admin/orders', [OrderController::class, 'index'])->name('admin.orders.index');
    
    // --- YEH NAYA ROUTE ADD KAREIN ---
       // Customer My Orders Route
    Route::get('/my-orders', [OrderController::class, 'myOrders'])->name('customer.orders');
    Route::patch('/admin/orders/{order}/status', [OrderController::class, 'updateStatus'])->name('admin.orders.updateStatus');
     Route::get('/products', [ProductController::class, 'index'])->name('products.index');

    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products/store', [ProductController::class, 'store'])->name('products.store');

    // Frontend Pages Routes
    Route::get('/orders', function () {
        return view('orders');
    })->name('orders.index');

    Route::get('/wishlist', function () {
        return view('wishlist');
    })->name('wishlist.index');

    Route::get('/ai/tryon', function () {
        return view('ai.tryon');
    })->name('tryon.index');

    Route::get('/ai/stylist', function () {
        return view('ai.stylist');
    })->name('stylist.index');

    Route::get('/ai/sizepredictor', function () {
        return view('ai.sizepredictor');
    })->name('sizepredictor.index');

    Route::get('/ai/shoplook', function () {
        return view('ai.shoplook');
    })->name('shoplook.index');

    Route::get('/preloved', function () {
        return view('preloved');
    })->name('preloved.index');
    
});