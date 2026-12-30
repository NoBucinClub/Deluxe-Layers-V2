<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 30)->unique();

            // Pelanggan tidak boleh terhapus kalau masih punya pesanan.
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('user_address_id')->nullable()->constrained('user_addresses')->nullOnDelete();
            $table->foreignId('promotion_id')->nullable()->constrained('promotions')->nullOnDelete();

            $table->enum('order_type', ['delivery', 'pickup', 'dine_in'])->default('delivery');
            $table->enum('status', [
                'pending', 'confirmed', 'preparing', 'ready',
                'on_delivery', 'completed', 'cancelled',
            ])->default('pending');

            // Salinan data penerima/alamat saat pesanan dibuat (snapshot).
            $table->string('recipient_name', 100);
            $table->string('recipient_phone', 20);
            $table->text('delivery_address')->nullable();

            // Semua nilai uang dihitung di backend.
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount_amount', 12, 2)->default(0);
            $table->decimal('delivery_fee', 12, 2)->default(0);
            $table->decimal('tax_amount', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);

            $table->text('notes')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->string('cancel_reason')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
