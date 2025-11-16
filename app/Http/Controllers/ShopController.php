<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class ShopController extends Controller
{
    public function index()
    {
        // Eager load images and category
        $products = Product::with('images', 'category')->paginate(12);

        return view('shop.index', compact('products'));
    }

    public function show(Product $product)
    {
        $product->load('images', 'category'); // eager load images
        return view('shop.show', compact('product'));
    }

    public function categories()
    {
        $categories = Category::with('products.images')->get();
        return view('shop.categories', compact('categories'));
    }
}
