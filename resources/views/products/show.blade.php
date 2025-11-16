@extends('layouts.app')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12 flex flex-col md:flex-row items-center gap-10">
    <div class="md:w-1/2">
        <!-- Swiper Carousel for multiple images -->
        <div class="swiper">
            <div class="swiper-wrapper">
                @foreach($product->images as $image)
                    <div class="swiper-slide">
                        <img src="{{ asset('img/' . $image->image) }}" alt="{{ $product->name }}" class="w-full h-64 object-cover rounded">
                    </div>
                @endforeach
            </div>

            <div class="swiper-pagination"></div>
            <div class="swiper-button-prev"></div>
            <div class="swiper-button-next"></div>
        </div>
    </div>

    <div class="md:w-1/2 flex flex-col items-center md:items-start text-center md:text-left">
        <h1 class="text-4xl font-bold mb-4">{{ $product->name }}</h1>
        <p class="text-2xl text-gray-800 mb-4">${{ number_format($product->price, 2) }}</p>
        <p class="text-gray-600 mb-6">{{ $product->description ?? 'No description available.' }}</p>

        <form action="{{ route('cart.store', $product->id) }}" method="POST" class="w-full md:w-auto mb-6">
            @csrf
            <button type="submit" class="bg-red-500 text-white px-6 py-3 rounded hover:bg-red-600 transition">
                Add to Cart
            </button>
        </form>

        <!-- Story Section -->
        <div class="bg-gray-100 p-6 rounded w-full mt-6">
            <h2 class="text-2xl font-semibold mb-2">Story</h2>
            <p class="text-gray-700">
                @if($product->name == 'Naruto Vol.1')
                    Follow Naruto Uzumaki, a spirited young ninja with dreams of becoming the Hokage of his village. Witness his journey of friendship, courage, and self-discovery as he battles powerful enemies and uncovers the secrets of his past.
                @elseif($product->name == 'One Piece Vol.1')
                    Join Monkey D. Luffy and his crew of adventurous pirates as they search for the legendary One Piece treasure. Full of action, humor, and dreams, this story is a voyage across the vast and mysterious Grand Line.
                @elseif($product->name == 'Attack on Titan Vol.1')
                    In a world besieged by giant Titans, humanity fights for survival behind massive walls. Follow Eren Yeager and his friends as they uncover dark secrets and face epic battles that could change their world forever.
                @elseif($product->name == 'My Hero Academia Vol.1')
                    In a society where almost everyone has superpowers, Izuku Midoriya dreams of becoming the greatest hero despite being born without powers. Experience his trials, determination, and heroism in this thrilling story of courage and friendship.
                @elseif($product->name == 'Demon Slayer Vol.1')
                    Tanjiro Kamado's peaceful life is shattered when his family is attacked by demons. Follow him on a journey of vengeance, hope, and courage as he trains to become a Demon Slayer and protect humanity from terrifying foes.
                @elseif($product->name == 'Dragon Ball Vol.1')
                    Goku embarks on an epic adventure to find the mystical Dragon Balls. Along the way, he meets friends and foes, faces incredible battles, and grows stronger in his quest to become the ultimate martial artist.
                @else
                    No story available for this product.
                @endif
            </p>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    new Swiper('.swiper', {
        slidesPerView: 1,
        loop: true,
        pagination: { el: '.swiper-pagination', clickable: true },
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        breakpoints: { 640: { slidesPerView: 2 }, 1024: { slidesPerView: 3 } }
    });
});
</script>
@endsection
