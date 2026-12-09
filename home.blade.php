@extends('layouts.app')
@section('content')
<header class="hero"><div class="container hero-in">
  <div>
    <p class="eyebrow">{{ __('Spring · Summer 2027') }}</p>
    <h1>{{ __('Dresses made to be') }} <em>{{ __('adored') }}</em></h1>
    <p class="lead">{{ __('Soft silhouettes, delicate fabrics and a touch of gold.') }}</p>
    <a class="mbtn" href="{{ route('shop') }}">{{ __('Shop Now') }}</a>
  </div>
  <div class="hero-art"></div>
</div></header>

<section class="container sec">
  <div class="shead"><p>{{ __('Featured') }}</p><h2>{{ __('Our Collections') }}</h2></div>
  <div class="row g-3">
    @foreach($categories as $i => $c)
      <div class="col-6 col-md-3"><a class="ccard c{{ $i % 4 + 1 }}" href="{{ route('shop', ['category' => $c->slug]) }}">
        <small>{{ __(':n styles', ['n' => $c->products_count]) }}</small><h3>{{ $c->name }}</h3></a></div>
    @endforeach
  </div>
</section>

<section class="container sec">
  <div class="shead"><p>{{ __('Just landed') }}</p><h2>{{ __('New Arrivals') }}</h2></div>
  <div class="row g-4">@foreach($newArrivals as $p)<div class="col-6 col-lg-3">@include('partials.product-card')</div>@endforeach</div>
</section>

@if($onSale)
<section class="container sec"><div class="sale">
  <h2>{{ __(':n dresses on sale', ['n' => $onSale]) }}</h2><div class="code">{{ __('ROSE30') }}</div><br>
  <a class="mbtn" href="{{ route('shop', ['sort' => 'price_asc']) }}">{{ __('Shop the Sale') }}</a>
</div></section>
@endif

<section class="container sec">
  <div class="shead"><p>{{ __('Loved by you') }}</p><h2>{{ __('Best Sellers') }}</h2></div>
  <div class="row g-4">@foreach($bestSellers as $p)<div class="col-6 col-lg-3">@include('partials.product-card')</div>@endforeach</div>
</section>

<section class="container sec"><div class="news">
  <h2>{{ __('Join the Maison') }}</h2><p>{{ __('Get 10% off your first order.') }}</p>
  <form method="POST" action="{{ route('newsletter') }}">@csrf
    <input type="email" name="email" required placeholder="{{ __('Your email address') }}" value="{{ old('email') }}">
    <button class="mbtn rose" type="submit">{{ __('Subscribe') }}</button>
  </form>
  @error('email')<p class="msg">{{ $message }}</p>@enderror
  @if(session('status'))<p class="msg">{{ session('status') }}</p>@endif
</div></section>
@endsection
