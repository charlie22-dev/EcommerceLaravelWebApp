@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-3xl font-bold mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white shadow rounded p-6 text-center hover:shadow-lg transition">
            <h2 class="text-xl font-semibold mb-2">Manage Products</h2>
            <a href="{{ route('products.index') }}" class="text-red-500 font-medium hover:underline">Go to Products</a>
        </div>

        <div class="bg-white shadow rounded p-6 text-center hover:shadow-lg transition">
            <h2 class="text-xl font-semibold mb-2">Manage Categories</h2>
            <a href="{{ route('categories.index') }}" class="text-red-500 font-medium hover:underline">Go to Categories</a>
        </div>

        <div class="bg-white shadow rounded p-6 text-center hover:shadow-lg transition">
            <h2 class="text-xl font-semibold mb-2">Manage Orders</h2>
            <a href="{{ route('orders.index') }}" class="text-red-500 font-medium hover:underline">Go to Orders</a>
        </div>
    </div>
</div>
@endsection
