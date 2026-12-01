<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Add category_type and is_touch_base to jewellery_categories
        Schema::table('jewellery_categories', function (Blueprint $table) {
            $table->string('category_type', 20)->default('item')->after('slug'); // 'item' (Storefront user category) or 'touch' (Admin touch benchmark)
            $table->boolean('is_touch_base')->default(false)->after('category_type');
            $table->index(['category_type', 'is_active']);
            $table->index('is_touch_base');
        });

        // 2. Add touch_category_id to jewellery_items
        Schema::table('jewellery_items', function (Blueprint $table) {
            $table->unsignedBigInteger('touch_category_id')->nullable()->after('jewellery_category_id');
            $table->foreign('touch_category_id')->references('id')->on('jewellery_categories')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jewellery_items', function (Blueprint $table) {
            $table->dropForeign(['touch_category_id']);
            $table->dropColumn('touch_category_id');
        });

        Schema::table('jewellery_categories', function (Blueprint $table) {
            $table->dropIndex(['category_type', 'is_active']);
            $table->dropIndex(['is_touch_base']);
            $table->dropColumn(['category_type', 'is_touch_base']);
        });
    }
};
