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
        Schema::create('customers', static function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('agency_id')->nullable()->constrained('agencies')->nullOnDelete();
            // Kişisel Bilgiler
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->json('emergency_contact')->nullable(); // Acil durum kişisi
            $table->string('address_line_1')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('zip_code')->nullable();
            $table->string('tax_number')->nullable();
            $table->string('tax_office')->nullable();
            $table->string('customer_type')->default('individual'); // individual, corporate
            $table->string('company_name')->nullable();

            // Vatandaşlık ve Seyahat Bilgileri
            $table->string('nationality')->nullable(); // Vatandaşlık
            $table->string('passport_number')->nullable();
            $table->string('passport_issue_date')->nullable();
            $table->string('passport_expiry_date')->nullable();
            $table->string('birth_date')->nullable();
            $table->string('visa_type')->nullable(); // Vize türü
            $table->date('visa_issue_date')->nullable(); // Vize veriliş tarihi
            $table->date('visa_expiry_date')->nullable(); // Vize bitiş tarihi

            // Ekstra Bilgiler
            $table->string('passport_image')->nullable();
            $table->string('image')->nullable();
            $table->boolean('active')->default(true);
            $table->json('notes')->nullable(); // Notlar

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
