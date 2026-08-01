<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Yeh function list dikhane ke liye hai
    public function index()
    {
        $user = auth()->user();
        $products = ($user->role === 'admin') ? Product::latest()->get() : Product::where('user_id', $user->id)->latest()->get();
        return view('products.index', compact('products'));
    }

    // Yeh form dikhane ke liye hai
    public function create()
    {
        return view('products.create');
    }
      public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048', // File validation
            'cat' => 'required|string',
            'eco' => 'required|integer',
            'desc' => 'nullable|string',
        ]);

        // Image ko save karne ka tareeqa
        $imagePath = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images/products'), $imageName); // public/images/products mein save hoga
            $imagePath = 'images/products/' . $imageName;
        }

        Product::create([
            'user_id' => auth()->id(),
            'title' => $request->title,
            'price' => $request->price,
            'image' => $imagePath,
            'cat' => $request->cat,
            'eco' => $request->eco,
            'desc' => $request->desc,
        ]);

        return redirect()->route('products.index')->with('success', 'Product Added Successfully!');
    }
        // Edit Form Dikhane ke liye
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Update karne ke liye
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'title' => 'required|string',
            'price' => 'required|numeric',
            'image' => 'required|url',
            'cat' => 'required|string',
            'eco' => 'required|integer',
            'desc' => 'nullable|string',
        ]);

        $product->update([
            'title' => $request->title,
            'price' => $request->price,
            'image' => $request->image,
            'cat' => $request->cat,
            'eco' => $request->eco,
            'desc' => $request->desc,
        ]);

        return redirect()->route('products.index')->with('success', 'Product Updated Successfully!');
    }

    // Delete karne ke liye
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Product Deleted Successfully!');
    }
}