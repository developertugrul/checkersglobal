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
        Schema::create('products', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('product_categories');
            $table->foreignId('parent_id')->nullable()->constrained('products')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->json('name'); // JSON format for multilingual support
            $table->json('description')->nullable(); // JSON format for multilingual support
            $table->string('slug')->unique(); // Slug for URL
            $table->string('image')->nullable(); // Image URL
            $table->double('price')->default(0); // Product price
            $table->double('discount')->default(0); // Discount amount
            $table->boolean('is_active')->default(true); // Active status
            $table->boolean('is_featured')->default(false); // Featured product status
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
