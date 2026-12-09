@extends('layouts.app')
@section('title', __('Create account — Maison Rosé'))
@section('content')
<div class="container sec authbox">
  <div class="shead"><p>{{ __('Join us') }}</p><h2>{{ __('Create account') }}</h2></div>
  <form method="POST" action="{{ route('register') }}" class="filters">@csrf
    @foreach([['name','Full name','text'],['email','Email','email'],['phone','Phone (optional)','text'],['password','Password (min 8)','password'],['password_confirmation','Confirm password','password']] as [$n,$l,$t])
      <label>{{ __($l) }}</label><input class="form-control" type="{{ $t }}" name="{{ $n }}" value="{{ $t === 'password' ? '' : old($n) }}" @if($n !== 'phone') required @endif>
      @error($n)<small class="err">{{ $message }}</small>@enderror
    @endforeach
    <button class="mbtn w-100 mt-3">{{ __('Create account') }}</button>
    <a class="clear" href="{{ route('login') }}">{{ __('Already registered? Sign in') }}</a>
  </form>
</div>
@endsection
