<x-app-layout>
<div class="max-w-7xl mx-auto px-4 py-12">
    <h2 class="text-3xl font-bold mb-8 text-center">All Manga</h2>

    @if($products->isEmpty())
        <div class="text-center text-gray-500">No products available.</div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-10">
            @foreach($products as $product)
                <div class="flex flex-col items-center bg-white p-4 rounded-lg shadow hover:shadow-lg transition">
                    <a href="{{ route('products.show', $product->id) }}">
                        <img src="{{ asset('img/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-64 object-cover rounded mb-4">
                    </a>
                    <h3 class="text-xl font-semibold mb-2">{{ $product->name }}</h3>
                    <p class="text-gray-700 mb-4">${{ number_format($product->price, 2) }}</p>

                    <form action="{{ route('cart.store', $product->id) }}" method="POST" class="w-full">
                        @csrf
                        <button type="submit" class="bg-red-500 w-full text-white py-2 rounded hover:bg-red-600 transition">
                            Add to Cart
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
</x-app-layout>
