@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">

    <div class="flex flex-col md:flex-row gap-6">
        {{-- Product Image --}}
        <div class="md:w-1/2">
            @if($product->images->count() > 0)
                <img src="{{ asset('img/' . $product->images->first()->image) }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-auto object-cover rounded-lg shadow">
            @else
                <img src="{{ asset('img/default.png') }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-auto object-cover rounded-lg shadow">
            @endif
        </div>

        {{-- Product Details --}}
        <div class="md:w-1/2 flex flex-col justify-between">
            <div>
                <h1 class="text-3xl font-bold mb-4">{{ $product->name }}</h1>
                <p class="text-gray-700 mb-4">{{ $product->description }}</p>
                <p class="text-xl font-bold text-red-500 mb-6">${{ number_format($product->price, 2) }}</p>
            </div>

            <form action="{{ route('cart.store', $product->id) }}" method="POST">
                @csrf
                <button type="submit"
                    class="bg-red-500 text-white px-6 py-3 rounded hover:bg-red-600 transition">
                    Add to Cart
                </button>
            </form>
        </div>
    </div>

</div>
@endsection
