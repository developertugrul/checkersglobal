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
        Schema::create('reservation_payment_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')
                ->constrained('reservations')
                ->cascadeOnDelete();
            $table->enum('payment_method', [
                'credit_card', 'bank_transfer', 'cash', 'paypal', 'stripe', 'other'
            ])->default('credit_card');
            $table->enum('payment_status', [
                'pending', 'paid', 'failed', 'refunded', 'cancelled'
            ])->default('pending');
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('currency', 3)->default('EUR');
            $table->string('transaction_id')->nullable();
            $table->string('payment_gateway')->nullable();
            $table->json('payment_data')->nullable(); // Store additional payment info
            $table->timestamp('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation_payment_details');
    }
};
