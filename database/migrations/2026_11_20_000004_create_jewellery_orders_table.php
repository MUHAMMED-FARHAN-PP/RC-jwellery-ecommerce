<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jewellery_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // e.g. RCJ-202611-1001
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->string('customer_name');
            $table->string('customer_email');
            $table->string('customer_phone');
            $table->text('shipping_address');
            $table->string('city');
            $table->string('state')->default('State');
            $table->string('pincode');

            $table->string('payment_method')->default('cod'); // cod, upi, bank_transfer, store_pickup
            $table->string('payment_status')->default('pending'); // pending, paid, verified, failed
            $table->string('payment_reference')->nullable();
            $table->string('payment_proof')->nullable();

            $table->string('order_status')->default('pending'); // pending, confirmed, crafting, dispatched, delivered, cancelled

            // Snapshot of gold rates at time of placing order
            $table->json('gold_rates_snapshot')->nullable();

            $table->decimal('gold_total', 12, 2)->default(0.00);
            $table->decimal('making_charge_total', 12, 2)->default(0.00);
            $table->decimal('stone_total', 12, 2)->default(0.00);
            $table->decimal('tax_percent', 5, 2)->default(3.00); // 3% GST
            $table->decimal('tax_total', 12, 2)->default(0.00);
            $table->decimal('grand_total', 12, 2)->default(0.00);
            $table->text('notes')->nullable();

            $table->timestamps();
        });

        Schema::create('jewellery_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jewellery_order_id')->constrained('jewellery_orders')->cascadeOnDelete();
            $table->foreignId('jewellery_item_id')->nullable()->constrained('jewellery_items')->nullOnDelete();
            
            $table->string('item_name');
            $table->string('sku');
            $table->string('metal_type')->default('gold');
            $table->string('purity', 20)->default('22K');
            
            $table->decimal('gross_weight', 8, 3);
            $table->decimal('stone_weight', 8, 3)->default(0.000);
            $table->decimal('net_gold_weight', 8, 3);
            
            $table->decimal('rate_per_gram_applied', 10, 2);
            $table->decimal('gold_amount', 12, 2);
            
            $table->string('making_charge_type');
            $table->decimal('making_charge_rate', 10, 2);
            $table->decimal('making_charge_amount', 12, 2);
            
            $table->decimal('stone_amount', 12, 2)->default(0.00);
            $table->decimal('subtotal_amount', 12, 2);
            $table->decimal('tax_amount', 12, 2);
            $table->decimal('total_amount', 12, 2);
            
            $table->integer('quantity')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jewellery_order_items');
        Schema::dropIfExists('jewellery_orders');
    }
};
