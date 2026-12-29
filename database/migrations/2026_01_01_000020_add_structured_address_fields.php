<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('beneficiary_pool')) {
            Schema::table('beneficiary_pool', function (Blueprint $table) {
                if (!Schema::hasColumn('beneficiary_pool', 'neighborhood')) {
                    $table->string('neighborhood', 120)->nullable()->after('city_id');
                }
                if (!Schema::hasColumn('beneficiary_pool', 'nearest_landmark')) {
                    $table->string('nearest_landmark', 180)->nullable()->after('neighborhood');
                }
            });
        }

        if (Schema::hasTable('organization_candidates')) {
            Schema::table('organization_candidates', function (Blueprint $table) {
                if (!Schema::hasColumn('organization_candidates', 'city_id')) {
                    $table->foreignId('city_id')->nullable()->after('governorate_id')->constrained('cities')->nullOnDelete();
                }
                if (!Schema::hasColumn('organization_candidates', 'neighborhood')) {
                    $table->string('neighborhood', 120)->nullable()->after('city_id');
                }
                if (!Schema::hasColumn('organization_candidates', 'nearest_landmark')) {
                    $table->string('nearest_landmark', 180)->nullable()->after('neighborhood');
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                if (!Schema::hasColumn('orders', 'recipient_neighborhood')) {
                    $table->string('recipient_neighborhood', 120)->nullable()->after('city_id');
                }
                if (!Schema::hasColumn('orders', 'recipient_nearest_landmark')) {
                    $table->string('recipient_nearest_landmark', 180)->nullable()->after('recipient_neighborhood');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('beneficiary_pool')) {
            Schema::table('beneficiary_pool', function (Blueprint $table) {
                $cols = array_values(array_filter(['neighborhood', 'nearest_landmark'], fn ($c) => Schema::hasColumn('beneficiary_pool', $c)));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('organization_candidates')) {
            Schema::table('organization_candidates', function (Blueprint $table) {
                $cols = array_values(array_filter(['neighborhood', 'nearest_landmark'], fn ($c) => Schema::hasColumn('organization_candidates', $c)));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }

        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $cols = array_values(array_filter(['recipient_neighborhood', 'recipient_nearest_landmark'], fn ($c) => Schema::hasColumn('orders', $c)));
                if (!empty($cols)) {
                    $table->dropColumn($cols);
                }
            });
        }
    }
};
