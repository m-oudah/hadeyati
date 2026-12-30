<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('organization_batches')) {
            return;
        }

        Schema::table('organization_batches', function (Blueprint $table) {
            if (!Schema::hasColumn('organization_batches', 'current_step')) {
                $table->unsignedTinyInteger('current_step')->default(1)->after('status');
            }
            if (!Schema::hasColumn('organization_batches', 'draft_state_json')) {
                $table->json('draft_state_json')->nullable()->after('current_step');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('organization_batches')) {
            return;
        }

        Schema::table('organization_batches', function (Blueprint $table) {
            $cols = array_values(array_filter(['current_step', 'draft_state_json'], fn ($c) => Schema::hasColumn('organization_batches', $c)));
            if (!empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
