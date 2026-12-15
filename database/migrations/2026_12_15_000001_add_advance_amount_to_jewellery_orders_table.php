<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jewellery_orders', function (Blueprint $table) {
            $table->decimal('advance_paid', 12, 2)->default(0)->after('grand_total');
            $table->decimal('balance_due', 12, 2)->default(0)->after('advance_paid');
        });
    }

    public function down(): void
    {
        Schema::table('jewellery_orders', function (Blueprint $table) {
            $table->dropColumn(['advance_paid', 'balance_due']);
        });
    }
};
