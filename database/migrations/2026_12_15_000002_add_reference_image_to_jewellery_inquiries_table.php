<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jewellery_inquiries', function (Blueprint $table) {
            $table->string('reference_image', 500)->nullable()->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('jewellery_inquiries', function (Blueprint $table) {
            $table->dropColumn('reference_image');
        });
    }
};
