<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Order Successful 🎉
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 text-center">

                    <p class="mb-2">
                        Order Number:
                        <strong>{{ $order->order_number }}</strong>
                    </p>

                    <p class="mb-4">
                        Total:
                        <strong>Rp. {{ number_format($order->total_price, 2) }}</strong>
                    </p>

                    <a href="{{ route('shop.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                        Continue Shopping
                    </a>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>