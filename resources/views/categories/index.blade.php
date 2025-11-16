@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-12">
    <h1 class="text-4xl font-bold mb-8 text-center">Categories</h1>

    @foreach($categories as $category)
        <div class="mb-12">
            <h2 class="text-2xl font-semibold mb-4">{{ $category->name }}</h2>

            @if($category->products->count() > 0)
                @foreach($category->products as $product)
                    <div class="mb-8">
                        <h3 class="text-xl font-semibold mb-4">{{ $product->name }}</h3>

                        @if($product->images->count() > 0)
                            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
                                @foreach($product->images as $image)
                                    <div class="relative border rounded-lg overflow-hidden shadow hover:shadow-lg transition">
                                        <a href="{{ route('products.show', $product->id) }}">
                                            <img src="{{ asset('img/' . $image->image) }}" 
                                                 alt="{{ $product->name }}" 
                                                 class="w-full h-48 object-cover">
                                            
                                            <!-- Hover overlay -->
                                            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 hover:opacity-100 flex flex-col justify-center items-center text-white transition">
                                                <h4 class="font-semibold text-lg">{{ $product->name }}</h4>
                                                <p class="text-sm mt-1">${{ number_format($product->price, 2) }}</p>
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500">No images for this product.</p>
                        @endif
                    </div>
                @endforeach
            @else
                <p class="text-gray-500">No products available in this category.</p>
            @endif
        </div>
    @endforeach
</div>
@endsection
