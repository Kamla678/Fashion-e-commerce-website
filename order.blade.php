@extends('layouts.app')
@section('title', 'Order #'.$order->id.' — Maison Rosé')
@section('content')
<div class="container sec">
  <div class="shead"><p>{{ $order->created_at->format('M d, Y') }}</p><h2>{{ __('Order #:id', ['id' => $order->id]) }}</h2></div>
  @if($order->status === 'cancelled')<p class="text-center err">{{ __('This order was cancelled.') }}</p>
  @else
  <div class="track">@foreach(\App\Models\Order::STEPS as $k => $s)
    <div class="step {{ $k <= array_search($order->status, \App\Models\Order::STEPS) ? 'done' : '' }}"><i></i><span>{{ __(ucfirst($s)) }}</span></div>@endforeach</div>
  @endif
  @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
  <p class="text-center">{{ __('Payment:') }} <b>{{ $order->payment_method === 'card' ? __('Card') : __('Cash on delivery') }}</b>
    · <span class="badge-s {{ $order->payment_status === 'paid' ? 'delivered' : ($order->payment_status === 'failed' ? 'cancelled' : '') }}">{{ __(ucfirst($order->payment_status)) }}</span></p>
  @if($order->payment_method === 'card' && $order->payment_status !== 'paid' && $order->status !== 'cancelled')
    <p class="text-center"><a class="mbtn" href="{{ route('payment.start', $order) }}">{{ __('Pay now') }}</a></p>
  @endif
  @if($order->tracking_no)<p class="text-center">{{ __('Tracking number:') }} <b>{{ $order->tracking_no }}</b></p>@endif
  <div class="row g-4 mt-1">
    <div class="col-lg-8"><div class="filters">
      @foreach($order->items as $i)<div class="d-flex justify-content-between"><span>{{ $i->name }} ({{ $i->size }}/{{ $i->color }}) × {{ $i->quantity }}</span><span>{{ money($i->price * $i->quantity, 2) }}</span></div>@endforeach
      <hr>
      @if($order->discount > 0)<div class="d-flex justify-content-between"><span>{{ __('Discount') }}</span><span>−{{ money($order->discount, 2) }}</span></div>@endif
      <div class="d-flex justify-content-between"><b>{{ __('Total') }}</b><b>{{ money($order->total, 2) }}</b></div>
    </div></div>
    <div class="col-lg-4"><div class="filters"><b>{{ __('Delivery to') }}</b><br>{{ $order->address->street }}<br>{{ $order->address->city }}, {{ $order->address->country }}<br>{{ $order->address->phone }}</div></div>
  </div>
</div>
@endsection
