<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('organization_candidates', function (Blueprint $table) {
            if (!Schema::hasColumn('organization_candidates', 'national_id_encrypted')) {
                $table->text('national_id_encrypted')->nullable()->after('full_name_encrypted');
            }
            if (!Schema::hasColumn('organization_candidates', 'national_id_hash')) {
                $table->string('national_id_hash', 64)->nullable()->index()->after('national_id_encrypted');
            }
            if (!Schema::hasColumn('organization_candidates', 'priority')) {
                $table->string('priority', 20)->default('medium')->index()->after('family_size');
            }
        });
    }

    public function down(): void
    {
        Schema::table('organization_candidates', function (Blueprint $table) {
            foreach (['priority', 'national_id_hash', 'national_id_encrypted'] as $col) {
                if (Schema::hasColumn('organization_candidates', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
