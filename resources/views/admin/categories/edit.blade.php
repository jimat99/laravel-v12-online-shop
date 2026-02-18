@extends('admin.layout')

@section('content')

<a href="{{ route('admin.categories.index') }}"
   class="bg-blue-600 text-white font-semibold px-4 py-2 rounded hover:bg-blue-700">
    ← Back
</a>

<h1 class="text-2xl font-bold my-4">Edit Category</h1>

<form action="{{ route('admin.categories.update', $category) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-2">Name</label>
        <input type="text"
               name="name"
               value="{{ old('name', $category->name) }}"
               class="w-full border p-2 rounded">

        @error('name')
            <div class="text-red-600 mt-1">{{ $message }}</div>
        @enderror
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded">
        Update
    </button>
</form>
@endsection