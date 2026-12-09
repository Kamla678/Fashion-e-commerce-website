@extends('layouts.app')
@section('title', __('My orders — Maison Rosé'))
@section('content')
<div class="container sec">
  <div class="shead"><p>{{ __('History') }}</p><h2>{{ __('My Orders') }}</h2></div>
  @forelse($orders as $o)
    <a href="{{ route('account.order', $o) }}" class="crow">
      <div class="flex-grow-1"><b>{{ __('Order #:id', ['id' => $o->id]) }}</b><div class="text-muted small">{{ $o->created_at->format('M d, Y') }} · {{ __(':n items', ['n' => $o->items_count]) }}</div></div>
      <span class="badge-s {{ $o->status }}">{{ __(ucfirst($o->status)) }}</span><span class="price ms-3">{{ money($o->total, 2) }}</span>
    </a>
  @empty<p class="text-center py-5">{{ __('No orders yet.') }}</p>@endforelse
  <div class="mt-3 d-flex justify-content-center">{{ $orders->links() }}</div>
</div>
@endsection
