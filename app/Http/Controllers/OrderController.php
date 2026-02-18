<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $cart = auth()->user()->cart()->first();

        $orders = auth()->user()
            ->orders()
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders', 'cart'));
    }

    public function show(Order $order)
    {
        // Prevent accessing other users order
        abort_if($order->user_id !== auth()->id(), 403);

        $cart = auth()->user()->cart()->first();

        // Eager loading
        $order->load('items.product');

        return view('orders.show', compact('order', 'cart'));
    }
}
