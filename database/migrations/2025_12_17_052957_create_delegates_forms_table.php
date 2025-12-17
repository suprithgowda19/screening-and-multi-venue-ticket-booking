<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delegate_forms', function (Blueprint $table) {
            // Primary key
            $table->id();

            // Identifiers
            $table->string('form_no', 200);
            $table->string('reference_id', 200)->nullable()->index();

            // Personal details
            $table->string('firstname', 200);
            $table->string('lastname', 200)->nullable();

            // Address
            $table->string('address', 200)->nullable();
            $table->string('city', 200)->nullable();
            $table->string('pincode', 50)->nullable();
            $table->string('country', 50)->nullable();

            // Contact
            $table->string('email', 200)->nullable()->index();
            $table->string('phone', 200)->index();

            // Demographics
            $table->date('dob')->nullable();
            $table->string('gender', 50)->nullable();
            $table->string('category', 50)->index();

            // Documents (file paths / identifiers)
            $table->string('image', 200)->nullable();
            $table->string('id_doc', 200)->nullable();
            $table->string('id_number', 200)->nullable();
            $table->string('doc_proof', 200)->nullable();
            $table->string('identity_proof', 200)->nullable();

            // Logistics
            $table->string('pick_location', 200)->nullable();

            // Agreement
            $table->boolean('is_agree')->default(false);

            // Payment
            $table->enum('payment', ['pending', 'failed', 'completed'])
                  ->default('pending')
                  ->index();

            $table->string('razorpay_payment_id', 300)->nullable()->unique();
            $table->string('upi_transaction_id', 200)->nullable()->unique();
            $table->string('pay_method', 200)->nullable();

            // Money (safe precision)
            $table->decimal('amount', 10, 2)->default(0.00);

            // Timestamps
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delegate_forms');
    }
};
