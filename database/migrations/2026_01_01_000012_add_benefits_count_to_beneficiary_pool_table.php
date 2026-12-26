<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiary_pool', function (Blueprint $table) {
            $table->unsignedInteger('benefits_count')->default(0)->after('family_size');
            $table->index('benefits_count');
        });
    }

    public function down(): void
    {
        Schema::table('beneficiary_pool', function (Blueprint $table) {
            $table->dropIndex(['benefits_count']);
            $table->dropColumn('benefits_count');
        });
    }
};
