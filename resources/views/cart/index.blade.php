@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">🛒 Your Manga Cart</h1>

    @if(session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    @if(count($cartItems) > 0)
        <form action="{{ route('cart.update') }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="table-responsive">
                <table class="table table-striped align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Comic</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Subtotal</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($cartItems as $id => $item)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if(isset($item['attributes']['image']))
                                        <img src="{{ asset('storage/' . $item['attributes']['image']) }}" alt="{{ $item['name'] }}" class="me-2" style="width:50px;height:50px;object-fit:cover;">
                                    @else
                                        <img src="{{ asset('images/default.png') }}" alt="No Image" class="me-2" style="width:50px;height:50px;object-fit:cover;">
                                    @endif
                                    {{ $item['name'] }}
                                </div>
                            </td>
                            <td>₱{{ number_format($item['price'], 2) }}</td>
                            <td>
                                <input type="number" name="quantity[{{ $id }}]" value="{{ $item['quantity'] }}" min="1" class="form-control" style="width:80px;">
                            </td>
                            <td>₱{{ number_format($item['price'] * $item['quantity'], 2) }}</td>
                            <td>
                                <form action="{{ route('cart.destroy', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">Remove</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                        <tr>
                            <td colspan="3" class="text-end"><strong>Total:</strong></td>
                            <td colspan="2"><strong>₱{{ number_format($total, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between mt-3">
                <button type="submit" class="btn btn-warning">Update Cart 🔄</button>
                <a href="{{ route('checkout.create') }}" class="btn btn-success">Proceed to Checkout 💳</a>
            </div>
        </form>
    @else
        <div class="text-center py-5">
            <h4>Your cart is empty 😢</h4>
            <a href="{{ route('products.index') }}" class="btn btn-primary mt-3">Browse Manga</a>
        </div>
    @endif
</div>
@endsection
