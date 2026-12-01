<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add touch fields to jewellery_categories
        Schema::table('jewellery_categories', function (Blueprint $table) {
            $table->decimal('touch_value', 5, 2)->default(92.00)->after('slug'); // e.g. 92.00 to 105.00
            $table->string('touch_label', 50)->default('Touch 92')->after('touch_value'); // e.g. "Touch 92"
        });

        // Add touch fields to jewellery_items
        Schema::table('jewellery_items', function (Blueprint $table) {
            $table->decimal('touch_value', 5, 2)->nullable()->after('purity'); // item specific touch or inherits from category
        });

        // Add cash cutting rate and old gold buying rate to metal_rates
        Schema::table('metal_rates', function (Blueprint $table) {
            $table->decimal('cash_cutting_rate', 10, 2)->nullable()->after('rate_per_gram'); // For 24K cash cutting
            $table->decimal('old_gold_buying_rate', 10, 2)->nullable()->after('cash_cutting_rate'); // Buying rate from customers
        });
    }

    public function down(): void
    {
        Schema::table('jewellery_categories', function (Blueprint $table) {
            $table->dropColumn(['touch_value', 'touch_label']);
        });

        Schema::table('jewellery_items', function (Blueprint $table) {
            $table->dropColumn(['touch_value']);
        });

        Schema::table('metal_rates', function (Blueprint $table) {
            $table->dropColumn(['cash_cutting_rate', 'old_gold_buying_rate']);
        });
    }
};
