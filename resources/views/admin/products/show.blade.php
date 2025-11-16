@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">{{ $product->name }} (Admin View)</h1>
        <a href="{{ route('admin.products.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">Back to Products</a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div>
            @if($product->images->count() > 0)
                <div class="swiper">
                    <div class="swiper-wrapper">
                        @foreach($product->images as $image)
                            <div class="swiper-slide">
                                <img src="{{ asset('img/' . $image->image) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded shadow">
                            </div>
                        @endforeach
                    </div>
                    <div class="swiper-pagination mt-2"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-button-next"></div>
                </div>
            @else
                <img src="{{ asset('img/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded shadow">
            @endif
        </div>

        <div class="flex flex-col justify-center">
            <p class="text-xl font-semibold mb-2">Price: ${{ number_format($product->price, 2) }}</p>
            <p class="text-gray-600 mb-4">{{ $product->description ?? 'No description available.' }}</p>

            <form action="{{ route('cart.store', $product->id) }}" method="POST" class="w-full md:w-auto">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-6 py-3 rounded hover:bg-red-600 transition">Add to Cart</button>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.swiper', {
        slidesPerView: 1,
        spaceBetween: 20,
        loop: true,
        pagination: { el: '.swiper-pagination', clickable: true },
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        breakpoints: { 640: { slidesPerView: 1 }, 1024: { slidesPerView: 1 } }
    });
});
</script>
@endsection
