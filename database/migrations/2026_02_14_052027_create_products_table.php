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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name'); // Provider name e.g. Telkomsel
            $table->string('description'); // Nominal e.g. 5.000
            $table->decimal('price', 15, 2);
            $table->string('status'); // aktif, tidak aktif
            $table->string('category'); // Pulsa, Paket Data, Top Up
            $table->string('type'); // daily, bills, entertainment
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
