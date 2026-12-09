@extends('layouts.app')
@section('title', __('Sign in — Maison Rosé'))
@section('content')
<div class="container sec authbox">
  <div class="shead"><p>{{ __('Welcome back') }}</p><h2>{{ __('Sign in') }}</h2></div>
  <form method="POST" action="{{ route('login') }}" class="filters">@csrf
    <label>{{ __('Email') }}</label><input class="form-control" type="email" name="email" value="{{ old('email') }}" required>
    @error('email')<small class="err">{{ $message }}</small>@enderror
    <label>{{ __('Password') }}</label><input class="form-control" type="password" name="password" required>
    <label class="d-flex gap-2 align-items-center"><input type="checkbox" name="remember"> {{ __('Remember me') }}</label>
    <button class="mbtn w-100 mt-3">{{ __('Sign in') }}</button>
    <a class="clear" href="{{ route('register') }}">{{ __('New here? Create an account') }}</a>
  </form>
</div>
@endsection
