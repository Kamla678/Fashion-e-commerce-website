<?php
namespace Database\Seeders;

use App\Models\{Brand, Category, Coupon, Product, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\{Hash, Storage};
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@maisonrose.test', 'password' => Hash::make('Admin@12345'), 'role' => 'admin']);
        User::create(['name' => 'Sara', 'email' => 'sara@example.com', 'password' => Hash::make('Password123'), 'role' => 'customer']);

        $cats = collect(['Evening', 'Day', 'Maxi', 'Midi', 'Occasion'])
            ->mapWithKeys(fn ($n) => [$n => Category::create(['name' => $n, 'slug' => Str::slug($n)])]);
        $brands = collect(['Maison Rosé', 'Aurelia', 'Noor Atelier'])
            ->map(fn ($n) => Brand::create(['name' => $n, 'slug' => Str::slug($n)]))->values();

        $items = [
            ['Camille Satin Dress', 'Evening', 129, 169, true],
            ['Isla Linen Midi', 'Midi', 99, null, true],
            ['Noor Evening Gown', 'Evening', 189, 239, false],
            ['Rosalie Wrap Dress', 'Day', 115, null, true],
            ['Aurelia Gold Slip', 'Occasion', 149, 179, false],
            ['Margot Floral Maxi', 'Maxi', 135, null, true],
            ['Elise Bow Dress', 'Day', 109, null, false],
            ['Vivienne Lace Dress', 'Occasion', 165, 195, true],
        ];
        $colors = ['Blush', 'Ivory', 'Black', 'Gold'];

        foreach ($items as $i => [$name, $cat, $price, $sale, $featured]) {
            $p = Product::create([
                'category_id' => $cats[$cat]->id, 'brand_id' => $brands[$i % 3]->id,
                'name' => $name, 'slug' => Str::slug($name),
                'description' => "$name — a soft, elegant silhouette in premium fabric, made for your most beautiful moments.",
                'price' => $price * 30, 'sale_price' => $sale ? $sale * 30 : null, 'is_featured' => $featured, 'sold_count' => rand(5, 120),
            ]);
            $img = database_path("seeders/images/{$p->slug}.svg");
            if (is_file($img)) {
                Storage::disk('public')->put("products/{$p->slug}.svg", file_get_contents($img));
                $p->images()->create(['path' => "products/{$p->slug}.svg"]);
            }
            foreach (['S', 'M', 'L'] as $size) {
                foreach (array_slice($colors, $i % 2, 2) as $color) {
                    $p->variants()->create(['size' => $size, 'color' => $color, 'sku' => strtoupper(Str::random(3)) . "-$p->id-$size-$color", 'stock' => rand(0, 15)]);
                }
            }
        }

        Coupon::create(['code' => 'ROSE30', 'type' => 'percent', 'value' => 30, 'min_total' => 3000, 'expires_at' => now()->addMonths(3)]);
        Coupon::create(['code' => 'WELCOME10', 'type' => 'percent', 'value' => 10]);
    }
}
