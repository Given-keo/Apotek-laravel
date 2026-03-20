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
        Schema::create('purchase_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            
            // Data Item
            $table->string('product_name'); // Snapshot nama produk
            $table->string('barcode')->nullable();
            $table->integer('quantity')->default(1);
            $table->decimal('price', 15, 2)->default(0); // Harga beli
            $table->decimal('subtotal', 15, 2)->default(0);
            
            // Data Batch & Kadaluarsa
            $table->string('batch_number')->nullable();
            $table->date('expiry_date')->nullable();
            
            $table->timestamps();
            
            // Index
            $table->index('purchase_id');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_details');
    }
};
