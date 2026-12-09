<?php
namespace Tests\Concerns;

use App\Models\{Brand, Category, Product, ProductVariant, User};

trait MakesShop
{
    protected function customer(): User
    {
        return User::create(['name' => 'Test', 'email' => fake()->unique()->safeEmail(), 'password' => 'Password123', 'role' => 'customer']);
    }

    protected function admin(): User
    {
        return User::create(['name' => 'Admin', 'email' => fake()->unique()->safeEmail(), 'password' => 'Password123', 'role' => 'admin']);
    }

    protected function variant(int $stock = 5, float $price = 100, ?float $sale = null, string $name = 'Test Dress'): ProductVariant
    {
        $cat = Category::firstOrCreate(['slug' => 'evening'], ['name' => 'Evening']);
        $brand = Brand::firstOrCreate(['slug' => 'maison'], ['name' => 'Maison']);
        $p = Product::create(['category_id' => $cat->id, 'brand_id' => $brand->id, 'name' => $name,
            'slug' => str($name)->slug().'-'.uniqid(), 'description' => 'Lovely dress', 'price' => $price, 'sale_price' => $sale]);
        return $p->variants()->create(['size' => 'M', 'color' => 'Blush', 'sku' => uniqid('SKU'), 'stock' => $stock]);
    }

    protected function address(): array
    {
        return ['street' => '1 Nile St', 'city' => 'Cairo', 'country' => 'Egypt', 'phone' => '01000000000'];
    }
}
