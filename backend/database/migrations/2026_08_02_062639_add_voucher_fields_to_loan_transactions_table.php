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
            | Voucher Information
            |--------------------------------------------------------------------------
            */

            $table->string('voucher_type', 10)
                ->nullable()
                ->after('transaction_type');

            $table->string('voucher_no', 50)
                ->nullable()
                ->after('voucher_type');

            /*
            |--------------------------------------------------------------------------
            | Indexes
            |--------------------------------------------------------------------------
            */

            $table->index('voucher_type');
            $table->index('voucher_no');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('loan_transactions', function (Blueprint $table) {

            $table->dropIndex(['voucher_type']);
            $table->dropIndex(['voucher_no']);

            $table->dropColumn([
                'voucher_type',
                'voucher_no',
            ]);

        });
    }
};