@extends('layouts.app')
@section('title', $product->name.' — Maison Rosé')
@section('content')
<div class="container sec">
  <div class="row g-5">
    <div class="col-md-6">
      <div class="pimg big" style="background: {{ $product->gradient }}">
        @if($product->images->first())<img src="{{ asset('storage/'.$product->images->first()->path) }}" alt="{{ $product->name }}">@endif
      </div>
      @if($product->images->count() > 1)
      <div class="thumbs">@foreach($product->images as $img)<img src="{{ asset('storage/'.$img->path) }}" alt="">@endforeach</div>
      @endif
    </div>
    <div class="col-md-6">
      <p class="eyebrow">{{ $product->category->name }}@if($product->brand) · {{ $product->brand->name }}@endif</p>
      <h1 class="ptitle">{{ $product->name }}</h1>
      <p class="price big-price">{{ money($product->current_price, 0) }}
        @if($product->sale_price)<s>{{ money($product->price, 0) }}</s>@endif</p>
      <p class="pdesc">{{ $product->description }}</p>

      @php $total = $product->variants->sum('stock'); @endphp
      <p class="stock {{ $total > 0 ? 'ok' : 'no' }}">{{ $total > 5 ? __('In stock') : ($total > 0 ? __('Only :n left', ['n' => $total]) : __('Out of stock')) }}</p>

      <form method="POST" action="{{ route('cart.add') }}">@csrf
        <label>{{ __('Size') }}</label>
        <div class="chips">@foreach($sizes as $s)<label><input type="radio" name="size" value="{{ $s }}" required><span>{{ $s }}</span></label>@endforeach</div>
        <label>{{ __('Color') }}</label>
        <div class="chips">@foreach($colors as $c)<label><input type="radio" name="color" value="{{ $c }}" required><span>{{ $c }}</span></label>@endforeach</div>
        <label>{{ __('Quantity') }}</label>
        <input class="form-control qty" type="number" name="quantity" value="1" min="1" max="10">
        <input type="hidden" name="product_id" value="{{ $product->id }}">
        <div class="mt-4 d-flex gap-2">
          <button class="mbtn" type="submit" @disabled($total < 1)>{{ __('Add to Cart') }}</button>
        </div>
      </form>
      @error('size')<small class="err">{{ $message }}</small>@enderror
      @auth
      <form method="POST" action="{{ route('wishlist.toggle', $product) }}" class="mt-2">@csrf
        <button class="mbtn ghost" type="submit">{{ auth()->user()->wishlist->contains($product->id) ? __('♥ In wishlist') : __('♡ Add to wishlist') }}</button></form>
      @else
      <a class="mbtn ghost mt-2" href="{{ route('login') }}">{{ __('♡ Sign in to save') }}</a>
      @endauth
    </div>
  </div>

  @if($related->count())
  <div class="shead mt-5"><p>{{ __('You may also like') }}</p><h2>{{ __('Related Dresses') }}</h2></div>
  <div class="row g-4">@foreach($related as $p)<div class="col-6 col-lg-3">@include('partials.product-card')</div>@endforeach</div>
  @endif
</div>
@endsection
