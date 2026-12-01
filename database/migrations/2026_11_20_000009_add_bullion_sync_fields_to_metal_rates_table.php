<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('metal_rates', function (Blueprint $table) {
            $table->decimal('live_bullion_base_rate', 10, 2)->nullable()->after('rate_per_gram');
            $table->decimal('store_charge_value', 10, 2)->default(0.00)->after('live_bullion_base_rate');
            $table->timestamp('last_synced_at')->nullable()->after('updated_by');
            $table->string('sync_source', 100)->nullable()->after('last_synced_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('metal_rates', function (Blueprint $table) {
            $table->dropColumn([
                'live_bullion_base_rate',
                'store_charge_value',
                'last_synced_at',
                'sync_source',
            ]);
        });
    }
};
