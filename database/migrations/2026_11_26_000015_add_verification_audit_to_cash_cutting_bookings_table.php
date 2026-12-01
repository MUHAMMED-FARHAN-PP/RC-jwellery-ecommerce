<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cash_cutting_bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('cash_cutting_bookings', 'verified_by')) {
                $table->unsignedBigInteger('verified_by')->nullable()->after('payment_status');
            }
            if (!Schema::hasColumn('cash_cutting_bookings', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verified_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('cash_cutting_bookings', function (Blueprint $table) {
            $table->dropColumn(['verified_by', 'verified_at']);
        });
    }
};
