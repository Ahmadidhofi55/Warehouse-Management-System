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
        Schema::create('stock_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('location_id')->constrained('locations')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->string('transaction_type', 20); // RECEIVE, PUTAWAY, PICK, SHIP, ADJUST_IN, ADJUST_OUT, TRANSFER
            $table->integer('quantity_change'); // Positif untuk masuk, negatif untuk keluar
            $table->unsignedBigInteger('reference_order_id')->nullable(); // Bisa merujuk ke inbound/outbound order id
            $table->timestamp('transaction_time')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_transactions');
    }
};
