<?php

namespace App\Http\Controllers;

// App
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use App\Mail\OrderInvoiceMail;

// Illuminate
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart()->with('items.product')->first();
        $this->ensureCartNotEmpty($cart);

        return view('shop.checkout', compact('cart'));
    }

    public function store(Request $request)
    {
        $cart = auth()->user()->cart()->with('items.product')->first();
        $this->ensureCartNotEmpty($cart);

        // Convert database cart items into array.
        $cartItems = $cart->items->mapWithKeys(function ($item) {
            return [$item->product_id => [
                'quantity' => $item->quantity,
                'product' => $item->product,
            ]];
        });

        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:50',
            'shipping_address' => 'required|string',
        ]);

        try {
            $order = DB::transaction(function () use ($request, $cartItems) {
                $totalPrice  = 0;

                // Lock all products in 1 query
                $products = Product::whereIn('id', $cartItems->keys())
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id'); //Re-indexes the collection using id as the key.

                // Validate stock and calculate total price
                foreach ($cartItems as $productId => $item) {
                    $product = $products[$productId] ?? null; 

                    if (!$product) {
                        throw new \Exception('Product not found!');
                    }

                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Stock not enough for {$product->name}!");
                    }

                    $totalPrice += $product->price * $item['quantity'];
                }

                // Create order
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'order_number' => 'ORD-' . strtoupper(Str::random(8)),
                    'total_price' => $totalPrice,
                    'status' => 'pending',
                    'shipping_name' => $request->shipping_name,
                    'shipping_phone' => $request->shipping_phone,
                    'shipping_address' => $request->shipping_address,
                ]);

                // Create order items + reduce stock
                foreach ($cartItems as $productId => $item) {
                    $product = $products[$productId];
                    $subtotal = $product->price * $item['quantity'];
                    
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'price' => $product->price,
                        'quantity' => $item['quantity'],
                        'subtotal' => $subtotal,
                    ]);

                    $product->decrement('stock', $item['quantity']);
                }

                return $order;
            });     
        } catch (\Exception $e) {
            return redirect()->route('cart.index')
                ->with('error', $e->getMessage());
        }
        
        // Clear the cart after successful order
        $cart->items()->delete();

        // Send email after successful order
        Mail::to(auth()->user()->email)
            ->send(new OrderInvoiceMail($order));

        return redirect()->route('checkout.success', $order);
    }

    public function success(Order $order)
    {
        // Prevent accessing other users orders.
        abort_if($order->user_id !== auth()->id(), 403);

        return view('shop.success', compact('order'));
    }

    private function ensureCartNotEmpty($cart)
    {
        if (count($cart->items ?? []) === 0) {
            return redirect()->route('cart.index')
                ->with('error', 'Cart is empty!');
        }
    }
}




// Session Cart
// class CheckoutController extends Controller
// {
//     public function index()
//     {
//         $cart = session()->get('cart', []);

//         if (empty($cart)) {
//             return redirect()->route('cart.index')
//                 ->with('error', 'Cart is empty!');
//         }

//         return view('shop.checkout', compact('cart'));
//     }

//     public function store(Request $request)
//     {
//         $cart = session()->get('cart', []);
        
//         if (empty($cart)) {
//             return redirect()->route('cart.index')
//                 ->with('error', 'Cart is empty!');
//         }

//         $request->validate([
//             'shipping_name' => 'required|string|max:255',
//             'shipping_phone' => 'required|string|max:50',
//             'shipping_address' => 'required|string',
//         ]);

//         try {
//             $order = DB::transaction(function () use ($request, $cart) {
//                 $totalPrice  = 0;

//                 // Lock all products in 1 query
//                 $products = Product::whereIn('id', array_keys($cart))
//                     ->lockForUpdate()
//                     ->get()
//                     ->keyBy('id'); //Re-indexes the collection using id as the key.

//                 // Validate stock
//                 foreach ($cart as $productId => $item) {
//                     $product = $products[$productId] ?? null; 

//                     if (!$product) {
//                         throw new \Exception('Product not found!');
//                     }

//                     if ($product->stock < $item['quantity']) {
//                         throw new \Exception("Stock not enough for {$product->name}!");
//                     }

//                     $totalPrice += $product->price * $item['quantity'];
//                 }

//                 // Create order
//                 $order = Order::create([
//                     'user_id' => auth()->id(),
//                     'order_number' => 'ORD-' . strtoupper(Str::random(8)),
//                     'total_price' => $totalPrice,
//                     'status' => 'pending',
//                     'shipping_name' => $request->shipping_name,
//                     'shipping_phone' => $request->shipping_phone,
//                     'shipping_address' => $request->shipping_address,
//                 ]);

//                 // Create order items + reduce stock
//                 foreach ($cart as $productId => $item) {
//                     $product = $products[$productId];
//                     $subtotal = $product->price * $item['quantity'];
                    
//                     OrderItem::create([
//                         'order_id' => $order->id,
//                         'product_id' => $product->id,
//                         'price' => $product->price,
//                         'quantity' => $item['quantity'],
//                         'subtotal' => $subtotal,
//                     ]);

//                     $product->decrement('stock', $item['quantity']);
//                 }

//                 return $order;
//             });     
//         } catch (\Exception $e) {
//             return redirect()->route('cart.index')
//                 ->with('error', $e->getMessage());
//         }
        

//         session()->forget('cart');

//         return redirect()->route('checkout.success', $order);
//     }

//     public function success(Order $order)
//     {
//         // Prevent accessing other users orders.
//         if ($order->user_id !== auth()->id()) {
//             abort(403);
//         }

//         return view('shop.success', compact('order'));
//     }
// }
