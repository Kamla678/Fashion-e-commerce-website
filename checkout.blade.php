@extends('layouts.app')
@section('title', __('Checkout — Maison Rosé'))
@section('content')
<div class="container sec">
  <div class="shead"><p>{{ __('Almost there') }}</p><h2>{{ __('Checkout') }}</h2></div>
  @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
  <div class="row g-4">
    <div class="col-lg-7"><form method="POST" action="{{ route('checkout.store') }}" class="filters">@csrf
      <h3 class="h5">{{ __('Delivery address') }}</h3>
      @foreach([['street','Street address'],['city','City'],['country','Country'],['phone','Phone']] as [$n,$l])
        <label>{{ __($l) }}</label><input class="form-control" name="{{ $n }}" required value="{{ old($n, $n === 'country' ? ($address->country ?? 'Egypt') : ($address->$n ?? '')) }}">
      @endforeach
      <h3 class="h5 mt-4">{{ __('Payment') }}</h3>
      <div class="chips">
        <label><input type="radio" name="payment_method" value="cod" checked><span>{{ __('Cash on delivery') }}</span></label>
        @if($cardEnabled)<label><input type="radio" name="payment_method" value="card"><span>{{ __('Card (secure online payment)') }}</span></label>@endif
      </div>
      <button class="mbtn w-100 mt-3">{{ __('Place order') }} · {{ money($total, 2) }}</button>
    </form></div>
    <div class="col-lg-5"><div class="filters">
      @foreach($items as $i)<div class="d-flex justify-content-between"><span>{{ $i->variant->product->name }} ({{ $i->variant->size }}/{{ $i->variant->color }}) × {{ $i->quantity }}</span><span>{{ money($i->line_total, 2) }}</span></div>@endforeach
      <hr><div class="d-flex justify-content-between"><span>{{ __('Subtotal') }}</span><span>{{ money($subtotal, 2) }}</span></div>
      @if($coupon)<div class="d-flex justify-content-between"><span>{{ __('Discount') }}</span><span>−{{ money($discount, 2) }}</span></div>@endif
      <div class="d-flex justify-content-between mt-2"><b>{{ __('Total') }}</b><b>{{ money($total, 2) }}</b></div>
    </div></div>
  </div>
</div>
@endsection
