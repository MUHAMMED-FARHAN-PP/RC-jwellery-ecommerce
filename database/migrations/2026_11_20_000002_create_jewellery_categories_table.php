<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jewellery_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->string('icon')->nullable(); // fontawesome icon class or svg
            // Making charge model:
            // 'percentage': e.g. 12% of total gold value
            // 'per_gram': e.g. ₹550 per gram of gold
            // 'flat': fixed ₹ amount per piece
            $table->string('making_charge_type')->default('percentage'); 
            $table->decimal('making_charge_value', 10, 2)->default(12.00);
            $table->decimal('min_making_charge', 10, 2)->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jewellery_categories');
    }
};
