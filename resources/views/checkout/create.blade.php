@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">💳 Checkout</h1>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    <div class="row">
        {{-- Shipping Info --}}
        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h4 class="mb-3">Shipping Information</h4>
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="shipping_address" class="form-label">Shipping Address</label>
                        <textarea name="shipping_address" id="shipping_address" class="form-control" rows="5" required>{{ old('shipping_address') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg w-100">Place Order 💳</button>
                </form>
            </div>
        </div>

        {{-- Order Summary --}}
        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h4 class="mb-3">Order Summary</h4>
                <ul class="list-group">
                    @foreach($cartItems as $id => $item)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                @if(isset($item['attributes']['image']))
                                    <img src="{{ asset('storage/' . $item['attributes']['image']) }}" alt="{{ $item['name'] }}" class="me-2" style="width:50px; height:50px; object-fit:cover;">
                                @else
                                    <img src="{{ asset('images/default.png') }}" alt="No Image" class="me-2" style="width:50px; height:50px; object-fit:cover;">
                                @endif
                                <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                            </div>
                            <span>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                        </li>
                    @endforeach
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <strong>Total</strong>
                        <strong>₱{{ number_format($total, 2) }}</strong>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
