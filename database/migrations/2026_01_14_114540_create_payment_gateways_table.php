<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payment_gateways', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // e.g., "Credit Card", "PayPal", "Stripe"
            $table->string('class_name')->unique(); // Fully qualified class name
            $table->boolean('is_active')->default(true);
            $table->text('config')->nullable(); // Store API keys, secrets, and gateway-specific settings (encrypted)
            $table->text('description')->nullable();
            $table->timestamps();

            // Index for active gateways query
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_gateways');
    }
};
