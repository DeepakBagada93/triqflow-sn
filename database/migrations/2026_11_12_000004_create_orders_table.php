<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 20)->unique()->comment('TF-2026-XXXX');
            $table->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('subtotal', 10, 2)->default(0.00);
            $table->decimal('tax_amount', 10, 2)->default(0.00);
            $table->decimal('total_amount', 10, 2)->default(0.00);
            $table->string('currency', 3)->default('INR');
            $table->enum('payment_gateway', ['razorpay', 'stripe']);
            $table->string('gateway_order_id')->nullable()->comment('Razorpay order ID or Stripe PI ID');
            $table->string('gateway_payment_id')->nullable()->unique()->comment('Idempotency key — unique per payment');
            $table->enum('status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->index('buyer_id');
            $table->index('status');
            $table->index('payment_gateway');
            $table->index('gateway_order_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
