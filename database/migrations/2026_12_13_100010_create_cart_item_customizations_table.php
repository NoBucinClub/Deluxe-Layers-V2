<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cart_item_customizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_item_id')->constrained('cart_items')->cascadeOnDelete();
            $table->foreignId('customization_option_id')->constrained('customization_options')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['cart_item_id', 'customization_option_id'], 'cart_item_option_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart_item_customizations');
    }
};
