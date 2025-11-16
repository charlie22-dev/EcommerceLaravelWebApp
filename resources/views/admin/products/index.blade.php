@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Products (Admin)</h1>
        <a href="{{ route('admin.products.create') }}" class="bg-red-500 text-white px-4 py-2 rounded">Create Product</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($products as $product)
            <div class="bg-white rounded-lg shadow p-4">
                <img src="{{ asset('img/' . $product->image) }}" alt="" class="w-full h-48 object-cover mb-3">
                <h2 class="font-semibold">{{ $product->name }}</h2>
                <p class="text-sm text-gray-600">{{ Str::limit($product->description, 80) }}</p>
                <div class="mt-3 flex space-x-2">
                    <a href="{{ route('admin.products.edit', $product->id) }}" class="px-3 py-1 bg-yellow-400 rounded text-white">Edit</a>
                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Delete?')">
                        @csrf
                        @method('DELETE')
                        <button class="px-3 py-1 bg-red-500 rounded text-white">Delete</button>
                    </form>
                    <a href="{{ route('admin.products.show', $product->id) }}" class="px-3 py-1 bg-blue-500 rounded text-white">View</a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
</div>
@endsection
