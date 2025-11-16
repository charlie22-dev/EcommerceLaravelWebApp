<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;

class CheckoutController extends Controller
{
    // Show the checkout page
    public function create()
    {
        $cartItems = Cart::content(); // ✅ correct method
        $total = Cart::total();       // ✅ correct method

        if ($cartItems->isEmpty()) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty.');
        }

        return view('checkout.create', compact('cartItems', 'total'));
    }

    // Process the order and save to DB
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|max:1000',
        ]);

        $cartItems = Cart::content();

        if ($cartItems->isEmpty()) {
            return redirect()->route('products.index')->with('error', 'Your cart is empty.');
        }

        DB::transaction(function () use ($request, $cartItems) {
            $order = Order::create([
                'user_id' => Auth::id(),
                'shipping_address' => $request->shipping_address,
                'total' => floatval(str_replace(',', '', Cart::total())),
                'status' => 'paid',
            ]);

            foreach ($cartItems as $item) {
                $product = Product::find($item->id);

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->id,
                    'quantity' => $item->qty,
                    'price' => $item->price,
                    'download_path' => $product->file_path ?? null,
                ]);
            }

            Cart::destroy();
        });

        return redirect()->route('checkout.success')->with('success', 'Order placed successfully!');
    }

    // Show success page
    public function success()
    {
        return view('checkout.success');
    }
}
