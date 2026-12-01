<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jewellery_categories', function (Blueprint $table) {
            $table->decimal('benchmark_weight', 8, 3)->nullable()->default(8.000)->after('min_making_charge');
            $table->decimal('min_weight', 8, 3)->nullable()->after('benchmark_weight');
            $table->decimal('max_weight', 8, 3)->nullable()->after('min_weight');
        });
    }

    public function down(): void
    {
        Schema::table('jewellery_categories', function (Blueprint $table) {
            $table->dropColumn(['benchmark_weight', 'min_weight', 'max_weight']);
        });
    }
};
