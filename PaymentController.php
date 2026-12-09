<?php
namespace App\Http\Controllers;

use App\Mail\OrderPlaced;
use App\Models\Order;
use App\Services\PaymobService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Log, Mail};

class PaymentController extends Controller
{
    public function start(Request $request, Order $order, PaymobService $paymob)
    {
        abort_unless($order->user_id === $request->user()->id, 403);
        if ($order->payment_method !== 'card' || $order->payment_status === 'paid' || $order->status === 'cancelled') {
            return redirect()->route('account.order', $order);
        }
        try {
            return redirect()->away($paymob->checkoutUrl($order));
        } catch (\Throwable $e) {
            Log::error('Paymob start failed: '.$e->getMessage());
            return redirect()->route('account.order', $order)->withErrors(['payment' => __('We could not start the card payment. Please try again.')]);
        }
    }

    /** Server-to-server "transaction processed" callback: the only place an order becomes paid. */
    public function webhook(Request $request, PaymobService $paymob)
    {
        $obj = (array) $request->input('obj', []);
        if (!$paymob->validHmac($obj, $request->query('hmac'))) abort(401);

        $order = $this->orderFromReference(data_get($obj, 'order.merchant_order_id'));
        if (!$order) return response()->json(['ok' => true]); // unknown reference: acknowledge, nothing to do

        DB::transaction(function () use ($order, $obj, $paymob) {
            $order = Order::whereKey($order->id)->lockForUpdate()->first();
            if ($order->payment_status === 'paid') return; // duplicate delivery

            $success = filter_var(data_get($obj, 'success'), FILTER_VALIDATE_BOOLEAN)
                && !filter_var(data_get($obj, 'is_voided'), FILTER_VALIDATE_BOOLEAN)
                && !filter_var(data_get($obj, 'is_refunded'), FILTER_VALIDATE_BOOLEAN);
            $amountOk = (int) data_get($obj, 'amount_cents') === (int) round($order->total * 100)
                && strtoupper((string) data_get($obj, 'currency')) === strtoupper(config('shop.currency'));

            if ($success && $amountOk) {
                $order->update(['payment_status' => 'paid', 'paymob_transaction_id' => (string) data_get($obj, 'id'),
                    'status' => $order->status === 'pending' ? 'paid' : $order->status]);
                try { Mail::to($order->user)->send(new OrderPlaced($order->load('items', 'address', 'user'))); }
                catch (\Throwable $e) { Log::warning('Order email failed: '.$e->getMessage()); }
            } elseif (!filter_var(data_get($obj, 'pending'), FILTER_VALIDATE_BOOLEAN)) {
                $order->update(['payment_status' => 'failed']);
            }
        });

        return response()->json(['ok' => true]);
    }

    /** Browser redirect after paying. Display only: it never changes the order. */
    public function back(Request $request, PaymobService $paymob)
    {
        $q = $request->query();
        $order = $paymob->validHmac($q, $request->query('hmac'), true) ? $this->orderFromReference($q['merchant_order_id'] ?? null) : null;
        if (!$order) return redirect()->route('account.orders');

        $ok = filter_var($q['success'] ?? false, FILTER_VALIDATE_BOOLEAN);
        return redirect()->route('account.order', $order)
            ->with('status', $ok ? __('Payment received. Thank you!') : __('The payment was not completed.'));
    }

    private function orderFromReference(?string $ref): ?Order
    {
        return $ref && preg_match('/^ORD-(\d+)/', $ref, $m) ? Order::find($m[1]) : null;
    }
}
