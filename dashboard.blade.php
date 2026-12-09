@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
<h1 class="h3 mb-4">Dashboard</h1>
<div class="row g-3 mb-4">
  @foreach([['Revenue', '$'.number_format($revenue, 2)], ['Orders', $ordersCount.' ('.$pending.' pending)'], ['Customers', $customers], ['Products', $products]] as [$l, $v])
    <div class="col-6 col-lg-3"><div class="stat"><small>{{ $l }}</small><b>{{ $v }}</b></div></div>
  @endforeach
</div>
<div class="row g-3">
  <div class="col-lg-7"><div class="filters"><b>Last 7 days revenue</b>
    <div class="bars">@foreach($daily as $d)<div><i style="height:{{ max(3, $d['total'] / $max * 100) }}%" title="{{ money($d['total'], 2) }}"></i><span>{{ $d['label'] }}</span></div>@endforeach</div></div></div>
  <div class="col-lg-5"><div class="filters"><b>Orders by status</b>
    @forelse($byStatus as $s => $c)<div class="d-flex justify-content-between"><span class="badge-s {{ $s }}">{{ ucfirst($s) }}</span><span>{{ $c }}</span></div>@empty<p class="text-muted mb-0">No orders yet.</p>@endforelse</div></div>
  <div class="col-lg-6"><div class="filters"><b>Top sellers</b>
    @foreach($top as $p)<div class="d-flex justify-content-between"><a href="{{ route('admin.products.edit', $p) }}">{{ $p->name }}</a><span>{{ $p->sold_count }} sold</span></div>@endforeach</div></div>
  <div class="col-lg-6"><div class="filters"><b>Low stock</b>
    @forelse($lowStock as $v)<div class="d-flex justify-content-between"><span>{{ $v->product->name }} ({{ $v->size }}/{{ $v->color }})</span><span class="err">{{ $v->stock }} left</span></div>@empty<p class="text-muted mb-0">All good.</p>@endforelse</div></div>
  <div class="col-12"><div class="filters"><b>Recent orders</b>
    @forelse($recent as $o)<a class="d-flex justify-content-between py-1" href="{{ route('admin.orders.show', $o) }}"><span>#{{ $o->id }} · {{ $o->user->name }}</span><span><span class="badge-s {{ $o->status }}">{{ ucfirst($o->status) }}</span> {{ money($o->total, 2) }}</span></a>@empty<p class="text-muted mb-0">No orders yet.</p>@endforelse</div></div>
</div>
@endsection
