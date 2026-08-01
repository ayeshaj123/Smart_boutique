<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // --- YEH NAYA FUNCTION ADD KAREIN ---
    public function index()
    {
        $user = auth()->user();
        
        // Agar normal user hai toh wapas home page par bhej do
        if ($user->role === 'user') {
            return redirect('/');
        }

        // Admin/Vendor ko saare orders milenge
        $orders = Order::with('user')->latest()->get();
        
        return view('admin.orders', compact('orders'));
    }
    // ------------------------------------

    // Yeh pehle se mojud hai (Checkout ke liye)
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'total' => 'required|numeric',
            'details.name' => 'required|string',
            'details.phone' => 'required|string',
            'details.address' => 'required|string',
        ]);

        $order = Order::create([
            'user_id' => Auth::id(),
            'items' => $request->items,
            'total_amount' => $request->total,
            'status' => 'processing',
            'shipping_name' => $request->details['name'],
            'shipping_phone' => $request->details['phone'],
            'shipping_address' => $request->details['address'],
        ]);

        return response()->json(['success' => true, 'message' => 'Order Placed Successfully!']);
    }


        // Customer ke apne orders dikhane ke liye
    public function myOrders()
    {
        $user = auth()->user();
        
        // Sirf us user ke orders nikal kar laayenge jo currently login hai
        $orders = Order::where('user_id', $user->id)->latest()->get();
        
        return view('orders.my-orders', compact('orders'));
    }
        // Order Status Update karne ke liye
    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:processing,shipped,delivered'
        ]);

        $order->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }
}