@extends('layouts.app')
@section('title', __('Shop — Maison Rosé'))
@section('content')
<div class="container sec">
  <div class="shead"><p>{{ __('Collection') }}</p><h2>{{ __('Shop Dresses') }}</h2></div>
  <div class="row g-4">
    <aside class="col-lg-3">
      <form method="GET" class="filters">
        <input class="form-control" name="search" placeholder="{{ __('Search…') }}" value="{{ $f['search'] ?? '' }}">
        <label>{{ __('Category') }}</label>
        <select name="category" class="form-select"><option value="">{{ __('All') }}</option>
          @foreach($categories as $c)<option value="{{ $c->slug }}" @selected(($f['category'] ?? '') === $c->slug)>{{ $c->name }}</option>@endforeach</select>
        <label>{{ __('Brand') }}</label>
        <select name="brand" class="form-select"><option value="">{{ __('All') }}</option>
          @foreach($brands as $b)<option value="{{ $b->slug }}" @selected(($f['brand'] ?? '') === $b->slug)>{{ $b->name }}</option>@endforeach</select>
        <label>{{ __('Size') }}</label>
        <select name="size" class="form-select"><option value="">{{ __('All') }}</option>
          @foreach($sizes as $s)<option @selected(($f['size'] ?? '') === $s)>{{ $s }}</option>@endforeach</select>
        <label>{{ __('Color') }}</label>
        <select name="color" class="form-select"><option value="">{{ __('All') }}</option>
          @foreach($colors as $c)<option @selected(($f['color'] ?? '') === $c)>{{ $c }}</option>@endforeach</select>
        <label>{{ __('Price') }}</label>
        <div class="d-flex gap-2">
          <input class="form-control" type="number" name="min" placeholder="{{ __('Min') }}" value="{{ $f['min'] ?? '' }}">
          <input class="form-control" type="number" name="max" placeholder="{{ __('Max') }}" value="{{ $f['max'] ?? '' }}">
        </div>
        <label>{{ __('Sort by') }}</label>
        <select name="sort" class="form-select">
          @foreach(['newest' => 'Newest', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'popular' => 'Most popular'] as $k => $v)
            <option value="{{ $k }}" @selected(($f['sort'] ?? 'newest') === $k)>{{ __($v) }}</option>@endforeach</select>
        <button class="mbtn w-100 mt-3" type="submit">{{ __('Apply') }}</button>
        <a href="{{ route('shop') }}" class="clear">{{ __('Clear filters') }}</a>
      </form>
    </aside>
    <div class="col-lg-9">
      <p class="count">{{ __(':n products', ['n' => $products->total()]) }}</p>
      <div class="row g-4">
        @forelse($products as $p)<div class="col-6 col-xl-4">@include('partials.product-card')</div>
        @empty<p class="text-center py-5">{{ __('No dresses match your filters.') }}</p>@endforelse
      </div>
      <div class="mt-4 d-flex justify-content-center">{{ $products->links() }}</div>
    </div>
  </div>
</div>
@endsection
