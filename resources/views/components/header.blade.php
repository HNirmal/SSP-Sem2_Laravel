@php
$user = Auth::user();
@endphp
@if(!$user || !in_array('admin', (array)($user->roles ?? [])))
<header class="bg-white shadow-sm py-4">
    <div class="container mx-auto flex justify-between items-center">
        <div class="flex items-center gap-2">
            <a href="/">
                <img src="{{ asset('logo/Logo.png') }}" alt="Logo" class="h-8 ml-20">
            </a>
        </div>
        <nav class="flex gap-10">
            <a href="/" class="font-medium {{ Request::is('/') ? 'text-red-600 underline underline-offset-4' : 'text-gray-700 hover:text-red-600' }}">Home</a>
            <a href="/products" class="font-medium {{ Request::is('products') ? 'text-red-600 underline underline-offset-4' : 'text-gray-700 hover:text-red-600' }}">Products</a>
            <a href="{{ route('about') }}" class="font-medium {{ Request::is('about') ? 'text-red-600 underline underline-offset-4' : 'text-gray-700 hover:text-red-600' }}">About Us</a>
        </nav>
        <div class="flex items-center justify-end">
            @auth
            <a href="{{ route('cart.index') }}" class="flex items-center px-1 py-2">
                <img src="{{ asset('icons/cart.webp') }}" alt="Cart" class="h-5 w-5 {{ request()->routeIs('cart.index') ? 'filter-red' : '' }}" style="display:inline-block;">
            </a>
            <a href="{{ route('userdashboard.show') }}" class="flex items-center gap-2 px-4 py-2 transition text-gray-700 text-sm font-medium rounded-lg {{ request()->routeIs('userdashboard.show') ? 'underline underline-offset-4' : '' }}" style="font-family: 'Montserrat', sans-serif;">
                <img src="{{ asset('icons/profile.webp') }}" alt="Profile" class="h-5 w-5">
                {{ Auth::user()->name }}
            </a>
            @else
            <a href="{{ route('login') }}" class="flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 hover:border-red-500 hover:bg-gray-50 transition text-gray-700 text-sm font-medium mr-8" style="font-family: 'Montserrat', sans-serif;">
                <img src="{{ asset('icons/profile.webp') }}" alt="Profile" class="h-5 w-5">
                Login / Register
            </a>
            @endauth
        </div>
    </div>
</header>
@endif

<style>
    /* Add this style block at the end of the file or in your CSS */
    .filter-red {
        filter: brightness(0) saturate(100%) invert(17%) sepia(99%) saturate(7496%) hue-rotate(357deg) brightness(97%) contrast(110%);
    }
</style>