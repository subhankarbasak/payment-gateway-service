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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique()->index();
            $table->string('application_id')->index();
            $table->decimal('amount', 10, 2);
            $table->string('currency')->default('INR'); // Added for multi-currency
            $table->string('gateway')->nullable()->index();
            $table->string('status')->default('pending')->index();
            $table->string('return_url');
            $table->string('transaction_id')->nullable();
            $table->text('response_data')->nullable();
            $table->string('manual_transaction_id')->nullable();
            $table->dateTime('manual_transaction_date')->nullable();
            $table->string('manual_screenshot_path')->nullable();
            $table->string('customer_phone')->nullable(); // Added
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
