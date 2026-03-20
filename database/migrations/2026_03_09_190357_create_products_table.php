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
            // Relasi ke tabel yang sudah Anda buat sebelumnya
            $table->foreignId('category_id')->constrained('kategoris')->onDelete('cascade');
            $table->foreignId('unit_id')->constrained('satuans')->onDelete('cascade');
            
            // Identitas Barang
            $table->string('barcode')->unique()->nullable();
            $table->string('name');
            $table->string('slug')->unique();
            
            // Data Stok & Kadaluarsa (Digabung)
            $table->string('batch_number')->nullable(); // Nomor Batch
            $table->date('expiry_date')->nullable();    // Tanggal Kadaluarsa
            $table->integer('stock')->default(0);       // Stok saat ini
            $table->integer('min_stock')->default(0);   // Untuk alert stok menipis
            
            // Harga (Gunakan Decimal untuk akurasi)
            $table->decimal('purchase_price', 15, 2)->default(0);       // Harga Beli
            $table->decimal('selling_price_retail', 15, 2)->default(0); // Harga Eceran
            $table->decimal('selling_price_grosir', 15, 2)->default(0); // Harga Grosir
            
            $table->text('description')->nullable();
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
