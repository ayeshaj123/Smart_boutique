<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // Admin ko saare vendors dikhane ke liye
    public function vendors()
    {
        $vendors = User::where('role', 'vendor')->latest()->get();
        return view('admin.vendors', compact('vendors'));
    }
}