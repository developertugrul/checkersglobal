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
        Schema::create('photo_galleries', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('agency_id')->nullable()->constrained('agencies')->nullOnDelete();
            $table->foreignId('taxi_provider_id')->nullable()->constrained('taxi_providers')->nullOnDelete();
            $table->string('name');
            $table->string('image');
            $table->string('thumbnail');
            $table->string('slug')->unique();
            $table->json('alt_text')->nullable();
            $table->string('photo_type')->default('gallery');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('photo_galleries');
    }
};
