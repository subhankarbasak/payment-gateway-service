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
        Schema::create('circuit_breaker_logs', function (Blueprint $table) {
            $table->id();
            $table->string('gateway');
            $table->string('state')->default('closed'); // closed, open, half-open
            $table->integer('failure_count')->default(0);
            $table->timestamp('last_failure')->nullable();
            $table->timestamp('reset_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('circuit_breaker_logs');
    }
};
