<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Poin yang dipakai (dikurangi) saat promo digunakan. 0 = promo gratis untuk semua.
        Schema::table('promotions', function (Blueprint $table) {
            $table->unsignedInteger('points_cost')->default(0)->after('usage_limit_per_user');
        });
    }

    public function down(): void
    {
        Schema::table('promotions', function (Blueprint $table) {
            $table->dropColumn('points_cost');
        });
    }
};
