<?php

namespace App\Http\Controllers\Admin; // ✅ this line is crucial

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'price' => 'nullable|numeric',
            'category_id' => 'required|exists:categories,id',
            'images.*' => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        // Provide defaults if fields are empty
        $data['name'] = $data['name'] ?? 'Untitled Product ' . rand(100, 999);
        $data['description'] = $data['description'] ?? 'No description available.';
        $data['price'] = $data['price'] ?? 0.00;

        // Create product
        $product = Product::create($data);

        // ✅ Store images in public/img folder
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('img'), $filename);
                $product->images()->create(['image' => $filename]);
            }
        }

        return redirect()->route('admin.products.index')
                         ->with('success', 'Product created successfully!');
    }
}
