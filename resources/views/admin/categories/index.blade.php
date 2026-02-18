@extends('admin.layout')

@section('content')
<h1 class="text-2xl font-bold mb-4">Categories</h1>

<a href="{{ route('admin.categories.create') }}"
   class="bg-blue-600 text-white font-semibold px-4 py-2 rounded">
   + Add Category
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
                <th class="p-3 text-left">Name</th>
                <th class="p-3 text-left">Slug</th>
                <th class="p-3 text-right">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $category)
                <tr class="border-t">
                    <td class="p-3">{{ $category->name }}</td>
                    <td class="p-3">{{ $category->slug }}</td>
                    <td class="p-3 text-right space-x-2">
                        <a href="{{ route('admin.categories.edit', $category) }}"
                           class="text-blue-600">Edit</a>

                        <form action="{{ route('admin.categories.destroy', $category) }}"
                              method="POST"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="p-3 text-center">
                        No categories found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">
    {{ $categories->links() }}
</div>

@endsection