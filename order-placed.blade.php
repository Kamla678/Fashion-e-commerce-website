<div dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}" style="font-family:Tahoma,Georgia,serif;max-width:560px;margin:auto;background:#fffaf5;padding:28px;color:#1d1a1b">
  <h1 style="font-weight:500">Maison <span style="color:#b8924a;font-style:italic">Rosé</span></h1>
  <p>{{ __('Thank you, :name! Your order #:id has been placed.', ['name' => $order->user->name, 'id' => $order->id]) }}</p>
  <table width="100%" cellpadding="6" style="border-collapse:collapse">
    @foreach($order->items as $i)
      <tr><td>{{ $i->name }} ({{ $i->size }}/{{ $i->color }}) × {{ $i->quantity }}</td><td align="{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}">{{ money($i->price * $i->quantity, 2) }}</td></tr>
    @endforeach
    @if($order->discount > 0)<tr><td>{{ __('Discount') }}</td><td align="{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}">−{{ money($order->discount, 2) }}</td></tr>@endif
    <tr><td><b>{{ __('Total') }}</b></td><td align="{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"><b>{{ money($order->total, 2) }}</b></td></tr>
  </table>
  <p>{{ __('Delivery to') }}: {{ $order->address->street }}, {{ $order->address->city }}, {{ $order->address->country }}<br>
     {{ __('Payment:') }} {{ $order->payment_method === 'card' ? __('Card') : __('Cash on delivery') }}</p>
  <p><a href="{{ route('account.order', $order) }}" style="color:#b8924a">{{ __('Track your order') }}</a></p>
</div>
