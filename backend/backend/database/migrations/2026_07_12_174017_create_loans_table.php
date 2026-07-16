<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {

            $table->id();

            $table->string('loan_no')->unique();

            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

            $table->date('loan_date');

            $table->decimal('vehicle_price',12,2)->default(0);

            $table->decimal('down_payment',12,2)->default(0);

            $table->decimal('finance_amount',12,2);

            $table->decimal('interest_rate',5,2);

            $table->integer('tenure');

            $table->decimal('emi',12,2);

            $table->date('first_emi_date');

            $table->enum('collection_type',
                ['Daily','Weekly','Monthly']
            );

            $table->decimal('processing_fee',12,2)->default(0);

            $table->decimal('insurance',12,2)->default(0);

            $table->decimal('other_charge',12,2)->default(0);

            $table->text('remarks')->nullable();

            $table->enum('status',
                ['Active','Closed','Pending']
            )->default('Active');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};