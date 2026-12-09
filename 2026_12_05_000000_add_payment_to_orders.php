<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->string('payment_method')->default('cod');     // cod | card
            $t->string('payment_status')->default('unpaid');  // unpaid | paid | failed
            $t->string('paymob_transaction_id')->nullable()->unique();
        });
    }

    public function down(): void
    {
        Schema::table('orders', fn (Blueprint $t) => $t->dropColumn(['payment_method', 'payment_status', 'paymob_transaction_id']));
    }
};
