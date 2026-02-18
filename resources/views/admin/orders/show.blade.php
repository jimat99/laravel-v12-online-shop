@extends('admin.layout')

@section('content')

<a href="{{ route('admin.orders.index') }}"
   class="bg-blue-600 text-white font-semibold px-4 py-2 rounded hover:bg-blue-700">
    ← Back
</a>

<h1 class="text-2xl font-bold my-4">
    Order {{ $order->order_number }}
</h1>

@if(session('success'))
    <div class="bg-green-200 p-3 mb-4 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded p-6 mb-6">

    <p><strong>User:</strong> {{ $order->user->name }}</p>
    <p><strong>Total:</strong> Rp {{ number_format($order->total_price) }}</p>
    <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
    <p><strong>Paid At:</strong> {{ $order->paid_at ?? '-' }}</p>

</div>

<div class="bg-white shadow rounded p-6 mb-6">
    <h2 class="font-semibold mb-4">Update Status</h2>

    <form method="POST" action="{{ route('admin.orders.update', $order) }}">
        @csrf
        @method('PUT')

        @php
            $statuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];
        @endphp

        <select name="status" class="rounded-lg">
            @foreach ($statuses as $status)
                <option 
                    value="{{ $status }}" 
                    @selected($order->status === $status)
                >
                    {{ ucfirst($status) }}
                </option>
            @endforeach
        </select>

        <button class="bg-blue-600 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>
</div>

<div class="bg-white shadow rounded p-6">

    <h2 class="font-semibold mb-4">Items</h2>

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
                        {{ $item->product->name ?? 'Deleted Product' }}
                    </td>
                    <td class="p-2">Rp {{ number_format($item->price) }}</td>
                    <td class="p-2">{{ $item->quantity }}</td>
                    <td class="p-2">Rp {{ number_format($item->subtotal) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection