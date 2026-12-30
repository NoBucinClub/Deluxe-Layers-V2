<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            // Data pembayaran adalah catatan keuangan: pesanan tidak boleh terhapus kalau ada pembayaran.
            $table->foreignId('order_id')->constrained('orders')->restrictOnDelete();
            $table->enum('method', ['cash', 'bank_transfer', 'e_wallet', 'qris', 'card']);
            $table->enum('status', ['pending', 'paid', 'failed', 'refunded', 'expired'])->default('pending');
            $table->decimal('amount', 12, 2);
            $table->string('transaction_id', 100)->nullable()->unique();
            $table->string('proof_image')->nullable();
            $table->json('gateway_payload')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
