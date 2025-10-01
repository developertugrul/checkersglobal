<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Esnek tepe saat fiyatları:
 * - window_type = 'absolute'  => start_at..end_at (UTC)
 * - window_type = 'weekly'    => weekday + time_start..time_end (+ optional active_from_date..active_to_date)
 * - NULL alanlar "wildcard" demek (örn. vehicle_type_id NULL => tüm araç tipleri)
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('peak_hour_prices', function (Blueprint $table) {
            $table->id();

            // Hedef kombinasyon (NULL => wildcard)
            $table->unsignedBigInteger('from_location_id')->nullable()->index();
            $table->unsignedBigInteger('to_location_id')->nullable()->index();
            $table->unsignedBigInteger('vehicle_type_id')->nullable()->index();
            $table->unsignedBigInteger('company_id')->nullable()->index();
            $table->boolean('is_round_trip')->default(false)->index();

            // Fiyat
            $table->string('currency', 3)->default('EUR');
            $table->decimal('price', 12, 2);

            // Pencere tipi
            $table->enum('window_type', ['absolute', 'weekly'])->default('absolute')->index();

            // Absolute pencere
            $table->dateTime('start_at')->nullable()->index(); // UTC
            $table->dateTime('end_at')->nullable()->index();   // UTC

            // Weekly pencere
            $table->unsignedTinyInteger('weekday')->nullable()->index(); // 0=Sun .. 6=Sat (Carbon)
            $table->time('time_start')->nullable();
            $table->time('time_end')->nullable();
            $table->date('active_from_date')->nullable();
            $table->date('active_to_date')->nullable();

            // Öncelik/sıralama (büyük olan önce)
            $table->smallInteger('priority')->default(0)->index();

            $table->timestamps();

            // (İsterseniz FK ekleyin – nullable FK’lerde MySQL kısıtı karmaşık olabilir)
            // $table->foreign('from_location_id')->references('id')->on('destinations')->nullOnDelete();
            // ...
        });

        // Önerilen composite indexler
        Schema::table('peak_hour_prices', function (Blueprint $table) {
            $table->index(['from_location_id','to_location_id','vehicle_type_id','is_round_trip','window_type'], 'peak_prices_route_vehicle_index');
            $table->index(['company_id','priority','window_type'], 'peak_prices_company_priority_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('peak_hour_prices');
    }
};
