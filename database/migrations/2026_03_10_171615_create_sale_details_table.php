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
        Schema::create('sale_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            
            // Data Item
            $table->string('product_name'); // Snapshot nama produk saat transaksi
            $table->string('barcode'); // Snapshot barcode saat transaksi
            $table->integer('quantity')->default(1);
            $table->decimal('price', 15, 2)->default(0); // Harga jual saat transaksi
            $table->decimal('subtotal', 15, 2)->default(0);
            
            // Data Batch & Kadaluarsa (untuk tracking)
            $table->string('batch_number')->nullable();
            $table->date('expiry_date')->nullable();
            
            $table->timestamps();
            
            // Index untuk performa
            $table->index('sale_id');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sale_details');
    }
};
