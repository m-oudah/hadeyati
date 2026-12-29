<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('cart_items')) {
            return;
        }

        Schema::table('cart_items', function (Blueprint $table) {
            if (!Schema::hasColumn('cart_items', 'current_step')) {
                $table->unsignedTinyInteger('current_step')->default(1)->after('subtotal_usd');
            }
            if (!Schema::hasColumn('cart_items', 'checkout_state_json')) {
                $table->json('checkout_state_json')->nullable()->after('current_step');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('cart_items')) {
            return;
        }

        Schema::table('cart_items', function (Blueprint $table) {
            $cols = array_values(array_filter(['current_step', 'checkout_state_json'], fn ($c) => Schema::hasColumn('cart_items', $c)));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
