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
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();

            // Nominatim'den gelen benzersiz kimlik bilgileri
            $table->unsignedBigInteger('osm_id')->nullable();
            $table->string('osm_type')->nullable(); // 'node', 'way', veya 'relation'

            // URL için okunabilir ve benzersiz kimlik
            $table->string('slug')->unique(); // -> BU SATIRI EKLEDİK

            $table->json('name');
            $table->json('description')->nullable();

            // Merkez enlem ve boylam
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 11, 7)->nullable();

            // Coğrafi sınır (PostGIS veya MySQL 8+ için)
            $table->geometry('boundary');

            // API'den gelen ham verinin tamamı
            $table->json('raw_data')->nullable();

            $table->foreignId('employee_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();
            $table->spatialIndex('boundary');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinations');
    }
};
