<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('taxi_provider_prices', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('taxi_provider_id')->constrained('taxi_providers')->cascadeOnDelete();
            $table->unsignedBigInteger('from_location_id');
            $table->unsignedBigInteger('to_location_id');
            $table->unsignedBigInteger('vehicle_type_id');
            $table->boolean('is_round_trip')->default(false);
            $table->decimal('price', 12, 2)->default(0);
            $table->string('currency', 3)->default('EUR');
            $table->timestamps();
            $table->unique(['taxi_provider_id','from_location_id','to_location_id','vehicle_type_id','is_round_trip'], 'uniq_provider_price');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('taxi_provider_prices');
    }
};


