<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('collections', function (Blueprint $table) {

            $table->string('razorpay_order_id')->nullable()->after('transaction_no');

            $table->string('razorpay_payment_id')->nullable();

            $table->string('razorpay_signature')->nullable();

            $table->string('payment_link')->nullable();

            $table->enum('payment_status',[
                'Pending',
                'Success',
                'Failed',
                'Cancelled'
            ])->default('Pending');

            $table->json('gateway_response')->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('collections', function (Blueprint $table) {

            $table->dropColumn([
                'razorpay_order_id',
                'razorpay_payment_id',
                'razorpay_signature',
                'payment_link',
                'payment_status',
                'gateway_response'
            ]);

        });
    }
};