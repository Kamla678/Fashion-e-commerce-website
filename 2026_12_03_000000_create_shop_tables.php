<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone')->nullable();
            $t->enum('role', ['customer', 'admin'])->default('customer');
        });

        Schema::create('addresses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('street'); $t->string('city'); $t->string('country')->default('Egypt');
            $t->string('phone');
            $t->timestamps();
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $t->string('name'); $t->string('slug')->unique(); $t->string('image')->nullable();
            $t->timestamps();
        });

        Schema::create('brands', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('slug')->unique(); $t->string('logo')->nullable();
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained();
            $t->foreignId('brand_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name'); $t->string('slug')->unique(); $t->text('description');
            $t->decimal('price', 10, 2); $t->decimal('sale_price', 10, 2)->nullable();
            $t->boolean('is_featured')->default(false); $t->boolean('is_active')->default(true);
            $t->unsignedInteger('sold_count')->default(0);
            $t->timestamps();
            $t->index(['is_active', 'created_at']);
        });

        Schema::create('product_variants', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('size'); $t->string('color'); $t->string('sku')->unique();
            $t->unsignedInteger('stock')->default(0);
            $t->timestamps();
        });

        Schema::create('product_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('path'); $t->unsignedTinyInteger('sort_order')->default(0);
            $t->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('variant_id')->constrained('product_variants')->cascadeOnDelete();
            $t->unsignedInteger('quantity')->default(1);
            $t->timestamps();
            $t->unique(['user_id', 'variant_id']);
        });

        Schema::create('wishlists', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['user_id', 'product_id']);
        });

        Schema::create('coupons', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->enum('type', ['percent', 'fixed']); $t->decimal('value', 10, 2);
            $t->decimal('min_total', 10, 2)->default(0);
            $t->timestamp('expires_at')->nullable();
            $t->unsignedInteger('usage_limit')->nullable(); $t->unsignedInteger('used')->default(0);
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained();
            $t->foreignId('address_id')->constrained();
            $t->foreignId('coupon_id')->nullable()->constrained()->nullOnDelete();
            $t->decimal('subtotal', 10, 2); $t->decimal('discount', 10, 2)->default(0); $t->decimal('total', 10, 2);
            $t->enum('status', ['pending', 'paid', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $t->string('tracking_no')->nullable();
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('variant_id')->constrained('product_variants');
            $t->string('name'); $t->string('size'); $t->string('color');
            $t->decimal('price', 10, 2); $t->unsignedInteger('quantity');
            $t->timestamps();
        });

        Schema::create('newsletter_subscribers', function (Blueprint $t) {
            $t->id(); $t->string('email')->unique(); $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['newsletter_subscribers','order_items','orders','coupons','wishlists','cart_items','product_images','product_variants','products','brands','categories','addresses'] as $tbl) {
            Schema::dropIfExists($tbl);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['phone', 'role']));
    }
};
