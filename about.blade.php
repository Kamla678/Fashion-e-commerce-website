@extends('layouts.app')
@section('title', __('About — Maison Rosé'))
@section('content')
<div class="container sec authbox" style="max-width:760px">
  <div class="shead"><p>{{ __('Our story') }}</p><h2>{{ __('About Maison Rosé') }}</h2></div>
  <p>{{ __('Maison Rosé was born from a simple idea: every woman deserves a dress that makes her feel adored. We design soft silhouettes in delicate fabrics, finished with small touches of gold.') }}</p>
  <p>{{ __('Each collection is made in small batches with attention to fit, comfort and detail, from everyday linen to evening satin.') }}</p>
  <p class="text-center mt-4"><a class="mbtn" href="{{ route('shop') }}">{{ __('Explore the collection') }}</a></p>
</div>
@endsection
