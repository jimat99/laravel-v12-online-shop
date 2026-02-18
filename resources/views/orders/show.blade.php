@extends('layouts.shop')

@section('content')

<div class="container mx-auto">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <a href="{{ route('orders.index') }}"
           class="bg-blue-600 text-white font-semibold px-4 py-2 rounded hover:bg-blue-700">
            ← Back to Orders
        </a>

         <h1 class="text-2xl font-bold mb-6">
            Order {{ $order->order_number }}
        </h1>

        <!-- Order Info -->
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
            <p><strong>Total:</strong> Rp {{ number_format($order->total_price) }}</p>
            <p><strong>Date:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
        </div>

        <!-- Shipping Info -->
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="font-bold mb-2 text-lg">Shipping Information</h3>
            <p><strong>Name:</strong> {{ $order->shipping_name }}</p>
            <p><strong>Phone:</strong> {{ $order->shipping_phone }}</p>
            <p><strong>Address:</strong> {{ $order->shipping_address }}</p>
        </div>

        <!-- Items -->
        <div class="bg-white shadow-sm sm:rounded-lg p-6">
            <h3 class="font-semibold mb-4">Items</h3>

            <table class="w-full border">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-2 text-left">Product</th>
                        <th class="p-2 text-left">Price</th>
                        <th class="p-2 text-left">Qty</th>
                        <th class="p-2 text-left">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr class="border-t">
                            <td class="p-2">
                                {{ $item->product->name ?? 'Product deleted' }}
                            </td>
                            <td class="p-2">
                                Rp {{ number_format($item->price) }}
                            </td>
                            <td class="p-2">
                                {{ $item->quantity }}
                            </td>
                            <td class="p-2">
                                Rp {{ number_format($item->subtotal) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection