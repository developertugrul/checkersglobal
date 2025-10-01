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
        Schema::create('vehicles', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('driver_id')->nullable()->constrained('users')->nullOnDelete(); // Sürücü bilgileri
            $table->foreignId('vehicle_type_id')->constrained('vehicle_types')->cascadeOnDelete(); // Araç tipi
            $table->foreignId('taxi_provider_id')->nullable()->constrained('taxi_providers')->nullOnDelete(); // Araç sağlayıcı bilgileri
            $table->boolean('is_our_vehicle')->default(false); // Kendi aracımız mı?

            // Araç bilgileri
            $table->string('license_plate')->unique(); // Plaka numarası
            $table->string('brand'); // Araç markası
            $table->string('model'); // Araç modeli
            $table->year('year'); // Araç üretim yılı
            $table->integer('seating_capacity'); // Yolcu kapasitesi
            $table->integer('luggage_capacity')->nullable(); // Bagaj kapasitesi (opsiyonel) / litre cinsinden
            $table->string('fuel_type'); // Yakıt tipi ['gasoline', 'diesel', 'electric', 'hybrid']
            $table->string('transmission_type'); // Vites tipi ['automatic', 'manual']
            $table->string('color'); // Araç rengi
            $table->string('image')->nullable(); // Araç resmi
            $table->string('image2')->nullable(); // Araç resmi 2
            $table->string('image3')->nullable(); // Araç resmi 3
            $table->string('image4')->nullable(); // Araç resmi 4

            // Durum bilgileri
            $table->boolean('is_available')->default(true); // Araç müsait mi?
            $table->date('last_service_date')->nullable(); // Son bakım tarihi

            // Ekstra bilgiler
            $table->boolean('is_wifi_available')->default(false); // Wifi var mı?
            $table->boolean('is_air_conditioning_available')->default(false); // Klima var mı?
            $table->boolean('is_wheelchair_accessible')->default(false); // Engelli erişimi var mı?
            $table->boolean('is_smoking_allowed')->default(false); // Sigara içilebilir mi?
            $table->boolean('is_pet_allowed')->default(false); // Evcil hayvan kabul edilir mi?
            $table->boolean('is_cd_player_available')->default(false); // CD çalar var mı?
            $table->boolean('is_radio_available')->default(false); // Radyo var mı?
            $table->boolean('is_dvd_player_available')->default(false); // DVD oynatıcı var mı?
            $table->boolean('is_gps_available')->default(false); // GPS var mı?
            $table->boolean('is_airbag_available')->default(false); // Hava yastığı var mı?
            $table->boolean('is_abs_available')->default(false); // ABS var mı?
            $table->boolean('is_central_locking_available')->default(false); // Merkezi kilit var mı?
            $table->boolean('is_alarm_available')->default(false); // Alarm var mı?
            $table->boolean('is_parking_sensor_available')->default(false); // Park sensörü var mı?
            $table->boolean('is_camera_available')->default(false); // Kamera var mı?
            $table->boolean('is_sunroof_available')->default(false); // Sunroof var mı?
            $table->boolean('is_heated_seats_available')->default(false); // Isıtmalı koltuklar var mı?
            $table->boolean('is_roof_rack_available')->default(false); // Çatı taşıma aparatı var mı?
            $table->boolean('is_snow_tires_available')->default(false); // Kar lastiği var mı?
            $table->boolean('is_bicycle_rack_available')->default(false); // Bisiklet taşıma aparatı var mı?
            $table->boolean('is_child_seat_available')->default(false); // Çocuk koltuğu var mı?
            $table->boolean('is_ski_rack_available')->default(false); // Kayak taşıma aparatı var mı?
            $table->boolean('is_snow_chains_available')->default(false); // Kar zinciri var mı?
            $table->boolean('is_towbar_available')->default(false); // Çekme aparatı var mı?

            $table->json('features')->nullable(); // Araç özellikleri (örneğin, klima, wifi, vb.)
            $table->text('notes')->nullable(); // Ek notlar

            $table->softDeletes(); // Soft delete desteği
            $table->timestamps(); // Oluşturulma ve güncellenme tarihleri
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
