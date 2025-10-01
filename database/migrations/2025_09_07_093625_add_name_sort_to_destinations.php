<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // STORED generated column: tr > en > slug
        Schema::table('destinations', static function (Blueprint $table) {
            $table->string('name_sort')->storedAs(
                "COALESCE(JSON_UNQUOTE(JSON_EXTRACT(`name`, '$.tr'))," .
                " JSON_UNQUOTE(JSON_EXTRACT(`name`, '$.en')), `slug`)"
            )->nullable();

            $table->index('name_sort', 'idx_destinations_name_sort');
        });

        // Mevcut satırlar için name_sort hesaplat (MySQL STORED zaten hesaplar;
        // bazı sürümlerde force update gerekebilir)
        DB::statement("UPDATE destinations SET slug = slug");
    }

    public function down(): void
    {
        Schema::table('destinations', static function (Blueprint $table) {
            $table->dropIndex('idx_destinations_name_sort');
            $table->dropColumn('name_sort');
        });
    }
};
