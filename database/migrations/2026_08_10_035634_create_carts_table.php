<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke user (nullable agar bisa support guest yang belum login)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            
            // Relasi ke product
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            
            // Jumlah barang
            $table->integer('quantity')->default(1);
            
            // Menyimpan session_id untuk guest (jika user belum login)
            $table->string('session_id')->nullable()->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carts');
    }
};