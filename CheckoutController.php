<?php
namespace App\Http\Controllers;

use App\Mail\OrderPlaced;
use App\Models\{Address, Order, ProductVariant};
use App\Services\{CartService, PaymobService};
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\{DB, Log, Mail};

class CheckoutController extends Controller
{
    public function show(Request $request, CartService $cart, PaymobService $paymob)
    {
        $s = $cart->summary($request->user(), session('coupon'));
        if ($s['items']->isEmpty()) return redirect()->route('cart');
        return view('cart.checkout', $s + ['address' => $request->user()->addresses()->latest()->first(), 'cardEnabled' => $paymob->enabled()]);
    }

    public function store(Request $request, CartService $cart, PaymobService $paymob)
    {
        $data = $request->validate(['street' => 'required|string|max:255', 'city' => 'required|string|max:100',
            'country' => 'required|string|max:100', 'phone' => 'required|string|max:20',
            'payment_method' => 'nullable|in:cod,card']);
        $method = ($data['payment_method'] ?? 'cod') === 'card' && $paymob->enabled() ? 'card' : 'cod';
        $address = Arr::only($data, ['street', 'city', 'country', 'phone']);
        $user = $request->user();

        $order = DB::transaction(function () use ($user, $address, $method, $cart) {
            $s = $cart->summary($user, session('coupon'));
            abort_if($s['items']->isEmpty(), 422, __('Your cart is empty.'));

            $order = Order::create([
                'user_id' => $user->id, 'address_id' => Address::create($address + ['user_id' => $user->id])->id,
                'coupon_id' => $s['coupon']?->id, 'subtotal' => $s['subtotal'], 'discount' => $s['discount'],
                'total' => $s['total'], 'status' => 'pending', 'payment_method' => $method, 'payment_status' => 'unpaid', 'locale' => app()->getLocale(),
            ]);

            foreach ($s['items'] as $i) {
                $v = ProductVariant::whereKey($i->variant_id)->lockForUpdate()->first(); // prevent overselling
                abort_if($v->stock < $i->quantity, 422, __('Sorry, :name (:size/:color) is out of stock.', ['name' => $i->variant->product->name, 'size' => $v->size, 'color' => $v->color]));
                $order->items()->create(['variant_id' => $v->id, 'name' => $i->variant->product->name, 'size' => $v->size,
                    'color' => $v->color, 'price' => $i->variant->product->current_price, 'quantity' => $i->quantity]);
                $v->decrement('stock', $i->quantity);
                $v->product->increment('sold_count', $i->quantity);
            }
            $s['coupon']?->increment('used');
            $user->cartItems()->delete();
            return $order;
        });

        session()->forget('coupon');

        if ($method === 'card') return redirect()->route('payment.start', $order); // email is sent once payment is confirmed

        try { Mail::to($user)->send(new OrderPlaced($order->load('items', 'address', 'user'))); }
        catch (\Throwable $e) { Log::warning('Order email failed: '.$e->getMessage()); } // never fail an order because of email
        return redirect()->route('account.order', $order)->with('status', __('Order placed! Thank you 💗'));
    }
}
