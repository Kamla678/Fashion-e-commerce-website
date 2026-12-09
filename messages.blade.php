@extends('layouts.admin')
@section('title', 'Messages')
@section('content')
<h1 class="h3 mb-3">Contact messages</h1>
@forelse($messages as $m)<div class="filters mb-2"><b>{{ $m->name }}</b> · <a href="mailto:{{ $m->email }}">{{ $m->email }}</a> <small class="text-muted">{{ \Illuminate\Support\Carbon::parse($m->created_at)->format('M d, H:i') }}</small>
<div><i>{{ $m->subject }}</i></div><p class="mb-0">{{ $m->message }}</p></div>@empty<p>No messages yet.</p>@endforelse
{{ $messages->links() }}
@endsection
