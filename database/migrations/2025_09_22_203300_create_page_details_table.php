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
		Schema::create('page_details', function (Blueprint $table) {
			$table->id();
			$table->foreignId('page_id')->constrained('pages')->cascadeOnDelete();
			$table->string('section_key');
			$table->unsignedInteger('position')->default(0);
			$table->boolean('is_active')->default(true);
			// Translatable block fields
			$table->json('title')->nullable();
			$table->json('content')->nullable();
			$table->json('media')->nullable(); // image urls or media json per locale
			// SEO per block (optional)
			$table->json('meta_title')->nullable();
			$table->json('meta_description')->nullable();
			$table->json('meta_keywords')->nullable();
			$table->softDeletes();
			$table->timestamps();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_details');
    }
};
