<article class="pcard">
  <a href="{{ route('product.show', $p) }}">
    <div class="pimg" style="background: {{ $p->gradient }}">
      @if($p->images->first())<img src="{{ asset('storage/'.$p->images->first()->path) }}" alt="{{ $p->name }}">@endif
      @if($p->sale_price)<span class="tag">{{ __('Sale') }}</span>@endif
    </div>
    <div class="pinfo">
      <h3>{{ $p->name }}</h3>
      <span class="price">{{ money($p->current_price, 0) }}
        @if($p->sale_price)<s>{{ money($p->price, 0) }}</s>@endif</span>
      @unless($p->in_stock)<small class="oos">{{ __('Out of stock') }}</small>@endunless
    </div>
  </a>
</article>
