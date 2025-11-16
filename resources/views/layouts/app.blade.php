<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ComicVerse') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-gray-100">

    @php
        // Pages that should not show sidebar
        $guestPages = ['login', 'register', 'password.request', 'password.reset'];
    @endphp

    @if (!in_array(Route::currentRouteName(), $guestPages))
        {{-- Sidebar layout --}}
        <div class="flex min-h-screen">
            {{-- Sidebar --}}
            @include('layouts.navigation')

            {{-- Main content --}}
            <main class="flex-1 p-6">
                @isset($header)
                    <header class="bg-white shadow mb-6">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                @yield('content')
            </main>
        </div>
    @else
        {{-- Guest layout (centered form) --}}
        <div class="flex min-h-screen items-center justify-center">
            <main class="w-full max-w-md p-6 bg-white rounded shadow">
                @yield('content')
            </main>
        </div>
    @endif

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
