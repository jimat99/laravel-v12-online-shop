@extends('layouts.shop')

@section('content')

<h1 class="text-2xl font-bold mb-6">Products</h1>

<div class="grid grid-cols-4 gap-6">

    @foreach($products as $product)
        <div class="bg-white p-4 rounded shadow">
            <img src="{{ asset('storage/' . $product->image) }}"
                 class="w-full h-48 object-cover rounded mb-3">

            <h2 class="font-semibold text-lg">
                {{ $product->name }}
            </h2>

            <p class="text-gray-600 mb-2">
                {{ $product->category->name }}
            </p>

            <p class="font-bold mb-3">
                Rp. {{ number_format($product->price, 2) }}
            </p>

            <a href="{{ route('shop.show', $product->slug) }}"
               class="block bg-blue-600 text-white text-center py-2 rounded">
               View
            </a>
        </div>
    @endforeach

</div>

<div class="mt-6">
    {{ $products->links() }}
</div>

@endsection