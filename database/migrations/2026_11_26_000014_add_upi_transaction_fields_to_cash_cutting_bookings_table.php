<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_cutting_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('cash_cutting_bookings', 'upi_transaction_id')) {
                $table->string('upi_transaction_id')->nullable()->after('payment_method');
            }
            if (!Schema::hasColumn('cash_cutting_bookings', 'upi_id')) {
                $table->string('upi_id')->nullable()->after('upi_transaction_id');
            }
            if (!Schema::hasColumn('cash_cutting_bookings', 'payment_status')) {
                $table->string('payment_status')->default('pending')->after('upi_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cash_cutting_bookings', function (Blueprint $table) {
            $table->dropColumn(['upi_transaction_id', 'upi_id', 'payment_status']);
        });
    }
};
