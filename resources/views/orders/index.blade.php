@extends('layouts.shop')

@section('content')

<div class="container mx-auto">
    <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <a href="{{ route('shop.index') }}"
           class="bg-blue-600 text-white font-semibold px-4 py-2 rounded hover:bg-blue-700">
            ← Back to Products
        </a>

        <h1 class="text-2xl font-bold mb-6">
            My Orders
        </h1>
        
        <div class="bg-white shadow-sm sm:rounded-lg p-6">

            @if($orders->isEmpty())
                <p>You have no orders yet.</p>
            @else
                <table class="w-full border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-2 text-left">Order #</th>
                            <th class="p-2 text-left">Total</th>
                            <th class="p-2 text-left">Status</th>
                            <th class="p-2 text-left">Date</th>
                            <th class="p-2 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                            <tr class="border-t">
                                <td class="p-2">{{ $order->order_number }}</td>
                                <td class="p-2">Rp {{ number_format($order->total_price) }}</td>
                                <td class="p-2">
                                    <span class="px-2 py-1 text-sm rounded bg-gray-200">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td class="p-2">
                                    {{ $order->created_at->format('d M Y') }}
                                </td>
                                <td class="p-2 text-right">
                                    <a href="{{ route('orders.show', $order) }}"
                                       class="text-blue-600 hover:underline">
                                        View Detail
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>
    </div>
</div>
@endsection