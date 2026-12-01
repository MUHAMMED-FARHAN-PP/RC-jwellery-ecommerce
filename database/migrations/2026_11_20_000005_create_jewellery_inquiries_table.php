<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jewellery_inquiries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jewellery_item_id')->nullable()->constrained('jewellery_items')->nullOnDelete();
            $table->string('name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->string('inquiry_type')->default('product_inquiry'); // product_inquiry, custom_design, rate_alert, store_visit
            $table->decimal('desired_weight', 8, 3)->nullable();
            $table->string('preferred_purity', 20)->nullable();
            $table->text('message')->nullable();
            $table->string('status')->default('new'); // new, in_progress, responded, closed
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jewellery_inquiries');
    }
};
