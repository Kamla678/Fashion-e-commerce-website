<?php
namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\{Http, Mail};
use Tests\Concerns\MakesShop;
use Tests\TestCase;

class PaymentAndLocaleTest extends TestCase
{
    use RefreshDatabase, MakesShop;

    private function cardOrder(): Order
    {
        config(['shop.paymob' => ['base_url' => 'https://accept.paymob.com', 'secret_key' => 'sk', 'public_key' => 'pk', 'hmac_secret' => 'topsecret', 'card_integration_id' => '123']]);
        $u = $this->customer(); $v = $this->variant(5, 1000);
        $this->actingAs($u)->post('/cart', ['product_id' => $v->product_id, 'size' => 'M', 'color' => 'Blush', 'quantity' => 1]);
        Http::fake(['*' => Http::response(['client_secret' => 'cs_test'], 201)]);
        $this->post('/checkout', $this->address() + ['payment_method' => 'card'])->assertRedirectContains('accept.paymob.com/unifiedcheckout');
        return $u->orders()->first();
    }

    /** Builds a webhook payload for an order, signed like Paymob signs it. */
    private function signed(Order $order, array $over = []): array
    {
        $obj = array_replace_recursive([
            'amount_cents' => (int) round($order->total * 100), 'created_at' => '2026-12-01T10:00:00', 'currency' => 'EGP',
            'error_occured' => false, 'has_parent_transaction' => false, 'id' => 9001, 'integration_id' => 123, 'is_3d_secure' => true,
            'is_auth' => false, 'is_capture' => false, 'is_refunded' => false, 'is_standalone_payment' => true, 'is_voided' => false,
            'order' => ['id' => 777, 'merchant_order_id' => 'ORD-'.$order->id.'-1700000000'], 'owner' => 55, 'pending' => false,
            'source_data' => ['pan' => '2346', 'sub_type' => 'MasterCard', 'type' => 'card'], 'success' => true,
        ], $over);
        $b = fn ($v) => is_bool($v) ? ($v ? 'true' : 'false') : (string) $v;
        $str = $b($obj['amount_cents']).$obj['created_at'].$obj['currency'].$b($obj['error_occured']).$b($obj['has_parent_transaction']).$obj['id']
            .$obj['integration_id'].$b($obj['is_3d_secure']).$b($obj['is_auth']).$b($obj['is_capture']).$b($obj['is_refunded']).$b($obj['is_standalone_payment'])
            .$b($obj['is_voided']).$obj['order']['id'].$obj['owner'].$b($obj['pending']).$obj['source_data']['pan'].$obj['source_data']['sub_type']
            .$obj['source_data']['type'].$b($obj['success']);
        return [$obj, hash_hmac('sha512', $str, 'topsecret')];
    }

    public function test_card_checkout_creates_unpaid_order_and_redirects_to_paymob(): void
    {
        $order = $this->cardOrder();
        $this->assertSame('card', $order->payment_method);
        $this->assertSame('unpaid', $order->payment_status);
    }

    public function test_valid_webhook_marks_order_paid_and_is_idempotent(): void
    {
        Mail::fake();
        $order = $this->cardOrder();
        [$obj, $hmac] = $this->signed($order);
        $this->postJson("/paymob/webhook?hmac=$hmac", ['obj' => $obj])->assertOk();
        $this->postJson("/paymob/webhook?hmac=$hmac", ['obj' => $obj])->assertOk(); // duplicate delivery
        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('paid', $order->status);
        $this->assertSame('9001', $order->paymob_transaction_id);
        Mail::assertSentCount(1);
    }

    public function test_webhook_with_bad_hmac_is_rejected_and_changes_nothing(): void
    {
        $order = $this->cardOrder();
        [$obj] = $this->signed($order);
        $this->postJson('/paymob/webhook?hmac=deadbeef', ['obj' => $obj])->assertUnauthorized();
        $this->assertSame('unpaid', $order->fresh()->payment_status);
    }

    public function test_webhook_with_wrong_amount_does_not_mark_paid(): void
    {
        $order = $this->cardOrder();
        [$obj, $hmac] = $this->signed($order, ['amount_cents' => 100]); // validly signed but too small
        $this->postJson("/paymob/webhook?hmac=$hmac", ['obj' => $obj])->assertOk();
        $this->assertNotSame('paid', $order->fresh()->payment_status);
    }

    public function test_failed_payment_is_recorded(): void
    {
        $order = $this->cardOrder();
        [$obj, $hmac] = $this->signed($order, ['success' => false]);
        $this->postJson("/paymob/webhook?hmac=$hmac", ['obj' => $obj])->assertOk();
        $this->assertSame('failed', $order->fresh()->payment_status);
    }

    public function test_cod_still_works_when_card_not_configured(): void
    {
        $u = $this->customer(); $v = $this->variant(5, 100);
        $this->actingAs($u)->post('/cart', ['product_id' => $v->product_id, 'size' => 'M', 'color' => 'Blush', 'quantity' => 1]);
        $this->post('/checkout', $this->address() + ['payment_method' => 'card']); // card requested but not configured
        $this->assertSame('cod', $u->orders()->first()->payment_method);
    }

    public function test_language_switch_sets_rtl_and_arabic(): void
    {
        $this->get('/lang/ar')->assertRedirect();
        $this->get('/')->assertSee('dir="rtl"', false)->assertSee('المتجر');
        $this->get('/lang/en');
        $this->get('/')->assertSee('dir="ltr"', false);
        $this->get('/lang/fr')->assertNotFound();
    }

    public function test_money_helper_uses_store_currency(): void
    {
        $this->assertSame('3,900 EGP', money(3900, 0));
    }

    public function test_order_email_is_sent_in_the_order_locale(): void
    {
        Mail::fake();
        $u = $this->customer(); $v = $this->variant(5, 100);
        $this->get('/lang/ar');
        $this->actingAs($u)->post('/cart', ['product_id' => $v->product_id, 'size' => 'M', 'color' => 'Blush', 'quantity' => 1]);
        $this->post('/checkout', $this->address());
        $order = $u->orders()->first();
        $this->assertSame('ar', $order->locale);
        Mail::assertSent(\App\Mail\OrderPlaced::class, fn ($m) => $m->locale === 'ar');
        $this->assertStringContainsString('شكراً', (new \App\Mail\OrderPlaced($order->load('items', 'address', 'user')))->render());
    }
}
