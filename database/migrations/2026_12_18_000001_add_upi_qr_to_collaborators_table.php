<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collaborators', function (Blueprint $table) {
            if (!Schema::hasColumn('collaborators', 'upi_id')) {
                $table->string('upi_id', 120)->nullable()->after('whatsapp_number');
            }
            if (!Schema::hasColumn('collaborators', 'upi_qr')) {
                $table->string('upi_qr', 500)->nullable()->after('upi_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('collaborators', function (Blueprint $table) {
            foreach (['upi_qr', 'upi_id'] as $col) {
                if (Schema::hasColumn('collaborators', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
