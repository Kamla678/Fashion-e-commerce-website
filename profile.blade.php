@extends('layouts.app')
@section('title', __('My account — Maison Rosé'))
@section('content')
<div class="container sec authbox">
  <div class="shead"><p>{{ __('Hello, :name', ['name' => $user->name]) }}</p><h2>{{ __('My Account') }}</h2></div>
  <p class="text-center"><a class="clear d-inline" href="{{ route('account.orders') }}">{{ __('My orders') }}</a> · <a class="clear d-inline" href="{{ route('wishlist') }}">{{ __('Wishlist') }}</a></p>
  <form method="POST" action="{{ route('account.update') }}" class="filters">@csrf @method('PUT')
    @foreach([['name','Name','text'],['email','Email','email'],['phone','Phone','text'],['password','New password (optional)','password'],['password_confirmation','Confirm new password','password']] as [$n,$l,$t])
      <label>{{ __($l) }}</label><input class="form-control" type="{{ $t }}" name="{{ $n }}" value="{{ $t === 'password' ? '' : old($n, $user->$n) }}">
      @error($n)<small class="err">{{ $message }}</small>@enderror
    @endforeach
    <button class="mbtn w-100 mt-3">{{ __('Save changes') }}</button>
  </form>
</div>
@endsection
