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
        Schema::create('companies', function (Blueprint $table) {

            $table->id();

            $table->foreignId('subscription_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('company_name_ar');
            $table->string('company_name_en')->nullable();

            $table->string('company_code')->unique();

            $table->string('commercial_register')->nullable();

            $table->string('tax_number')->nullable();

            $table->string('phone')->nullable();
            $table->string('mobile')->nullable();

            $table->string('email')->nullable();
            $table->string('website')->nullable();

            $table->string('country')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();

            $table->text('address')->nullable();

            $table->string('logo')->nullable();

            $table->date('subscription_start')->nullable();
            $table->date('subscription_end')->nullable();

            $table->boolean('is_active')->default(true);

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
        Schema::dropIfExists('companies');
    }
};
