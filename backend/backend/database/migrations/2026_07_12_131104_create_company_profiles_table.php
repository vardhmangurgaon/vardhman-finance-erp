<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $table) {

            $table->id();

            // Company Information
            $table->string('company_name');
            $table->string('company_code')->nullable();

            // Registration
            $table->string('gst_number')->nullable();
            $table->string('pan_number')->nullable();

            // Contact
            $table->string('email')->nullable();
            $table->string('mobile')->nullable();
            $table->string('phone')->nullable();
            $table->string('website')->nullable();

            // Address
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('district')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->default('India');
            $table->string('pincode')->nullable();

            // Logo
            $table->string('logo')->nullable();

            // Bank
            $table->string('bank_name')->nullable();
            $table->string('account_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('ifsc')->nullable();
            $table->string('branch')->nullable();

            // Digital Payment
            $table->string('upi_id')->nullable();

            $table->string('razorpay_key')->nullable();
            $table->string('razorpay_secret')->nullable();

            // SMS
            $table->string('sms_sender')->nullable();
            $table->string('sms_api')->nullable();

            // WhatsApp
            $table->string('whatsapp_number')->nullable();
            $table->string('whatsapp_api')->nullable();

            // Finance Settings
            $table->decimal('daily_collection',10,2)->default(350);
            $table->decimal('penalty_per_day',10,2)->default(100);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_profiles');
    }
};
