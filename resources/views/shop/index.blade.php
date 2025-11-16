@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <h1 class="text-3xl font-bold text-center mb-6 text-gray-800">Shop</h1>
        <p class="text-center text-gray-600 mb-12">
            Explore all digital comics, manga, and manhwa in one place.
        </p>

        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            @forelse($products as $product)
                <div class="bg-white rounded-xl shadow hover:shadow-xl transition overflow-hidden flex flex-col">
                    {{-- Product Image --}}
                    @if($product->images->count() > 0)
                        <img src="{{ asset('img/' . $product->images->first()->image) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-64 object-cover">
                    @else
                        <img src="{{ asset('img/default.png') }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-64 object-cover">
                    @endif

                    <div class="p-4 flex flex-col flex-1">
                        <h2 class="font-semibold text-lg mb-2 text-gray-800">{{ $product->name }}</h2>
                        <p class="text-gray-600 text-sm mb-3 line-clamp-2">{{ $product->description }}</p>
                        <p class="font-bold text-red-500 mb-4">${{ number_format($product->price, 2) }}</p>

                        <div class="flex justify-between items-center mt-auto">
                            <a href="{{ route('products.show', $product->id) }}" 
                               class="text-sm text-blue-600 hover:underline">View</a>

                            <form action="{{ route('cart.store', $product->id) }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="bg-red-500 text-white px-3 py-2 rounded hover:bg-red-600 text-sm transition">
                                    Add to Cart
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-500">No products available yet.</p>
            @endforelse
        </div>

        {{-- Pagination --}}
        <div class="mt-12 flex justify-center">
            {{ $products->links() }}
        </div>

    </div>
</div>
@endsection
