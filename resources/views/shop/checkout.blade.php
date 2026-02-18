@extends('layouts.shop')

@section('content')
    <div class="max-w-7xl mx-auto py-6 px-4">

        <h2 class="text-2xl font-bold mb-6">
            Checkout
        </h2>

        <form action="{{ route('checkout.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block">Name</label>
                <input type="text" name="shipping_name" class="border rounded w-full p-2" required>
            </div>

            <div class="mb-4">
                <label class="block">Phone</label>
                <input type="text" name="shipping_phone" class="border rounded w-full p-2" required>
            </div>

            <div class="mb-4">
                <label class="block">Address</label>
                <textarea name="shipping_address" class="border rounded w-full p-2" required></textarea>
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded">
                Place Order
            </button>

        </form>

    </div>
@endsection