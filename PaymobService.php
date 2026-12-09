<?php
namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/** Paymob Accept — Intention API + Unified Checkout, with HMAC verification of callbacks. */
class PaymobService
{
    public function enabled(): bool
    {
        $c = config('shop.paymob');
        return $c['secret_key'] && $c['public_key'] && $c['card_integration_id'] && $c['hmac_secret'];
    }

    public function checkoutUrl(Order $order): string
    {
        if (!$this->enabled()) throw new RuntimeException('Card payments are not configured.');
        $c = config('shop.paymob');
        $cents = (int) round($order->total * 100);
        $order->loadMissing('user', 'address');
        [$first, $last] = array_pad(explode(' ', trim($order->user->name), 2), 2, 'NA');

        $res = Http::withHeaders(['Authorization' => 'Token '.$c['secret_key']])->acceptJson()->timeout(20)
            ->post(rtrim($c['base_url'], '/').'/v1/intention/', [
                'amount' => $cents,
                'currency' => config('shop.currency'),
                'payment_methods' => [(int) $c['card_integration_id']],
                'items' => [['name' => "Order #{$order->id}", 'amount' => $cents, 'description' => 'Maison Rosé order', 'quantity' => 1]],
                'billing_data' => [
                    'first_name' => $first, 'last_name' => $last, 'email' => $order->user->email,
                    'phone_number' => $order->address->phone, 'street' => $order->address->street,
                    'city' => $order->address->city, 'country' => 'EG',
                ],
                'special_reference' => 'ORD-'.$order->id.'-'.time(),
                'notification_url' => route('paymob.webhook'),
                'redirection_url' => route('paymob.return'),
            ]);

        if (!$res->successful() || !$res->json('client_secret')) {
            throw new RuntimeException('Could not start the payment: '.$res->status());
        }

        return rtrim($c['base_url'], '/').'/unifiedcheckout/?'.http_build_query(['publicKey' => $c['public_key'], 'clientSecret' => $res->json('client_secret')]);
    }

    /** Fields Paymob signs, in the documented order. [name in JSON callback, name in GET redirect] */
    private const FIELDS = [
        ['amount_cents', 'amount_cents'], ['created_at', 'created_at'], ['currency', 'currency'],
        ['error_occured', 'error_occured'], ['has_parent_transaction', 'has_parent_transaction'],
        ['id', 'id'], ['integration_id', 'integration_id'], ['is_3d_secure', 'is_3d_secure'], ['is_auth', 'is_auth'],
        ['is_capture', 'is_capture'], ['is_refunded', 'is_refunded'], ['is_standalone_payment', 'is_standalone_payment'],
        ['is_voided', 'is_voided'], ['order.id', 'order'], ['owner', 'owner'], ['pending', 'pending'],
        ['source_data.pan', 'source_data_pan'], ['source_data.sub_type', 'source_data_sub_type'],
        ['source_data.type', 'source_data_type'], ['success', 'success'],
    ];

    /** @param array $data  the callback "obj" (POST webhook) or the query string (GET redirect) */
    public function validHmac(array $data, ?string $received, bool $fromRedirect = false): bool
    {
        $secret = config('shop.paymob.hmac_secret');
        if (!$secret || !$received) return false;

        $concat = '';
        foreach (self::FIELDS as [$post, $get]) {
            $v = $fromRedirect ? ($data[$get] ?? null) : data_get($data, $post);
            $concat .= is_bool($v) ? ($v ? 'true' : 'false') : (string) ($v ?? '');
        }
        return hash_equals(hash_hmac('sha512', $concat, $secret), strtolower($received));
    }
}
