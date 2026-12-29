<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'assigned_beneficiary_ids')) {
                $table->json('assigned_beneficiary_ids')->nullable()->after('beneficiary_pool_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'assigned_beneficiary_ids')) {
                $table->dropColumn('assigned_beneficiary_ids');
            }
        });
    }
};
