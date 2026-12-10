<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kerala_areas', function (Blueprint $table) {
            $table->id();
            $table->string('district', 100)->index();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('default_radius_km', 6, 2)->default(15.00);
            $table->timestamps();
        });

        Schema::create('collaborators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('area_id')->unique()->constrained('kerala_areas')->restrictOnDelete();
            $table->string('shop_name');
            $table->string('phone', 25);
            $table->string('whatsapp_number', 25)->nullable();
            $table->text('address')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->decimal('service_radius_km', 6, 2)->default(15.00);
            $table->decimal('commission_percent', 5, 2)->default(2.00);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('collaborator_commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collaborator_id')->constrained('collaborators')->cascadeOnDelete();
            $table->foreignId('area_id')->constrained('kerala_areas')->restrictOnDelete();
            $table->foreignId('jewellery_order_id')->nullable()->constrained('jewellery_orders')->nullOnDelete();
            $table->foreignId('old_gold_evaluation_id')->nullable()->constrained('old_gold_evaluations')->nullOnDelete();
            $table->string('transaction_type', 40)->index(); // jewellery_sale | old_gold_buy
            $table->string('reference_number', 80);
            $table->decimal('gross_amount', 12, 2);
            $table->decimal('commission_percent', 5, 2);
            $table->decimal('commission_amount', 12, 2);
            $table->string('status', 30)->default('pending')->index(); // pending | paid
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::table('jewellery_items', function (Blueprint $table) {
            $table->foreignId('collaborator_id')->nullable()->after('touch_category_id')->constrained('collaborators')->nullOnDelete();
        });

        Schema::table('jewellery_orders', function (Blueprint $table) {
            $table->foreignId('collaborator_id')->nullable()->after('user_id')->constrained('collaborators')->nullOnDelete();
        });

        Schema::table('old_gold_evaluations', function (Blueprint $table) {
            $table->foreignId('collaborator_id')->nullable()->after('id')->constrained('collaborators')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('old_gold_evaluations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('collaborator_id');
        });
        Schema::table('jewellery_orders', function (Blueprint $table) {
            $table->dropConstrainedForeignId('collaborator_id');
        });
        Schema::table('jewellery_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('collaborator_id');
        });
        Schema::dropIfExists('collaborator_commissions');
        Schema::dropIfExists('collaborators');
        Schema::dropIfExists('kerala_areas');
    }
};
