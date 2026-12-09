<?php
namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesShop;
use Tests\TestCase;

class AuthAndRolesTest extends TestCase
{
    use RefreshDatabase, MakesShop;

    public function test_register_creates_customer_with_hashed_password(): void
    {
        $this->post('/register', ['name' => 'Sara', 'email' => 'sara@test.com', 'password' => 'Password123', 'password_confirmation' => 'Password123'])
            ->assertRedirect('/');
        $u = User::where('email', 'sara@test.com')->first();
        $this->assertSame('customer', $u->role);
        $this->assertNotSame('Password123', $u->password);
        $this->assertAuthenticatedAs($u);
    }

    public function test_cannot_register_as_admin_via_request(): void
    {
        $this->post('/register', ['name' => 'Evil', 'email' => 'evil@test.com', 'role' => 'admin', 'password' => 'Password123', 'password_confirmation' => 'Password123']);
        $this->assertSame('customer', User::where('email', 'evil@test.com')->value('role'));
    }

    public function test_login_fails_with_wrong_password(): void
    {
        $u = $this->customer();
        $this->post('/login', ['email' => $u->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_from_cart_and_admin(): void
    {
        $this->get('/cart')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_customer_gets_403_on_admin_and_admin_gets_200(): void
    {
        $this->actingAs($this->customer())->get('/admin')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin')->assertOk();
    }

    public function test_customer_cannot_view_someone_elses_order(): void
    {
        $v = $this->variant();
        $owner = $this->customer();
        $this->actingAs($owner)->post('/cart', ['product_id' => $v->product_id, 'size' => 'M', 'color' => 'Blush', 'quantity' => 1]);
        $this->post('/checkout', $this->address());
        $order = $owner->orders()->first();

        $this->actingAs($this->customer())->get("/account/orders/{$order->id}")->assertForbidden();
    }
}
