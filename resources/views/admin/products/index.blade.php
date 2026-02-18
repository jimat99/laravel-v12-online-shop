@extends('admin.layout')

@section('content')

<h1 class="text-2xl font-bold mb-4">Products</h1>

<a href="{{ route('admin.products.create') }}"
   class="bg-blue-600 text-white font-semibold px-4 py-2 rounded">
   + Add Product
</a>

@if(session('success'))
    <div class="mt-4 bg-green-200 p-3 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="mt-6 bg-white shadow rounded">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-3">Image</th>
                <th class="p-3">Name</th>
                <th class="p-3">Category</th>
                <th class="p-3">Price</th>
                <th class="p-3">Stock</th>
                <th class="p-3">Status</th>
                <th class="p-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr class="border-t">
                <td class="p-3">
                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="w-16 h-16 object-cover rounded">
                </td>
                <td class="p-3">{{ $product->name }}</td>
                <td class="p-3">{{ $product->category->name }}</td>
                <td class="p-3">{{ $product->price }}</td>
                <td class="p-3">{{ $product->stock }}</td>
                <td class="p-3">
                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                </td>
                <td class="p-3 text-right space-x-2">
                    <a href="{{ route('admin.products.edit', $product) }}"
                       class="text-blue-600">Edit</a>

                    <form action="{{ route('admin.products.destroy', $product) }}"
                          method="POST"
                          class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="p-3 text-center">
                    No products found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $products->links() }}
</div>

@endsection