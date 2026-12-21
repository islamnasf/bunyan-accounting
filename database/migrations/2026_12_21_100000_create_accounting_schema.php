<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->string('name_ar');
            $t->string('name_en');
            $t->string('city')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::table('users', function (Blueprint $t) {
            $t->string('role', 20)->default('viewer');
            $t->unsignedBigInteger('branch_id')->nullable();
            $t->string('job_title')->nullable();
        });

        Schema::create('accounts', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->string('name_ar');
            $t->string('name_en');
            $t->string('type', 20);
            $t->string('nature', 10)->default('debit');
            $t->unsignedBigInteger('parent_id')->nullable();
            $t->boolean('is_group')->default(false);
            $t->boolean('is_active')->default(true);
            $t->string('system_key', 40)->nullable()->index();
            $t->timestamps();
        });

        Schema::create('partners', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->string('type', 20)->default('customer');
            $t->string('name');
            $t->string('phone')->nullable();
            $t->string('email')->nullable();
            $t->string('tax_number')->nullable();
            $t->string('address')->nullable();
            $t->decimal('opening_balance', 15, 2)->default(0);
            $t->string('notes')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('items', function (Blueprint $t) {
            $t->id();
            $t->string('code', 30)->unique();
            $t->string('name_ar');
            $t->string('name_en');
            $t->string('unit', 20)->default('قطعة');
            $t->decimal('cost_price', 15, 2)->default(0);
            $t->decimal('sale_price', 15, 2)->default(0);
            $t->decimal('stock_qty', 14, 3)->default(0);
            $t->decimal('reorder_level', 14, 3)->default(0);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('cash_accounts', function (Blueprint $t) {
            $t->id();
            $t->string('code', 20)->unique();
            $t->string('name_ar');
            $t->string('name_en');
            $t->string('type', 20)->default('cash');
            $t->unsignedBigInteger('account_id');
            $t->unsignedBigInteger('branch_id')->nullable();
            $t->decimal('opening_balance', 15, 2)->default(0);
            $t->string('bank_name')->nullable();
            $t->string('iban')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->string('number', 30)->unique();
            $t->string('type', 10)->default('sale');
            $t->unsignedBigInteger('partner_id');
            $t->unsignedBigInteger('branch_id');
            $t->date('date');
            $t->date('due_date')->nullable();
            $t->string('status', 20)->default('draft');
            $t->decimal('subtotal', 15, 2)->default(0);
            $t->decimal('discount_total', 15, 2)->default(0);
            $t->decimal('tax_total', 15, 2)->default(0);
            $t->decimal('total', 15, 2)->default(0);
            $t->decimal('paid_total', 15, 2)->default(0);
            $t->string('notes')->nullable();
            $t->unsignedBigInteger('journal_entry_id')->nullable();
            $t->unsignedBigInteger('created_by')->nullable();
            $t->timestamps();
        });

        Schema::create('invoice_lines', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('invoice_id');
            $t->unsignedBigInteger('item_id')->nullable();
            $t->unsignedBigInteger('account_id')->nullable();
            $t->string('description');
            $t->decimal('qty', 14, 3)->default(1);
            $t->decimal('unit_price', 15, 2)->default(0);
            $t->decimal('discount', 15, 2)->default(0);
            $t->decimal('tax_rate', 5, 2)->default(14);
            $t->decimal('tax_amount', 15, 2)->default(0);
            $t->decimal('line_total', 15, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('journal_entries', function (Blueprint $t) {
            $t->id();
            $t->string('number', 30)->unique();
            $t->date('date');
            $t->string('description');
            $t->unsignedBigInteger('branch_id')->nullable();
            $t->string('source_type')->nullable();
            $t->unsignedBigInteger('source_id')->nullable();
            $t->boolean('is_posted')->default(true);
            $t->unsignedBigInteger('created_by')->nullable();
            $t->timestamps();
            $t->index(['source_type', 'source_id']);
        });

        Schema::create('journal_lines', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('journal_entry_id');
            $t->unsignedBigInteger('account_id');
            $t->string('description')->nullable();
            $t->decimal('debit', 15, 2)->default(0);
            $t->decimal('credit', 15, 2)->default(0);
            $t->timestamps();
            $t->index(['account_id']);
        });

        Schema::create('vouchers', function (Blueprint $t) {
            $t->id();
            $t->string('number', 30)->unique();
            $t->string('type', 10);
            $t->date('date');
            $t->unsignedBigInteger('partner_id')->nullable();
            $t->unsignedBigInteger('cash_account_id');
            $t->unsignedBigInteger('branch_id')->nullable();
            $t->decimal('amount', 15, 2)->default(0);
            $t->string('method', 20)->default('cash');
            $t->string('reference')->nullable();
            $t->string('notes')->nullable();
            $t->unsignedBigInteger('journal_entry_id')->nullable();
            $t->unsignedBigInteger('created_by')->nullable();
            $t->timestamps();
        });

        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('invoice_id');
            $t->date('date');
            $t->decimal('amount', 15, 2)->default(0);
            $t->unsignedBigInteger('cash_account_id')->nullable();
            $t->unsignedBigInteger('voucher_id')->nullable();
            $t->string('notes')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['payments', 'vouchers', 'journal_lines', 'journal_entries', 'invoice_lines', 'invoices', 'cash_accounts', 'items', 'partners', 'accounts', 'branches'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', function (Blueprint $t) {
            $t->dropColumn(['role', 'branch_id', 'job_title']);
        });
    }
};
