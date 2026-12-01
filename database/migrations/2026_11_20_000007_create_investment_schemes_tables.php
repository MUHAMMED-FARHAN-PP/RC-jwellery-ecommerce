<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Investment Schemes (Master Plans e.g. 11+1 Month Swarna Nidhi)
        Schema::create('investment_schemes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. "RC Swarna Nidhi (11+1 Month Scheme)"
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->integer('duration_months')->default(11);
            $table->integer('bonus_months')->default(1); // 12th installment free by RC Jewellery
            $table->decimal('min_monthly_amount', 10, 2)->default(1000.00);
            $table->decimal('max_monthly_amount', 10, 2)->default(100000.00);
            $table->decimal('making_charge_discount_percent', 5, 2)->default(100.00); // 100% off making charges at redemption
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Customer Enrolled Accounts with Aadhaar, Bank & Nominee details
        Schema::create('customer_investment_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_number')->unique(); // e.g. RC-INV-2026-00101
            $table->foreignId('investment_scheme_id')->constrained('investment_schemes')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();

            // Customer Primary Details
            $table->string('customer_name');
            $table->string('mobile_number');
            $table->string('email')->nullable();
            $table->string('aadhaar_number'); // Aadhaar Card Number
            $table->string('pan_number')->nullable();
            $table->text('address');
            $table->string('city');
            $table->string('state')->default('Maharashtra');
            $table->string('pincode');

            // Nominee Details
            $table->string('nominee_name');
            $table->string('nominee_relationship'); // Spouse, Parent, Child, Sibling, etc.
            $table->string('nominee_mobile');
            $table->string('nominee_id_card'); // Aadhaar Card, PAN Card, Voter ID, Passport
            $table->string('nominee_id_number');

            // Customer Bank Account Details
            $table->string('bank_account_holder_name');
            $table->string('bank_name');
            $table->string('bank_account_number');
            $table->string('bank_ifsc_code');
            $table->string('bank_branch')->nullable();

            // Scheme Financials
            $table->decimal('monthly_amount', 10, 2);
            $table->date('start_date');
            $table->date('maturity_date')->nullable();
            $table->integer('paid_installments_count')->default(0);
            $table->decimal('total_amount_deposited', 12, 2)->default(0.00);
            $table->decimal('total_gold_grams_accumulated', 10, 3)->default(0.000);
            $table->string('status')->default('active'); // active, matured, redeemed, closed
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });

        // 3. Scheme Installment Payments Record
        Schema::create('investment_scheme_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_investment_account_id')->constrained('customer_investment_accounts')->cascadeOnDelete();
            $table->integer('installment_number'); // 1, 2, ... 11
            $table->decimal('amount', 10, 2);
            $table->decimal('gold_rate_on_date', 10, 2); // 22K or 24K rate on payment day
            $table->decimal('grams_credited', 8, 3); // amount / gold_rate_on_date
            $table->string('payment_method')->default('upi'); // upi, bank_transfer, cash, card
            $table->string('payment_reference')->nullable();
            $table->date('payment_date');
            $table->string('status')->default('paid'); // paid, pending, verified
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investment_scheme_installments');
        Schema::dropIfExists('customer_investment_accounts');
        Schema::dropIfExists('investment_schemes');
    }
};
