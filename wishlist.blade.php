@extends('layouts.app')
@section('title', __('Wishlist — Maison Rosé'))
@section('content')
<div class="container sec">
  <div class="shead"><p>{{ __('Saved for later') }}</p><h2>{{ __('My Wishlist') }}</h2></div>
  <div class="row g-4">
    @forelse($products as $p)
      <div class="col-6 col-lg-3">@include('partials.product-card')
        <form method="POST" action="{{ route('wishlist.toggle', $p) }}" class="mt-2 text-center">@csrf<button class="clear border-0 bg-transparent">{{ __('Remove') }}</button></form></div>
    @empty<p class="text-center py-5">{{ __('Your wishlist is empty.') }}</p>@endforelse
  </div>
</div>
@endsection
