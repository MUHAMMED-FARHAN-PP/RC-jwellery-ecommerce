<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jewellery_orders', function (Blueprint $table) {
            if (!Schema::hasColumn('jewellery_orders', 'advance_due_date')) {
                $table->date('advance_due_date')->nullable()->after('balance_due');
            }
        });
    }

    public function down(): void
    {
        Schema::table('jewellery_orders', function (Blueprint $table) {
            if (Schema::hasColumn('jewellery_orders', 'advance_due_date')) {
                $table->dropColumn('advance_due_date');
            }
        });
    }
};
