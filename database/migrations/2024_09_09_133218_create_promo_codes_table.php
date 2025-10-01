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
        Schema::create('promo_codes', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete(); // User who owns the promo code
            $table->string('code')->unique(); // Unique promo code
            $table->string('description')->nullable(); // Description of the promo code
            $table->decimal('discount_amount', 10, 2)->default(0); // Fixed amount discount
            $table->decimal('discount_percentage', 5, 2)->default(0); // Percentage discount
            $table->dateTime('valid_from')->nullable(); // Start date for promo code validity
            $table->dateTime('valid_until')->nullable(); // End date for promo code validity
            $table->boolean('is_active')->default(true); // Status of the promo code
            $table->boolean('is_single_use')->default(false); // Whether the promo code can be used only once
            $table->integer('usage_limit')->nullable(); // Maximum number of times the promo code can be used
            $table->integer('total_used')->default(0); // Total number of times the promo code has been used
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); // User who created the promo code
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete(); // User who last updated the promo code
            $table->softDeletes(); // Soft delete for the promo code
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promo_codes');
    }
};
