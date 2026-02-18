@extends('layouts.shop')

@section('content')

<a href="{{ route('shop.index') }}"
   class="inline-block px-4 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition-colors">
    ← Continue Shopping
</a>

<h1 class="text-2xl font-bold mb-6 mt-6">Your Cart</h1>

@if(session('success'))
    <div class="bg-green-200 p-3 mb-4 rounded">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-200 p-3 mb-4 rounded">
        {{ session('error') }}
    </div>
@endif

@if(count($cart->items ?? []) === 0)
    <div class="bg-white p-6 rounded shadow">
        Your cart is empty.
    </div>
@else

<div class="bg-white p-6 rounded shadow">

    <table class="w-full">
        <thead class="border-b">
            <tr>
                <th class="text-left p-2">Product</th>
                <th class="p-2">Price</th>
                <th class="p-2">Quantity</th>
                <th class="p-2">Subtotal</th>
                <th class="p-2">Action</th>
            </tr>
        </thead>
        <tbody>

        @php $total = 0; @endphp

        @foreach($cart->items as $item)

            @php
                $subtotal = $item->product->price * $item->quantity;
                $total += $subtotal;
            @endphp

            <tr class="border-b">
                <td class="p-2 flex items-center space-x-4">
                    <img src="{{ asset('storage/' . $item->product->image) }}"
                         class="w-16 h-16 object-cover rounded">
                    <span>{{ $item->product->name }}</span>
                </td>

                <td class="p-2 text-center">
                    Rp. {{ number_format($item->product->price, 2) }}
                </td>

                <td class="p-2 text-center">
                    <form action="{{ route('cart.update', $item->id) }}"
                          method="POST"
                          class="flex justify-center">
                        @csrf
                        <input type="number"
                               name="quantity"
                               value="{{ $item->quantity }}"
                               min="1"
                               class="w-16 border rounded p-1 text-center">
                        <button class="ml-2 text-blue-600">
                            Update
                        </button>
                    </form>
                </td>

                <td class="p-2 text-center">
                    Rp. {{ number_format($subtotal, 2) }}
                </td>

                <td class="p-2 text-center">
                    <form action="{{ route('cart.remove', $item) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">
                            Remove
                        </button>
                    </form>
                </td>
            </tr>

        @endforeach

        </tbody>
    </table>

    <div class="mt-6 border-t pt-4 flex justify-between items-end">
        <div></div>

        <div class="flex flex-col items-end">
            <h2 class="text-xl font-bold mb-3">
                Total: Rp. {{ number_format($total, 2) }}
            </h2>

            @auth
                <a href="{{ route('checkout.index') }}"
                   class="bg-blue-600 text-white font-semibold px-6 py-2 rounded hover:bg-blue-700">
                    Proceed to Checkout
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-blue-600 text-white font-semibold px-6 py-2 rounded hover:bg-blue-700">
                    Login to Checkout
                </a>
            @endauth
        </div>
    </div>


</div>

@endif

@endsection







{{-- Session Cart --}}
{{--
@extends('layouts.shop')

@section('content')

<a href="{{ route('shop.index') }}"
   class="inline-block px-4 py-2 bg-blue-600 text-white font-semibold rounded hover:bg-blue-700 transition-colors">
    ← Continue Shopping
</a>

<h1 class="text-2xl font-bold mb-6 mt-6">Your Cart</h1>

@if(session('success'))
    <div class="bg-green-200 p-3 mb-4 rounded">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="bg-red-200 p-3 mb-4 rounded">
        {{ session('error') }}
    </div>
@endif

@if(empty($cart))
    <div class="bg-white p-6 rounded shadow">
        Your cart is empty.
    </div>
@else

<div class="bg-white p-6 rounded shadow">

    <table class="w-full">
        <thead class="border-b">
            <tr>
                <th class="text-left p-2">Product</th>
                <th class="p-2">Price</th>
                <th class="p-2">Quantity</th>
                <th class="p-2">Subtotal</th>
                <th class="p-2">Action</th>
            </tr>
        </thead>
        <tbody>

        @php $total = 0; @endphp

        @foreach($cart as $id => $item)

            @php
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            @endphp

            <tr class="border-b">
                <td class="p-2 flex items-center space-x-4">
                    <img src="{{ asset('storage/' . $item['image']) }}"
                         class="w-16 h-16 object-cover rounded">
                    <span>{{ $item['name'] }}</span>
                </td>

                <td class="p-2 text-center">
                    Rp. {{ number_format($item['price'], 2) }}
                </td>

                <td class="p-2 text-center">
                    <form action="{{ route('cart.update', $id) }}"
                          method="POST"
                          class="flex justify-center">
                        @csrf
                        <input type="number"
                               name="quantity"
                               value="{{ $item['quantity'] }}"
                               min="1"
                               class="w-16 border rounded p-1 text-center">
                        <button class="ml-2 text-blue-600">
                            Update
                        </button>
                    </form>
                </td>

                <td class="p-2 text-center">
                    Rp. {{ number_format($subtotal, 2) }}
                </td>

                <td class="p-2 text-center">
                    <form action="{{ route('cart.remove', $id) }}"
                          method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">
                            Remove
                        </button>
                    </form>
                </td>
            </tr>

        @endforeach

        </tbody>
    </table>

    <div class="mt-6 border-t pt-4 flex justify-between items-end">
        <div></div>

        <div class="flex flex-col items-end">
            <h2 class="text-xl font-bold mb-3">
                Total: Rp. {{ number_format($total, 2) }}
            </h2>

            @auth
                <a href="{{ route('checkout.index') }}"
                   class="bg-blue-600 text-white font-semibold px-6 py-2 rounded hover:bg-blue-700">
                    Proceed to Checkout
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="bg-blue-600 text-white font-semibold px-6 py-2 rounded hover:bg-blue-700">
                    Login to Checkout
                </a>
            @endauth
        </div>
    </div>


</div>

@endif

@endsection
--}}