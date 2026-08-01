<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guarantors', function (Blueprint $table) {

            $table->id();

            $table->string('guarantor_code')->unique();

            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

            $table->foreignId('loan_id')->nullable()->constrained()->nullOnDelete();

            $table->string('guarantor_name');

            $table->string('father_name')->nullable();

            $table->string('mobile',20);

            $table->string('alternate_mobile',20)->nullable();

            $table->string('aadhaar',20)->nullable();

            $table->string('pan',20)->nullable();

            $table->string('occupation')->nullable();

            $table->decimal('monthly_income',12,2)->default(0);

            $table->text('address')->nullable();

            $table->string('city')->nullable();

            $table->string('state')->nullable();

            $table->string('pincode',10)->nullable();

            $table->string('relation')->nullable();

            $table->string('photo')->nullable();

            $table->string('aadhaar_file')->nullable();

            $table->string('pan_file')->nullable();

            $table->string('address_proof')->nullable();

            $table->enum('status',['Active','Inactive'])
                  ->default('Active');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guarantors');
    }
};