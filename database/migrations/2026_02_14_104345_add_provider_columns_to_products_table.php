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
        Schema::table('products', function (Blueprint $table) {
            $table->unsignedBigInteger('provider_id')->nullable()->after('id');
            $table->string('provider_code')->nullable()->after('provider_id');
            $table->string('brand')->nullable()->after('category');
            $table->decimal('original_price', 15, 2)->default(0)->after('price');
            $table->decimal('profit', 15, 2)->default(0)->after('original_price');
            $table->boolean('is_active')->default(true)->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            //
        });
    }
};
