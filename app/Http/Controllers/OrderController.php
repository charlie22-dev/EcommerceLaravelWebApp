<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    // Show all orders of the authenticated user
    public function index()
    {
        $orders = Order::with('items.product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('orders.index', compact('orders'));
    }

    // Download a specific order item (digital file)
    public function download($orderId, $itemId)
    {
        $orderItem = OrderItem::where('order_id', $orderId)
            ->where('id', $itemId)
            ->firstOrFail();

        if (!$orderItem->download_path || !Storage::exists($orderItem->download_path)) {
            return redirect()->back()->with('error', 'File not available for download.');
        }

        return Storage::download($orderItem->download_path, $orderItem->product->name . '.zip');
    }
}
