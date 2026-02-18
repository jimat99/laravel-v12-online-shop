@extends('admin.layout')

@section('content')

<h1 class="text-2xl font-bold mb-6">Orders</h1>

<form method="GET" class="mb-4">
    <select name="status" onchange="this.form.submit()" class="rounded-lg">
        <option value="">All Status</option>

        @php
            $statuses = ['pending', 'paid', 'shipped', 'completed', 'cancelled'];
        @endphp

        @foreach ($statuses as $status)
            <option 
                value="{{ $status }}" 
                @selected(request('status') === $status)
            >
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
</form>

<div class="bg-white shadow rounded p-6">

<table class="w-full border">
    <thead class="bg-gray-100">
        <tr>
            <th class="p-2 text-left">Order #</th>
            <th class="p-2 text-left">Customer</th>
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
                <td class="p-2">{{ $order->user->name }}</td>
                <td class="p-2">Rp {{ number_format($order->total_price, 2) }}</td>
                <td class="p-2">{{ ucfirst($order->status) }}</td>
                <td class="p-2">{{ $order->created_at->format('d M Y') }}</td>
                <td class="p-2 text-right">
                    <a href="{{ route('admin.orders.show', $order) }}"
                       class="text-blue-600 hover:underline">
                        View
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<div class="mt-4">
    {{ $orders->links() }}
</div>

</div>

@endsection