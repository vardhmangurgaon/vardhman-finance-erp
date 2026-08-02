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
        Schema::table('loan_transactions', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | Related Collection
            |--------------------------------------------------------------------------
            */

            $table->foreignId('collection_id')
                ->nullable()
                ->after('payment_mode')
                ->constrained('collections')
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Related EMI
            |--------------------------------------------------------------------------
            */

            $table->foreignId('emi_schedule_id')
                ->nullable()
                ->after('collection_id')
                ->constrained('emi_schedules')
                ->nullOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index('collection_id');
            $table->index('emi_schedule_id');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loan_transactions', function (Blueprint $table) {

            $table->dropForeign(['collection_id']);
            $table->dropForeign(['emi_schedule_id']);

            $table->dropIndex(['collection_id']);
            $table->dropIndex(['emi_schedule_id']);

            $table->dropColumn([
                'collection_id',
                'emi_schedule_id'
            ]);

        });
    }
};