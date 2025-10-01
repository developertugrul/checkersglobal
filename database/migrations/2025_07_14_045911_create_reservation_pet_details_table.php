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
        Schema::create('reservation_pet_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')
                ->constrained('reservations')
                ->cascadeOnDelete();
            $table->boolean('has_pet')->default(false);
            $table->string('pet_type')->nullable(); // dog, cat, bird, other
            $table->string('pet_breed')->nullable();
            $table->string('pet_name')->nullable();
            $table->integer('pet_count')->default(0);
            $table->decimal('pet_weight', 5, 2)->nullable(); // in kg
            $table->boolean('pet_crate_required')->default(false);
            $table->text('pet_notes')->nullable();
            $table->text('pet_special_requirements')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservation_pet_details');
    }
};
