<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', static function (Blueprint $table) {
            $table->foreignId('parent_reservation_id')->nullable()->after('approved_by')
                ->constrained('reservations')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('reservations', static function (Blueprint $table) {
            $table->dropForeign(['parent_reservation_id']);
            $table->dropColumn('parent_reservation_id');
        });
    }
};


