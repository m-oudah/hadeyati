<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiary_pool', function (Blueprint $table) {
            if (!Schema::hasColumn('beneficiary_pool', 'national_id_hash')) {
                $table->string('national_id_hash', 64)->nullable()->index()->after('national_id_encrypted');
            }
        });
    }

    public function down(): void
    {
        Schema::table('beneficiary_pool', function (Blueprint $table) {
            if (Schema::hasColumn('beneficiary_pool', 'national_id_hash')) {
                $table->dropIndex(['national_id_hash']);
                $table->dropColumn('national_id_hash');
            }
        });
    }
};
