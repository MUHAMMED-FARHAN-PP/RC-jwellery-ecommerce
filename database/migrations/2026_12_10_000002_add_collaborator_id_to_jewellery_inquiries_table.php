<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jewellery_inquiries', function (Blueprint $table) {
            $table->foreignId('collaborator_id')->nullable()->after('jewellery_item_id')->constrained('collaborators')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jewellery_inquiries', function (Blueprint $table) {
            $table->dropConstrainedForeignId('collaborator_id');
        });
    }
};
