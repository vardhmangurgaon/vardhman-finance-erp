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
        Schema::create('collection_allocations', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Parent Collection
            |--------------------------------------------------------------------------
            */

            $table->foreignId('collection_id')
                ->constrained('collections')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | EMI
            |--------------------------------------------------------------------------
            */

            $table->foreignId('emi_schedule_id')
                ->constrained('emi_schedules')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Amount Allocated
            |--------------------------------------------------------------------------
            */

            $table->decimal('allocated_amount', 12, 2);

            /*
            |--------------------------------------------------------------------------
            | Optional Remarks
            |--------------------------------------------------------------------------
            */

            $table->string('remarks')->nullable();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index('collection_id');
            $table->index('emi_schedule_id');

            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Allocation
            |--------------------------------------------------------------------------
            */

            $table->unique([
                'collection_id',
                'emi_schedule_id'
            ], 'collection_emi_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collection_allocations');
    }
};