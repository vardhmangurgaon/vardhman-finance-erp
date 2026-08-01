<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {

            $table->id();

            $table->string('vehicle_code')->unique();

            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

            $table->foreignId('loan_id')->nullable()->constrained()->nullOnDelete();

            $table->string('company');
            $table->string('model');
            $table->string('variant')->nullable();
            $table->string('color')->nullable();

            $table->string('chassis_no')->unique();
            $table->string('engine_no')->nullable();

            $table->string('battery_no')->nullable();

            $table->string('registration_no')->nullable();

            $table->date('registration_date')->nullable();

            $table->string('insurance_company')->nullable();
            $table->string('policy_no')->nullable();

            $table->date('insurance_expiry')->nullable();

            $table->string('vehicle_photo')->nullable();
            $table->string('rc_copy')->nullable();
            $table->string('insurance_copy')->nullable();

            $table->enum('status',[
                'Active',
                'Inactive'
            ])->default('Active');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};