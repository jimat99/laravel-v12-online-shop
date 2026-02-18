<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\CartItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart()->with('items.product')->first();

        return view('shop.cart', compact('cart'));
    }

    public function add(Request $request, Product $product) 
    {
        $cart = auth()->user()->cart()->firstOrCreate([]);

        $item = $cart->items()
            ->where('product_id', $product->id)
            ->first();

        if ($item) {
            $item->increment('quantity');
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => 1,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart!');
    }

    public function update(Request $request, CartItem $item)
    {
        // Prevent accessing other users cart
        abort_if($item->cart->user_id !== auth()->id(), 403);

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $item->update(['quantity' => $request->quantity]);

        return redirect()->route('cart.index')
            ->with('success', 'Cart updated!');
    }

    public function remove(CartItem $item)
    {
        // Prevent accessing other users cart
        abort_if($item->cart->user_id !== auth()->id(), 403);

        $item->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Cart item removed!');
    }
}




// Session Cart
// class CartController extends Controller
// {
//     public function index()
//     {
//         $cart = session()->get('cart', []);

//         return view('shop.cart', compact('cart'));
//     }

//     public function add(Request $request, Product $product) 
//     {
//         if (!$product->is_active || $product->stock < 1){
//             return back()->with('error', 'Product unavailable!');
//         }

//         $cart = session()->get('cart', []);

//         if (isset($cart[$product->id])) {
//             $cart[$product->id]['quantity']++;
//         } else {
//             $cart[$product->id] = [
//                 'name' => $product->name,
//                 'price' => $product->price,
//                 'quantity' => 1,
//                 'image' => $product->image,
//             ];
//         }

//         session()->put('cart', $cart);

//         return redirect()->route('cart.index')
//             ->with('success', 'Product added to cart!');
//     }

//     public function update(Request $request, Product $product)
//     {
//         $cart = session()->get('cart', []);

//         if (isset($cart[$product->id])) {
//             $quantity = max(1, (int) $request->quantity);
//             $cart[$product->id]['quantity'] = $quantity;

//             session()->put('cart', $cart);
//         }

//         return back()->with('success', 'Cart updated!');
//     }

//     public function remove($id)
//     {
//         $cart = session()->get('cart', []);

//         unset($cart[$id]);

//         session()->put('cart', $cart);

//         return back()->with('success', 'Cart item removed!');
//     }
// }