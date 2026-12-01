<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('student')->after('email'); // admin, mentor, student
            $table->string('phone')->nullable()->after('role');
            $table->string('avatar')->nullable()->after('phone');
            $table->unsignedTinyInteger('standard_grade')->nullable()->after('avatar'); // 1 to 10
            $table->string('verification_status')->default('approved')->after('standard_grade'); // approved, pending, rejected
            $table->boolean('is_active')->default(true)->after('verification_status');
            $table->string('qualification')->nullable()->after('is_active');
            $table->text('bio')->nullable()->after('qualification');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'phone',
                'avatar',
                'standard_grade',
                'verification_status',
                'is_active',
                'qualification',
                'bio',
            ]);
        });
    }
};
