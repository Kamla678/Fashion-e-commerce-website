<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesShop;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase, MakesShop;

    public function test_home_and_shop_render(): void
    {
        $this->variant(5, 100, null, 'Rose Gown');
        $this->get('/')->assertOk()->assertSee('Rose Gown');
        $this->get('/shop')->assertOk()->assertSee('Rose Gown');
    }

    public function test_search_and_price_filters(): void
    {
        $this->variant(5, 50, null, 'Cheap Linen');
        $this->variant(5, 300, null, 'Pricey Satin');
        $this->get('/shop?search=Satin')->assertSee('Pricey Satin')->assertDontSee('Cheap Linen');
        $this->get('/shop?max=100')->assertSee('Cheap Linen')->assertDontSee('Pricey Satin');
    }

    public function test_sorting_by_price(): void
    {
        $this->variant(5, 300, null, 'Zed Expensive');
        $this->variant(5, 50, null, 'Aaa Cheap');
        $this->get('/shop?sort=price_asc')->assertSeeInOrder(['Aaa Cheap', 'Zed Expensive']);
    }

    public function test_hidden_product_returns_404(): void
    {
        $v = $this->variant();
        $v->product->update(['is_active' => false]);
        $this->get("/product/{$v->product->slug}")->assertNotFound();
    }

    public function test_invalid_filter_input_is_rejected(): void
    {
        $this->get('/shop?sort=drop_table')->assertSessionHasErrors('sort');
    }
}
