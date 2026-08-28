<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Menyimpan path file bukti pembayaran (misal: 'proofs/order_123.jpg')
            $table->string('payment_proof')->nullable()->after('status');
            // Waktu upload bukti (opsional)
            $table->timestamp('payment_proof_uploaded_at')->nullable()->after('payment_proof');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['payment_proof', 'payment_proof_uploaded_at']);
        });
    }
};