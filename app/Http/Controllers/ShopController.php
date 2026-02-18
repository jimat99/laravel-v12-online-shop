<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index()
    {
        // Null if user is not authenticated.
        $cart = auth()->user()?->cart()->first();

        $products = Product::with('category')
            ->where('is_active', true)
            ->latest()
            ->paginate(12);
        
        return view('shop.index', compact('products', 'cart'));
    }

    public function show($slug)
    {
        // Null if user is not authenticated.
        $cart = auth()->user()?->cart()->first();

        $product = Product::with('category')
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();
        
        return view('shop.show', compact('product', 'cart'));
    }
}
