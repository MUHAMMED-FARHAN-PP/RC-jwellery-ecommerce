<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_investment_accounts', function (Blueprint $table) {
            $table->string('verification_status')->default('pending')->after('status'); // pending, verified, rejected
            $table->timestamp('verified_at')->nullable()->after('verification_status');
            $table->foreignId('verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            $table->decimal('verified_amount', 12, 2)->nullable()->after('verified_by');
            $table->text('rejection_reason')->nullable()->after('verified_amount');
            $table->string('first_payment_method')->nullable()->after('rejection_reason');
            $table->string('first_payment_reference')->nullable()->after('first_payment_method');
        });

        Schema::table('investment_scheme_installments', function (Blueprint $table) {
            $table->timestamp('verified_at')->nullable()->after('status');
            $table->foreignId('verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('investment_scheme_installments', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn(['verified_at', 'verified_by']);
        });

        Schema::table('customer_investment_accounts', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn([
                'verification_status',
                'verified_at',
                'verified_by',
                'verified_amount',
                'rejection_reason',
                'first_payment_method',
                'first_payment_reference',
            ]);
        });
    }
};
