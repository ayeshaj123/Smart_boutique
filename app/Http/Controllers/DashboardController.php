<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'user') {
            return redirect('/');
        }

        // Orders fetch karein
        $orders = Order::with('user')->latest()->get();
        
        // Admin/Vendor ke apne products fetch karein
        $products = Product::where('user_id', $user->id)->latest()->get();

        return view('dashboard', compact('user', 'orders', 'products'));
    }
}