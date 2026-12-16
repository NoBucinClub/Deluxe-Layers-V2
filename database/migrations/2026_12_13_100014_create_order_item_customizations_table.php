<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_item_customizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_item_id')->constrained('order_items')->cascadeOnDelete();
            $table->foreignId('customization_option_id')->nullable()->constrained('customization_options')->nullOnDelete();

            // Snapshot nama grup, nama opsi, dan harga tambahan saat pesanan dibuat.
            $table->string('group_name', 100);
            $table->string('option_name', 100);
            $table->decimal('extra_price', 12, 2)->default(0);
            $table->timestamps();

            $table->index('order_item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_item_customizations');
    }
};
