<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();

            /* ––––––––– Ana referanslar ––––––––– */
            $table->string('unique_id')->unique();            // R-2025-000123 vb.
            $table->foreignId('user_id')->nullable()
                ->constrained('users')->nullOnDelete();      // Oluşturan
            $table->foreignId('agency_id')->nullable()
                ->constrained('agencies')->nullOnDelete();
            $table->foreignId('customer_id')->nullable()
                ->constrained('customers')->nullOnDelete();
            $table->foreignId('vehicle_id')->nullable()
                ->constrained('vehicles')->nullOnDelete();  // Atanan araç
            $table->foreignId('driver_id')->nullable()
                ->constrained('users')->nullOnDelete();
            $table->foreignId('taxi_provider_id')->nullable()
                ->constrained('taxi_providers')->nullOnDelete();
            $table->foreignId('referrer_agency_id')->nullable()
                ->constrained('agencies')->nullOnDelete();

            // Seçilen noktanın özgün (poi) Place-ID’si ve snapshot bilgisi
            $table->string('pickup_place_id')->nullable();
            $table->string('dropoff_place_id')->nullable();
            $table->string('pickup_address')->nullable();
            $table->string('dropoff_address')->nullable();
            $table->decimal('pickup_latitude', 10, 7)->nullable();
            $table->decimal('pickup_longitude', 10, 7)->nullable();
            $table->decimal('dropoff_latitude', 10, 7)->nullable();
            $table->decimal('dropoff_longitude', 10, 7)->nullable();

            /* ––––––––– Tarih-saatler ––––––––– */
            $table->string('flight_number')->nullable();
            $table->date('date_of_arrival')->nullable();
            $table->time('time_of_arrival')->nullable();
            $table->boolean('round_trip')->default(false);
            $table->date('date_of_departure')->nullable();
            $table->time('time_of_departure')->nullable();

            /* ––––––––– Fiyat & ödeme ––––––––– */
            $table->decimal('price',           10, 2)->default(0);      // net
            $table->decimal('tax',             10, 2)->default(0);
            $table->decimal('discount_rate',   5,  2)->default(0);
            $table->decimal('discount',        10, 2)->default(0);
            $table->decimal('total_price',     10, 2)->default(0);      // brut
            $table->string('currency', 3)->default('EUR');

            $table->decimal('commission_rate', 5, 2)->nullable();
            $table->decimal('commission_amount',10,2)->nullable();
            $table->boolean('is_commission_paid')->default(false);

            $table->enum('payment_status',  ['pending','paid','cancelled'])->default('pending');
            $table->enum('payment_method',  ['credit_card','bank_transfer','cash',''])->nullable();
            $table->timestamp('payment_date')->nullable();

            /* ––––––––– Promosyon ––––––––– */
            $table->foreignId('promo_code_id')->nullable()
                ->constrained('promo_codes')->nullOnDelete();
            $table->decimal('promo_code_discount',10,2)->default(0);

            /* ––––––––– Ekstra ürünler & yolcu bilgisi ––––––––– */
            // “extras” (ürün ids + qty) gibi veriler için JSON alan
            $table->json('extras')->nullable();
            $table->unsignedSmallInteger('passenger_count')->default(1);

            /* ––––––––– Durumlar ––––––––– */
            $table->enum('status',
                ['pending','confirmed','cancelled','delayed','completed','continued'])
                ->default('pending');
            $table->enum('agency_status',   ['pending','approved','rejected'])->default('pending');
            $table->enum('provider_status', ['pending','approved','rejected'])->default('pending');

            $table->timestamp('approval_date')->nullable();
            $table->foreignId('approved_by')->nullable()
                ->constrained('users')->nullOnDelete();

            /* ––––––––– Görünürlük & notlar ––––––––– */
            $table->boolean('show_in_providers')->default(false);
            $table->boolean('show_in_agencies')->default(false);
            $table->json('notes')->nullable();

            /* ––––––––– Soft delete & timestamps ––––––––– */
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
