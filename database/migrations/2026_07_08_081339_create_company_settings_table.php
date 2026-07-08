<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('company_settings', function (Blueprint $table) {

            $table->id();

            $table->foreignId('company_id')
                ->unique()
                ->constrained()
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | النظام
            |--------------------------------------------------------------------------
            */

            $table->string('language')->default('ar');
            $table->string('timezone')->default('Asia/Riyadh');
            $table->string('date_format')->default('Y-m-d');

            $table->tinyInteger('decimal_places')->default(2);

            // مؤقتاً حتى ننشئ جدول العملات
            $table->string('currency_code', 10)->default('SAR');

            /*
            |--------------------------------------------------------------------------
            | إعدادات النظام
            |--------------------------------------------------------------------------
            */

            $table->boolean('multi_branch')->default(true);
            $table->boolean('allow_negative_stock')->default(false);
            $table->boolean('is_active')->default(true);

            /*
            |--------------------------------------------------------------------------
            | بادئات المستندات
            |--------------------------------------------------------------------------
            */

            // المبيعات
            $table->string('quotation_prefix',20)->default('QUO');
            $table->string('sales_prefix',20)->default('INV');
            $table->string('sales_return_prefix',20)->default('SRT');

            // المشتريات
            $table->string('purchase_prefix',20)->default('PUR');
            $table->string('purchase_return_prefix',20)->default('PRT');

            // المالية
            $table->string('receipt_prefix',20)->default('RCV');
            $table->string('payment_prefix',20)->default('PAY');
            $table->string('journal_prefix',20)->default('JV');

            // المخزون
            $table->string('transfer_prefix',20)->default('TRF');
            $table->string('adjustment_prefix',20)->default('ADJ');

            // نقطة البيع
            $table->string('pos_prefix',20)->default('POS');

            /*
            |--------------------------------------------------------------------------
            | العدادات
            |--------------------------------------------------------------------------
            */

            $table->unsignedBigInteger('quotation_next_number')->default(1);

            $table->unsignedBigInteger('sales_next_number')->default(1);
            $table->unsignedBigInteger('sales_return_next_number')->default(1);

            $table->unsignedBigInteger('purchase_next_number')->default(1);
            $table->unsignedBigInteger('purchase_return_next_number')->default(1);

            $table->unsignedBigInteger('receipt_next_number')->default(1);
            $table->unsignedBigInteger('payment_next_number')->default(1);

            $table->unsignedBigInteger('journal_next_number')->default(1);

            $table->unsignedBigInteger('transfer_next_number')->default(1);
            $table->unsignedBigInteger('adjustment_next_number')->default(1);

            $table->unsignedBigInteger('pos_next_number')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_settings');
    }
};