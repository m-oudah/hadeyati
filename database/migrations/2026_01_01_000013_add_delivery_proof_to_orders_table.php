<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'delivery_proof_photo')) {
                $table->string('delivery_proof_photo')->nullable()->after('delivered_at');
            }
            if (!Schema::hasColumn('orders', 'delivery_proof_note')) {
                $table->text('delivery_proof_note')->nullable()->after('delivery_proof_photo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'delivery_proof_note')) {
                $table->dropColumn('delivery_proof_note');
            }
            if (Schema::hasColumn('orders', 'delivery_proof_photo')) {
                $table->dropColumn('delivery_proof_photo');
            }
        });
    }
};
