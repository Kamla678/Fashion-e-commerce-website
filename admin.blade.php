<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Admin') — Maison Rosé</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
<link href="{{ asset('css/maison.css') }}" rel="stylesheet">
</head><body class="adm">
<aside class="side">
  <a class="logo" href="{{ route('admin.dashboard') }}">Maison <span>Rosé</span></a><small>Admin</small>
  @foreach([['admin.dashboard', 'Dashboard', 'admin.dashboard'], ['admin.products.index', 'Products', 'admin.products.*'], ['admin.categories.index', 'Categories', 'admin.categories.*'], ['admin.brands.index', 'Brands', 'admin.brands.*'], ['admin.orders.index', 'Orders', 'admin.orders.*'], ['admin.customers', 'Customers', 'admin.customers'], ['admin.coupons.index', 'Coupons', 'admin.coupons.*'], ['admin.messages', 'Messages', 'admin.messages']] as [$r, $l, $pattern])
    <a href="{{ route($r) }}" class="{{ request()->routeIs($pattern) ? 'on' : '' }}">{{ $l }}</a>
  @endforeach
  <a href="{{ route('home') }}">← View store</a>
  <form method="POST" action="{{ route('logout') }}">@csrf<button class="lnk">Logout</button></form>
</aside>
<main class="adm-main">
  @if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
  @yield('content')
</main></body></html>
