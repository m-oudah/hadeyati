<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('merchant_accounts')) {
            Schema::create('merchant_accounts', function (Blueprint $table) {
                $table->id();
                $table->string('name', 160);
                $table->enum('type', ['wholesaler', 'distributor'])->default('wholesaler')->index();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('phone', 32)->nullable();
                $table->foreignId('governorate_id')->nullable()->constrained('governorates')->nullOnDelete();
                $table->string('address', 255)->nullable();
                $table->decimal('opening_balance_nis', 12, 2)->default(0);
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true)->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('merchant_transactions')) {
            Schema::create('merchant_transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('merchant_account_id')->constrained('merchant_accounts')->cascadeOnDelete();
                $table->enum('type', ['charge', 'payment'])->index(); // charge = مستحق للتاجر, payment = دفعة مالية مسدّدة
                $table->decimal('amount_nis', 12, 2);
                $table->string('payment_method', 40)->nullable(); // cash | bank_transfer | jawwal_pay | check | other
                $table->string('reference_no', 80)->nullable();
                $table->date('transaction_date')->index();
                $table->string('description', 255)->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }

        // Auto-sync existing accredited distributors (supermarkets) into merchant_accounts
        if (Schema::hasTable('users') && Schema::hasTable('merchant_accounts')) {
            $distributors = DB::table('users')->where('role', 'distributor')->get();
            foreach ($distributors as $dist) {
                $exists = DB::table('merchant_accounts')->where('user_id', $dist->id)->exists();
                if (!$exists) {
                    DB::table('merchant_accounts')->insert([
                        'name' => $dist->name,
                        'type' => 'distributor',
                        'user_id' => $dist->id,
                        'phone' => $dist->phone,
                        'governorate_id' => $dist->governorate_id,
                        'address' => $dist->organization_name,
                        'opening_balance_nis' => 0,
                        'is_active' => (bool) ($dist->is_active ?? true),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('merchant_transactions');
        Schema::dropIfExists('merchant_accounts');
    }
};
