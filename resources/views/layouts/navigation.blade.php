<nav class="w-64 bg-black text-white flex-shrink-0 p-6">
    <div class="text-2xl font-bold text-red-500 mb-6">ComicVerse</div>

    <ul class="space-y-2">
        <li><a href="{{ url('/') }}" class="block px-4 py-2 hover:bg-red-500 rounded {{ request()->is('/') ? 'bg-red-600' : '' }}">Home</a></li>
        <li><a href="{{ route('products.index') }}" class="block px-4 py-2 hover:bg-red-500 rounded {{ request()->is('products*') ? 'bg-red-600' : '' }}">Shop</a></li>
        <li><a href="{{ route('categories.index') }}" class="block px-4 py-2 hover:bg-red-500 rounded {{ request()->is('categories*') ? 'bg-red-600' : '' }}">Categories</a></li>


        @auth
        @if(auth()->user()->isAdmin())
    <li><a href="{{ route('admin.products.index') }}" class="block px-4 py-2 hover:bg-red-500 rounded {{ request()->is('admin/products*') ? 'bg-red-600' : '' }}">Admin - Products</a></li>
    <li><a href="{{ route('admin.categories.index') }}" class="block px-4 py-2 hover:bg-red-500 rounded {{ request()->is('admin/categories*') ? 'bg-red-600' : '' }}">Admin - Categories</a></li>
@endif
            <li><a href="{{ route('orders.index') }}" class="block px-4 py-2 hover:bg-red-500 rounded {{ request()->is('orders*') ? 'bg-red-600' : '' }}">Orders</a></li>
            <li><a href="{{ route('profile.edit') }}" class="block px-4 py-2 hover:bg-red-500 rounded {{ request()->is('profile*') ? 'bg-red-600' : '' }}">Profile</a></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-red-500 rounded">Logout</button>
                </form>
            </li>
        @else
            <li><a href="{{ route('login') }}" class="block px-4 py-2 hover:bg-red-500 rounded {{ request()->is('login') ? 'bg-red-600' : '' }}">Login</a></li>
            <li><a href="{{ route('register') }}" class="block px-4 py-2 hover:bg-red-500 rounded {{ request()->is('register') ? 'bg-red-600' : '' }}">Register</a></li>
        @endauth
    </ul>
</nav>
