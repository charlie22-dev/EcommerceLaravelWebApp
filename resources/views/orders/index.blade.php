@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">🧾 My Orders</h1>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    @if($orders->count() > 0)
        @foreach($orders as $order)
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between">
                    <span>Order #{{ $order->id }} - {{ $order->created_at->format('M d, Y H:i') }}</span>
                    <span>Total: ₱{{ number_format($order->total, 2) }}</span>
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @foreach($order->items as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    @if(isset($item->product->image))
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}" class="me-2" style="width:50px;height:50px;object-fit:cover;">
                                    @endif
                                    <span>{{ $item->product->name }} x {{ $item->quantity }}</span>
                                </div>
                                <div>
                                    <span>₱{{ number_format($item->price * $item->quantity, 2) }}</span>
                                    @if($item->download_path)
                                        <a href="{{ route('orders.download', [$order->id, $item->id]) }}" class="btn btn-sm btn-primary ms-2">Download</a>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endforeach
    @else
        <div class="text-center py-5">
            <h4>No orders placed yet 😢</h4>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Browse Manga</a>
        </div>
    @endif
</div>
@endsection
