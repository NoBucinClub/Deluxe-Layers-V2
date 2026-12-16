<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Buku besar poin: saldo = jumlah seluruh baris milik user. Poin masuk positif, keluar negatif.
        Schema::create('point_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->enum('type', ['earn', 'redeem', 'refund', 'adjust']);
            $table->integer('points');
            $table->string('description');
            $table->timestamps();

            // Satu pesanan hanya boleh punya satu transaksi tiap jenis: poin tidak bisa dobel.
            $table->unique(['order_id', 'type'], 'point_order_type_unique');
            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('point_transactions');
    }
};
