@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <h1 class="text-4xl font-bold text-center mb-4">Welcome to ComicVerse</h1>
    <p class="text-center text-gray-600 mb-12">Your one-stop shop for digital comics and manga!</p>

    {{-- Swiper Carousel --}}
    <div class="swiper">
        <div class="swiper-wrapper">
            @foreach($products as $product)
                <div class="swiper-slide flex justify-center">
                    <div class="bg-white rounded-lg shadow hover:shadow-lg overflow-hidden w-64">
                        <a href="{{ route('products.show', $product->id) }}">
                            <img 
                                src="{{ asset('img/' . $product->image) }}" 
                                alt="{{ $product->name }}" 
                                class="w-full h-80 object-cover"
                            >
                        </a>
                        <div class="p-4 flex flex-col">
                            <h2 class="text-xl font-semibold mb-2 text-center">{{ $product->name }}</h2>
                            <p class="text-gray-600 text-sm mb-4 text-center">
                                {{ Str::limit($product->description, 80, '...') }}
                            </p>

                            {{-- Add to Cart Button --}}
                            <form action="{{ route('cart.store', $product->id) }}" method="POST" class="mt-auto">
                                @csrf
                                <button type="submit" 
                                    class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 w-full text-center">
                                    Add to Cart - ${{ number_format($product->price, 2) }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="swiper-pagination mt-4"></div>

        {{-- Navigation Arrows --}}
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>

</div>

{{-- Swiper JS --}}
<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const swiper = new Swiper('.swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        pagination: {
            el: '.swiper-pagination',
            clickable: true,
        },
        navigation: {
            nextEl: '.swiper-button-next',
            prevEl: '.swiper-button-prev',
        },
        breakpoints: {
            640: { slidesPerView: 2 },
            1024: { slidesPerView: 3 },
        }
    });
});
</script>
@endsection
