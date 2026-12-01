<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_cutting_bookings', function (Blueprint $table) {
            $table->string('trade_type')->default('buy')->after('booking_number'); // 'buy' (Cash-to-Gold) or 'sell' (Gold-to-Cash)
            $table->decimal('cost_price_per_gram', 10, 2)->nullable()->after('cash_cut_rate_24k'); // Cost basis per gram for P&L
            $table->decimal('payout_rate_24k', 10, 2)->nullable()->after('cost_price_per_gram'); // Rate applied on sell/liquidation
            $table->decimal('profit_loss_amount', 12, 2)->nullable()->after('net_payable_amount'); // Realized or estimated profit/loss
            $table->decimal('profit_loss_percent', 6, 2)->nullable()->after('profit_loss_amount'); // Profit/loss %
        });
    }

    public function down(): void
    {
        Schema::table('cash_cutting_bookings', function (Blueprint $table) {
            $table->dropColumn([
                'trade_type',
                'cost_price_per_gram',
                'payout_rate_24k',
                'profit_loss_amount',
                'profit_loss_percent',
            ]);
        });
    }
};
