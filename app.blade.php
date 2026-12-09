<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Maison Rosé — Women’s Fashion')</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap{{ app()->getLocale() === 'ar' ? '.rtl' : '' }}.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;1,500&family=Jost:wght@300;400;500&family=Cairo:wght@400;600&display=swap" rel="stylesheet">
<link href="{{ asset('css/maison.css') }}" rel="stylesheet">
</head>
<body>
<div class="top">{{ __('FREE SHIPPING ON ORDERS OVER 3,000 EGP · NEW SPRING COLLECTION') }}</div>
<nav class="mnav">
  <a class="logo" href="{{ route('home') }}">Maison <span>Rosé</span></a>
  <ul>
    <li><a href="{{ route('shop') }}">{{ __('Shop') }}</a></li>
    <li><a href="{{ route('shop', ['sort' => 'newest']) }}">{{ __('New') }}</a></li>
    <li><a href="{{ route('shop', ['sort' => 'popular']) }}">{{ __('Best Sellers') }}</a></li>
  </ul>
  <form action="{{ route('shop') }}" class="nsearch"><input name="search" placeholder="{{ __('Search dresses…') }}" value="{{ request('search') }}"></form>
  <div class="ulinks">
    <a href="{{ route('lang', app()->getLocale() === 'ar' ? 'en' : 'ar') }}">{{ app()->getLocale() === 'ar' ? 'English' : 'العربية' }}</a>
    @auth
      @if(auth()->user()->isAdmin())<a href="/admin">{{ __('Admin') }}</a>@endif
      <a href="{{ route('wishlist') }}">{{ __('♥ Wishlist') }}</a>
      <a href="{{ route('cart') }}">{{ __('Cart') }} ({{ auth()->user()->cartItems()->sum('quantity') }})</a>
      <a href="{{ route('account') }}">{{ auth()->user()->name }}</a>
      <form method="POST" action="{{ route('logout') }}" class="d-inline">@csrf<button class="lnk">{{ __('Logout') }}</button></form>
    @else
      <a href="{{ route('login') }}">{{ __('Sign in') }}</a><a href="{{ route('register') }}">{{ __('Register') }}</a>
    @endauth
  </div>
</nav>
<main>
@if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
@yield('content')</main>
<footer class="mfoot"><div class="container">
  <a class="logo" href="{{ route('home') }}">Maison <span>Rosé</span></a>
  <p><a href="{{ route('about') }}">{{ __('About') }}</a> · <a href="{{ route('contact') }}">{{ __('Contact') }}</a></p>
  <p>© {{ date('Y') }} Maison Rosé. {{ __('All rights reserved.') }}</p>
</div></footer>
</body>
</html>
