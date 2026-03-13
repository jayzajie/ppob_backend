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
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('customer_no')->nullable()->after('product_code');
            $table->string('ref_id')->nullable()->after('customer_no');
            $table->string('sn')->nullable()->after('ref_id');
            $table->text('message')->nullable()->after('sn');
            $table->decimal('buyer_last_saldo', 15, 2)->nullable()->after('message');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['customer_no', 'ref_id', 'sn', 'message', 'buyer_last_saldo']);
        });
    }
};
