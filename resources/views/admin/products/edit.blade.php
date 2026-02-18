@extends('admin.layout')

@section('content')

<a href="{{ route('admin.products.index') }}"
   class="bg-blue-600 text-white font-semibold px-4 py-2 rounded hover:bg-blue-700">
    ← Back
</a>

<h1 class="text-2xl font-bold my-4">Edit Product</h1>

<form action="{{ route('admin.products.update', $product) }}"
      method="POST"
      enctype="multipart/form-data"
      class="bg-white p-6 rounded shadow space-y-6">

    @csrf
    @method('PUT')

    {{-- Category --}}
    <div>
        <label class="block mb-2 font-medium">Category</label>
        <select name="category_id"
                class="w-full border p-2 rounded">
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="text-red-600 mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Name --}}
    <div>
        <label class="block mb-2 font-medium">Product Name</label>
        <input type="text"
               name="name"
               value="{{ old('name', $product->name) }}"
               class="w-full border p-2 rounded">
        @error('name')
            <div class="text-red-600 mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Description --}}
    <div>
        <label class="block mb-2 font-medium">Description</label>
        <textarea name="description"
                  rows="4"
                  class="w-full border p-2 rounded">{{ old('description', $product->description) }}</textarea>
        @error('description')
            <div class="text-red-600 mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Price --}}
    <div>
        <label class="block mb-2 font-medium">Price</label>
        <input type="number"
               name="price"
               step="0.01"
               value="{{ old('price', $product->price) }}"
               class="w-full border p-2 rounded">
        @error('price')
            <div class="text-red-600 mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Stock --}}
    <div>
        <label class="block mb-2 font-medium">Stock</label>
        <input type="number"
               name="stock"
               value="{{ old('stock', $product->stock) }}"
               class="w-full border p-2 rounded">
        @error('stock')
            <div class="text-red-600 mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Image --}}
    <div>
        <label class="block mb-2 font-medium">Product Image</label>

        @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}"
                 class="w-32 h-32 object-cover rounded mb-3">
        @endif

        <input type="file"
               name="image"
               class="w-full border p-2 rounded">

        @error('image')
            <div class="text-red-600 mt-1">{{ $message }}</div>
        @enderror
    </div>

    {{-- Active --}}
    <div class="flex items-center space-x-2">
        <input type="checkbox"
               name="is_active"
               value="1"
               {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
        <label>Active</label>
    </div>

    <button class="bg-blue-600 text-white px-6 py-2 rounded">
        Update Product
    </button>

</form>

@endsection