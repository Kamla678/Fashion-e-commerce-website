@extends('layouts.admin')
@section('title', 'Customers')
@section('content')
<h1 class="h3 mb-3">Customers</h1>
<div class="table-responsive"><table class="table">
<tr><th>Name</th><th>Email</th><th>Phone</th><th>Orders</th><th>Spent</th><th>Joined</th></tr>
@foreach($customers as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ $c->phone }}</td><td>{{ $c->orders_count }}</td><td>{{ money($c->spent ?? 0, 2) }}</td><td>{{ $c->created_at->format('M d, Y') }}</td></tr>@endforeach
</table></div>{{ $customers->links() }}
@endsection
