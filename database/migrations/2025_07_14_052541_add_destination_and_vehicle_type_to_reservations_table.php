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
        Schema::table('reservations', function (Blueprint $table) {
            $table->foreignId('from_destination_id')->nullable()->constrained('destinations')->nullOnDelete();
            $table->foreignId('to_destination_id')->nullable()->constrained('destinations')->nullOnDelete();
            $table->foreignId('vehicle_type_id')->nullable()->constrained('vehicle_types')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropForeign(['from_destination_id']);
            $table->dropForeign(['to_destination_id']);
            $table->dropForeign(['vehicle_type_id']);
            $table->dropColumn(['from_destination_id', 'to_destination_id', 'vehicle_type_id']);
        });
    }
};
