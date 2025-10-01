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
		Schema::create('pages', function (Blueprint $table) {
			$table->id();
			$table->string('slug')->unique();
			$table->boolean('is_published')->default(true);
			$table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
			$table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
			// Translatable fields (JSON)
			$table->json('title');
			$table->json('excerpt')->nullable();
			$table->json('content')->nullable();
			// SEO (per-locale JSON)
			$table->json('meta_title')->nullable();
			$table->json('meta_description')->nullable();
			$table->json('meta_keywords')->nullable();
			$table->string('meta_image')->nullable();
			$table->string('canonical_url')->nullable();
			$table->timestamp('published_at')->nullable();
			$table->softDeletes();
			$table->timestamps();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
