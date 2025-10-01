<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('price_lists', static function (Blueprint $table) {
            $table->json('voucher_note')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('price_lists', static function (Blueprint $table) {
            $table->string('voucher_note', 255)->nullable()->change();
        });
    }
};


