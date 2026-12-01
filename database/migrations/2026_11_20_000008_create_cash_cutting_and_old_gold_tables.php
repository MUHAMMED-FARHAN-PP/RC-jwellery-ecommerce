<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 24K Cash Cutting Bookings Table
        Schema::create('cash_cutting_bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_number')->unique(); // e.g. CC-2026-1001
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            
            $table->string('customer_name');
            $table->string('customer_mobile');
            $table->string('customer_pan')->nullable(); // Mandatory for bullion cash cutting in India
            $table->text('address')->nullable();

            $table->decimal('gold_weight_grams', 10, 3); // e.g. 10.000, 50.000, 100.000 grams 24K
            $table->decimal('board_rate_24k', 10, 2); // Regular retail 24K rate
            $table->decimal('cash_cut_rate_24k', 10, 2); // Special discounted cash cutting rate
            $table->decimal('cash_discount_per_gram', 10, 2); // Discount given per gram
            
            $table->decimal('total_amount_at_board_rate', 12, 2);
            $table->decimal('total_discount', 12, 2);
            $table->decimal('net_payable_amount', 12, 2);
            $table->decimal('advance_paid', 12, 2)->default(0.00);
            $table->decimal('balance_due', 12, 2)->default(0.00);

            $table->string('payment_method')->default('cash'); // cash, rtgs, upi
            $table->string('delivery_preference')->default('store_pickup'); // store_pickup, insured_vault, delivery
            $table->string('booking_status')->default('confirmed'); // confirmed, completed, cancelled
            $table->text('notes')->nullable();

            $table->timestamps();
        });

        // Old Gold Evaluation / Exchange Requests Table
        Schema::create('old_gold_evaluations', function (Blueprint $table) {
            $table->id();
            $table->string('evaluation_number')->unique(); // e.g. OG-2026-501
            $table->string('customer_name');
            $table->string('customer_mobile');
            $table->string('item_description')->nullable(); // e.g. "Old 22K Bangle & Chain"

            // Weight and Purity details
            $table->decimal('gross_weight', 8, 3);
            $table->decimal('stone_wax_deduction', 8, 3)->default(0.000); // Dust, wax, stone
            $table->decimal('net_melting_weight', 8, 3); // Gross - deduction

            $table->decimal('touch_purity', 5, 2); // e.g. 91.6, 85.0, 75.0, 92.0
            $table->decimal('melting_loss_percent', 5, 2)->default(1.00); // 1% testing/melting loss
            $table->decimal('fine_gold_grams', 8, 3); // Pure 24K equivalent grams

            $table->decimal('applied_buying_rate', 10, 2); // Today's old gold buying rate per gram
            $table->decimal('total_exchange_value', 12, 2); // Full credit for new jewellery
            $table->decimal('cash_payout_value', 12, 2); // Net if customer takes immediate cash

            $table->string('exchange_type')->default('exchange_jewellery'); // exchange_jewellery, cash_payout
            $table->string('status')->default('estimated'); // estimated, verified_at_store, exchanged, completed
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('old_gold_evaluations');
        Schema::dropIfExists('cash_cutting_bookings');
    }
};
