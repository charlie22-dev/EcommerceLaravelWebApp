@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-6 text-center">Add New Product</h1>

    @if ($errors->any())
        <div class="mb-6 p-4 bg-red-100 text-red-700 rounded">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow-md">
        @csrf

        <!-- Product Name -->
        <div class="mb-4">
            <label for="name" class="block text-gray-700 font-semibold mb-2">Product Name</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" 
                   class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label for="description" class="block text-gray-700 font-semibold mb-2">Description</label>
            <textarea name="description" id="description" rows="4" 
                      class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">{{ old('description') }}</textarea>
        </div>

        <!-- Price -->
        <div class="mb-4">
            <label for="price" class="block text-gray-700 font-semibold mb-2">Price</label>
            <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}" 
                   class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
        </div>

        <!-- Category -->
        <div class="mb-4">
            <label for="category_id" class="block text-gray-700 font-semibold mb-2">Category</label>
            <select name="category_id" id="category_id" class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
                <option value="">Select category</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ old('category_id') == $c->id ? 'selected' : '' }}>
                        {{ $c->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- Multiple Product Images -->
        <div class="mb-4">
            <label for="images" class="block text-gray-700 font-semibold mb-2">Product Images</label>
            <input type="file" name="images[]" id="images" multiple accept="image/*" 
                   class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
            <p class="text-gray-500 text-sm mt-1">Upload one or more images for the product.</p>
        </div>

        <!-- Optional File -->
        <div class="mb-6">
            <label for="file" class="block text-gray-700 font-semibold mb-2">Optional File</label>
            <input type="file" name="file" id="file" 
                   class="w-full border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring focus:border-blue-300">
            <p class="text-gray-500 text-sm mt-1">Optional digital file (PDF, ZIP, etc.)</p>
        </div>

        <!-- Submit Button -->
        <button type="submit" class="bg-red-500 text-white px-6 py-3 rounded hover:bg-red-600 transition w-full">
            Add Product
        </button>
    </form>
</div>
@endsection
