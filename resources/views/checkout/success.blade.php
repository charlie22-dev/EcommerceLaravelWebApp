@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <h1>🎉 Order Placed Successfully!</h1>
    <p>Thank you for your purchase. Your digital comics will be available in <a href="{{ route('orders.index') }}">My Orders</a>.</p>
    <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Continue Shopping 🛒</a>
</div>
@endsection
