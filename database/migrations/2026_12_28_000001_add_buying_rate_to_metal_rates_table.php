<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('metal_rates', function (Blueprint $table) {
            if (!Schema::hasColumn('metal_rates', 'buying_rate_per_gram')) {
                $table->decimal('buying_rate_per_gram', 12, 2)->nullable()->after('rate_per_gram');
            }
        });
    }

    public function down(): void
    {
        Schema::table('metal_rates', function (Blueprint $table) {
            if (Schema::hasColumn('metal_rates', 'buying_rate_per_gram')) {
                $table->dropColumn('buying_rate_per_gram');
            }
        });
    }
};
