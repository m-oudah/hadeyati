<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'wallet_balance_usd')) {
                    $table->decimal('wallet_balance_usd', 10, 4)->default(0)->after('is_active');
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'wallet_used_usd')) {
                    $table->decimal('wallet_used_usd', 10, 4)->default(0)->after('total_usd');
                }
                if (!Schema::hasColumn('orders', 'wallet_refunded_at')) {
                    $table->timestamp('wallet_refunded_at')->nullable()->after('refunded_at');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'wallet_balance_usd')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('wallet_balance_usd');
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $cols = array_values(array_filter(['wallet_used_usd', 'wallet_refunded_at'], fn ($c) => Schema::hasColumn('orders', $c)));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
