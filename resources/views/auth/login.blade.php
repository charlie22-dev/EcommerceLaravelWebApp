@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-black px-4">
    <!-- Login Card: match register size -->
    <div class="w-full max-w-md bg-gray-900 p-8 rounded-lg shadow-lg">
        <h2 class="text-2xl font-bold mb-6 text-center text-white">Log in to Your Account</h2>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-white" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="mb-4">
                <x-input-label for="email" :value="__('Email')" class="text-white" />
                <x-text-input 
                    id="email" 
                    class="block mt-1 w-full border-gray-300 rounded px-3 py-2 focus:border-red-500 focus:ring-red-500 bg-gray-800 text-white" 
                    type="email" 
                    name="email"
                    :value="old('email')" 
                    required 
                    autofocus 
                    autocomplete="username" 
                />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
            </div>

            <!-- Password -->
            <div class="mb-4">
                <x-input-label for="password" :value="__('Password')" class="text-white" />
                <x-text-input 
                    id="password" 
                    class="block mt-1 w-full border-gray-300 rounded px-3 py-2 focus:border-red-500 focus:ring-red-500 bg-gray-800 text-white" 
                    type="password"
                    name="password" 
                    required 
                    autocomplete="current-password" 
                />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
            </div>

            <!-- Remember Me -->
            <div class="flex items-center mb-4">
                <input id="remember_me" type="checkbox" name="remember" 
                       class="h-4 w-4 text-red-500 border-gray-300 rounded focus:ring-red-500">
                <label for="remember_me" class="ml-2 block text-sm text-white">
                    {{ __('Remember me') }}
                </label>
            </div>

            <!-- CAPTCHA -->
            <div class="mb-4">
                {!! NoCaptcha::display() !!}
                @if ($errors->has('g-recaptcha-response'))
                    <span class="text-sm text-red-500">
                        <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                    </span>
                @endif
                {!! NoCaptcha::renderJs() !!}
            </div>

            <!-- Actions -->
            <div class="flex flex-col sm:flex-row items-center justify-between mt-6 gap-3">
                @if (Route::has('password.request'))
                    <a class="text-sm text-gray-300 hover:text-red-500" 
                       href="{{ route('password.request') }}">
                        {{ __('Forgot your password?') }}
                    </a>
                @endif

                <x-primary-button class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded w-full sm:w-auto">
                    {{ __('Log in') }}
                </x-primary-button>
            </div>
        </form>

        <!-- Optional Register Link -->
        <p class="mt-6 text-center text-gray-300">
            Don't have an account? 
            <a href="{{ route('register') }}" class="text-red-500 hover:underline">Sign up</a>
        </p>
    </div>
</div>
@endsection
