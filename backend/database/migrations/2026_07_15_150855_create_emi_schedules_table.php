<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emi_schedules', function (Blueprint $table) {

            $table->id();

            $table->foreignId('loan_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->integer('emi_no');

            $table->date('due_date');

            $table->decimal('emi_amount',12,2);

            $table->decimal('paid_amount',12,2)
                  ->default(0);

            $table->decimal('balance_amount',12,2);

            $table->date('paid_date')
                  ->nullable();

            $table->enum('status',[
                'Pending',
                'Paid',
                'Partial',
                'Overdue'
            ])->default('Pending');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emi_schedules');
    }
};