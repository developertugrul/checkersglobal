<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('price_lists', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('from_location_id')->constrained('destinations')->cascadeOnDelete();
            $table->foreignId('to_location_id')->constrained('destinations')->cascadeOnDelete();
            $table->foreignId('vehicle_type_id')->constrained('vehicle_types');
            $table->boolean('is_round_trip')->default(false);
            $table->decimal('tourism_agency_price', 12, 2);   // ← kazancınız
            $table->decimal('taxi_provider_price',  12, 2);   // ← maliyetiniz
            $table->unsignedSmallInteger('waiting_minutes')->default(0);
            $table->string('image')->nullable();
            $table->string('voucher_note', 255)->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->unique(
                ['from_location_id','to_location_id','vehicle_type_id','is_round_trip'],
                'price_lists_unique_combo'
            );
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_lists');
    }
};
