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
		Schema::create('site_settings', function (Blueprint $table) {
			$table->id();
			// Global basics
			$table->string('site_name')->nullable();
			$table->string('logo_path')->nullable();
			$table->string('favicon_path')->nullable();
			$table->string('primary_email')->nullable();
			$table->string('support_email')->nullable();
			$table->string('primary_phone')->nullable();
			$table->string('secondary_phone')->nullable();
			$table->string('whatsapp')->nullable();
			// Socials
			$table->string('facebook_url')->nullable();
			$table->string('instagram_url')->nullable();
			$table->string('twitter_url')->nullable();
			$table->string('linkedin_url')->nullable();
			$table->string('youtube_url')->nullable();
			// Multilingual slogans and footer texts
			$table->json('slogan')->nullable();
			$table->json('footer_text')->nullable();
			// Address and maps
			$table->json('address')->nullable();
			$table->string('map_embed_url')->nullable();
			// SEO defaults
			$table->json('default_meta_title')->nullable();
			$table->json('default_meta_description')->nullable();
			$table->json('default_meta_keywords')->nullable();
			$table->string('default_meta_image')->nullable();
			$table->timestamps();
		});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
