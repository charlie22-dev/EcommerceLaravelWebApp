<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Show all products (home/shop page)
    public function index()
    {
        $products = Product::all();
        return view('home', compact('products'));
    }

    // Show a single product
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }
}
