<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('jewellery_inquiries', function (Blueprint $table) {
            if (!Schema::hasColumn('jewellery_inquiries', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('collaborator_id')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('jewellery_inquiries', 'preferred_reply_channel')) {
                $table->string('preferred_reply_channel', 30)->default('in_house_chat')->after('inquiry_type');
            }
        });

        if (!Schema::hasTable('inquiry_messages')) {
            Schema::create('inquiry_messages', function (Blueprint $table) {
                $table->id();
                $table->foreignId('jewellery_inquiry_id')->constrained('jewellery_inquiries')->cascadeOnDelete();
                $table->string('sender_type', 20); // 'customer' or 'admin'
                $table->string('sender_name', 120);
                $table->text('message');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('inquiry_messages');

        Schema::table('jewellery_inquiries', function (Blueprint $table) {
            if (Schema::hasColumn('jewellery_inquiries', 'user_id')) {
                $table->dropConstrainedForeignId('user_id');
            }
            if (Schema::hasColumn('jewellery_inquiries', 'preferred_reply_channel')) {
                $table->dropColumn('preferred_reply_channel');
            }
        });
    }
};
