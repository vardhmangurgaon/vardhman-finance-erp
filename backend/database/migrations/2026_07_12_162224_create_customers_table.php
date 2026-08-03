<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {

            $table->id();

            $table->string('customer_code')->unique();

            $table->string('customer_name');
            $table->string('father_name')->nullable();

            $table->string('mobile')->nullable();
            $table->string('alternate_mobile')->nullable();

            $table->string('aadhaar')->nullable();
            $table->string('pan')->nullable();

            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode')->nullable();

            $table->string('occupation')->nullable();
            $table->decimal('monthly_income',12,2)->default(0);

            $table->string('photo')->nullable();
            $table->string('aadhaar_file')->nullable();
            $table->string('pan_file')->nullable();
            $table->string('dl_file')->nullable();

            $table->string('reference_name')->nullable();
            $table->string('reference_mobile')->nullable();

            $table->boolean('active')->default(true);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};