<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders') && !Schema::hasColumn('orders', 'preparation_step')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->unsignedTinyInteger('preparation_step')->default(1)->after('delivery_status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('orders') && Schema::hasColumn('orders', 'preparation_step')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropColumn('preparation_step');
            });
        }
    }
};
