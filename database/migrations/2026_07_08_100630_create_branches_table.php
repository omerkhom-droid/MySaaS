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
        Schema::create('branches', function (Blueprint $table) {

            $table->id();

            $table->foreignId('company_id')
                ->constrained()
                ->cascadeOnDelete();

            // البيانات الأساسية
            $table->string('branch_name_ar');
            $table->string('branch_name_en')->nullable();

            $table->string('branch_code')->unique();

            // البيانات القانونية
            $table->string('commercial_register')->nullable();
            $table->string('tax_number')->nullable();

            // التواصل
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->nullable();

            // العنوان
            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->text('address')->nullable();

            // الموقع
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            // الشعار
            $table->string('logo')->nullable();

            // الفرع الرئيسي
            $table->boolean('is_main')->default(false);

            // الحالة
            $table->boolean('is_active')->default(true);

            // المنشئ
            // $table->foreignId('created_by')
            //     ->nullable()
            //     ->constrained('users')
            //     ->nullOnDelete();
            $table->unsignedBigInteger('created_by')->nullable();

            $table->timestamps();

            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('branches');
    }
};