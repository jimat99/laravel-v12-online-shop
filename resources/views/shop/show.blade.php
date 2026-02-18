@extends('layouts.shop')

@section('content')

<div class="bg-white p-6 rounded shadow grid grid-cols-2 gap-8">

    <div>
        <img src="{{ asset('storage/' . $product->image) }}"
             class="w-full rounded">
    </div>

    <div>
        <h1 class="text-3xl font-bold mb-4">
            {{ $product->name }}
        </h1>

        <p class="text-gray-600 mb-4">
            Category: {{ $product->category->name }}
        </p>

        <p class="text-xl font-bold mb-4">
            Rp. {{ number_format($product->price, 2) }}
        </p>

        <p class="mb-6">
            {{ $product->description }}
        </p>

        <p class="mb-4">
            Stock: {{ $product->stock }}
        </p>

        {{-- Cart button (next step) --}}
        <form action="{{ route('cart.add', $product) }}" method="POST">
            @csrf
            <button class="bg-blue-600 text-white font-semibold px-4 py-2 rounded hover:bg-blue-700">
                Add to Cart
            </button>
        </form>

        <div class="mt-3">
            <a href="{{ route('shop.index') }}"
               class="bg-blue-600 text-white font-semibold px-4 py-2 rounded hover:bg-blue-700">
                ← Back to Products
            </a>
        </div>
    </div>
</div>

@endsection