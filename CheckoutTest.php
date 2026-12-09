<?php
namespace Tests\Feature;

use App\Models\Coupon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesShop;
use Tests\TestCase;

class CheckoutTest extends TestCase
{
    use RefreshDatabase, MakesShop;

    private function addToCart($user, $v, int $qty = 1)
    {
        return $this->actingAs($user)->post('/cart', ['product_id' => $v->product_id, 'size' => $v->size, 'color' => $v->color, 'quantity' => $qty]);
    }

    public function test_checkout_creates_order_and_reduces_stock(): void
    {
        $u = $this->customer(); $v = $this->variant(5, 100);
        $this->addToCart($u, $v, 2);
        $this->post('/checkout', $this->address())->assertRedirect();

        $order = $u->orders()->first();
        $this->assertEquals(200, $order->total);
        $this->assertSame(3, $v->fresh()->stock);
        $this->assertSame(2, $v->product->fresh()->sold_count);
        $this->assertSame(0, $u->cartItems()->count());
    }

    public function test_sale_price_is_used(): void
    {
        $u = $this->customer(); $v = $this->variant(5, 100, 80);
        $this->addToCart($u, $v, 1);
        $this->post('/checkout', $this->address());
        $this->assertEquals(80, $u->orders()->first()->total);
    }

    public function test_cart_quantity_is_capped_by_stock(): void
    {
        $u = $this->customer(); $v = $this->variant(2);
        $this->addToCart($u, $v, 10);
        $this->assertSame(2, $u->cartItems()->first()->quantity);
    }

    public function test_cannot_checkout_more_than_stock(): void
    {
        $u = $this->customer(); $v = $this->variant(3);
        $this->addToCart($u, $v, 3);
        $v->update(['stock' => 1]); // someone else bought meanwhile
        $this->post('/checkout', $this->address())->assertStatus(422);
        $this->assertSame(0, $u->orders()->count());
        $this->assertSame(1, $v->fresh()->stock);
    }

    public function test_coupon_applies_discount(): void
    {
        Coupon::create(['code' => 'ROSE30', 'type' => 'percent', 'value' => 30, 'min_total' => 100]);
        $u = $this->customer(); $v = $this->variant(5, 100);
        $this->addToCart($u, $v, 1);
        $this->post('/cart/coupon', ['code' => 'rose30'])->assertSessionHas('coupon', 'ROSE30');
        $this->post('/checkout', $this->address());
        $o = $u->orders()->first();
        $this->assertEquals(30, $o->discount);
        $this->assertEquals(70, $o->total);
        $this->assertSame(1, Coupon::first()->used);
    }

    public function test_expired_or_below_minimum_coupon_is_rejected(): void
    {
        Coupon::create(['code' => 'OLD', 'type' => 'percent', 'value' => 50, 'expires_at' => now()->subDay()]);
        Coupon::create(['code' => 'BIG', 'type' => 'fixed', 'value' => 20, 'min_total' => 500]);
        $u = $this->customer(); $this->addToCart($u, $this->variant(5, 100));
        $this->post('/cart/coupon', ['code' => 'OLD'])->assertSessionHasErrors('code');
        $this->post('/cart/coupon', ['code' => 'BIG'])->assertSessionHasErrors('code');
    }

    public function test_cancelling_order_restocks_items(): void
    {
        $u = $this->customer(); $v = $this->variant(5);
        $this->addToCart($u, $v, 2);
        $this->post('/checkout', $this->address());
        $order = $u->orders()->first();

        $this->actingAs($this->admin())->put("/admin/orders/{$order->id}", ['status' => 'cancelled'])->assertRedirect();
        $this->assertSame(5, $v->fresh()->stock);
    }

    public function test_admin_can_create_product_with_variants(): void
    {
        $this->variant(); // seeds category 1
        $cat = \App\Models\Category::first();
        $this->actingAs($this->admin())->post('/admin/products', [
            'name' => 'New Dress', 'category_id' => $cat->id, 'description' => 'x', 'price' => 120, 'is_active' => 1,
            'variants' => [['size' => 'S', 'color' => 'Ivory', 'stock' => 4]],
        ])->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['name' => 'New Dress']);
        $this->assertDatabaseHas('product_variants', ['size' => 'S', 'color' => 'Ivory', 'stock' => 4]);
    }
}
