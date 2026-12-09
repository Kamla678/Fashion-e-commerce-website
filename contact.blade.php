@extends('layouts.app')
@section('title', __('Contact — Maison Rosé'))
@section('content')
<div class="container sec authbox">
  <div class="shead"><p>{{ __('Say hello') }}</p><h2>{{ __('Contact Us') }}</h2></div>
  <form method="POST" action="{{ route('contact.send') }}" class="filters">@csrf
    @foreach([['name','Your name','text'],['email','Email','email'],['subject','Subject','text']] as [$n,$l,$t])
      <label>{{ __($l) }}</label><input class="form-control" type="{{ $t }}" name="{{ $n }}" value="{{ old($n) }}" @if($n !== 'subject') required @endif>
      @error($n)<small class="err">{{ $message }}</small>@enderror
    @endforeach
    <label>{{ __('Message') }}</label><textarea class="form-control" name="message" rows="5" required>{{ old('message') }}</textarea>
    @error('message')<small class="err">{{ $message }}</small>@enderror
    <button class="mbtn w-100 mt-3">{{ __('Send message') }}</button>
  </form>
</div>
@endsection
