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
        Schema::table('agencies', static function (Blueprint $table) {
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_active')->default(true);
            $table->boolean('can_borrow')->default(false);
            $table->integer('payment_period')->default(14);
        });
        Schema::table('taxi_providers', static function (Blueprint $table) {
            $table->boolean('is_approved')->default(false);
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('agencies', static function (Blueprint $table) {
            $table->dropColumn(['is_approved', 'is_active', 'can_borrow', 'payment_period']);
        });
        Schema::table('taxi_providers', static function (Blueprint $table) {
            $table->dropColumn(['is_approved', 'is_active']);
        });
    }
};
