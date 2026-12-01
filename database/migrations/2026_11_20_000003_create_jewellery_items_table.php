<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jewellery_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jewellery_category_id')->constrained('jewellery_categories')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sku')->unique();
            $table->string('metal_type')->default('gold'); // gold, silver, platinum
            $table->string('purity', 20)->default('22K'); // 24K, 22K, 18K, 14K, 999
            
            // Weights (in grams, 3 decimal precision e.g. 12.350 g)
            $table->decimal('gross_weight', 8, 3);
            $table->decimal('stone_weight', 8, 3)->default(0.000);
            $table->decimal('net_gold_weight', 8, 3);

            // Making charge override (null = use category's default)
            $table->string('making_charge_type')->nullable(); // 'inherit', 'percentage', 'per_gram', 'flat'
            $table->decimal('making_charge_value', 10, 2)->nullable();

            // Gemstones / Diamonds
            $table->decimal('stone_price', 10, 2)->default(0.00);
            $table->string('stone_description')->nullable(); // e.g. "0.35 ct VVS Diamond"

            // Certification & Hallmark
            $table->boolean('hallmark_certified')->default(true); // BIS 916
            $table->string('huid_code')->nullable(); // 6-digit Hallmark Unique ID

            // Classification
            $table->string('gender')->default('women'); // women, men, unisex, kids
            $table->string('occasion')->nullable(); // Bridal, Daily Wear, Party, Gifting
            $table->string('size')->nullable(); // e.g. "Size 14", "2.4 Bangle", "18 Inch"
            $table->text('description')->nullable();

            // Media
            $table->string('primary_image')->nullable();
            $table->json('gallery_images')->nullable();

            // Inventory & Flags
            $table->integer('stock_quantity')->default(5);
            $table->boolean('is_available')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_trending')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jewellery_items');
    }
};
