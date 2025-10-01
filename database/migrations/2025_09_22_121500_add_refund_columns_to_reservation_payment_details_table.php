<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservation_payment_details', static function (Blueprint $table) {
            $table->decimal('refunded_amount', 10, 2)->default(0)->after('amount');
            $table->timestamp('refunded_at')->nullable()->after('paid_at');
            $table->string('refund_transaction_id')->nullable()->after('transaction_id');
            $table->json('refund_data')->nullable()->after('payment_data');
        });
    }

    public function down(): void
    {
        Schema::table('reservation_payment_details', static function (Blueprint $table) {
            $table->dropColumn(['refunded_amount','refunded_at','refund_transaction_id','refund_data']);
        });
    }
};


