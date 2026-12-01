<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('metal_rates', function (Blueprint $table) {
            $table->id();
            $table->string('metal')->default('gold'); // gold, silver, platinum
            $table->string('purity', 20); // 24K, 22K, 18K, 14K, 999, 925
            $table->string('name'); // e.g. "24K Pure Gold (99.9%)"
            $table->decimal('rate_per_gram', 10, 2); // e.g. 7650.00
            $table->string('currency', 10)->default('INR');
            $table->string('currency_symbol', 10)->default('₹');
            $table->boolean('is_active')->default(true);
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['metal', 'purity']);
        });

        Schema::create('metal_rate_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('metal_rate_id')->constrained('metal_rates')->cascadeOnDelete();
            $table->string('metal');
            $table->string('purity');
            $table->decimal('old_rate', 10, 2)->nullable();
            $table->decimal('new_rate', 10, 2);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('notes')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('metal_rate_histories');
        Schema::dropIfExists('metal_rates');
    }
};
