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
        Schema::table('users', static function (Blueprint $table) {
            $table->foreignId('agency_id')->nullable()->constrained("agencies")->nullOnDelete();
            $table->foreignId('taxi_provider_id')->nullable()->constrained("taxi_providers")->nullOnDelete();
            $table->foreignId('top_user_id')->nullable()->constrained("users")->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', static function (Blueprint $table) {
            if (Schema::hasColumn('users', 'agency_id')) {
                $table->dropForeign(['agency_id']);
                $table->dropColumn('agency_id');
                $table->dropForeign(['top_user_id']);
                $table->dropColumn('top_user_id');
                $table->dropForeign(['taxi_provider_id']);
                $table->dropColumn('taxi_provider_id');
            }
        });
    }
};
