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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // Contoh: INV-20260310-0001
            $table->date('transaction_date');
            $table->time('transaction_time');
            
            // Relasi
            $table->string('customer_id'); // kode_customer (string)
            $table->foreign('customer_id')->references('kode_customer')->on('customers')->onDelete('restrict');
            
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // Kasir yang transaksi
            
            // Data Transaksi
            $table->enum('tipe_customer', ['retail', 'grosir'])->default('retail');
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('discount', 15, 2)->default(0); // Diskon transaksi
            $table->decimal('total', 15, 2)->default(0);
            $table->decimal('payment', 15, 2)->default(0);
            $table->decimal('change', 15, 2)->default(0); // Kembalian
            
            // Metode Pembayaran
            $table->enum('payment_method', ['cash', 'transfer'])->default('cash');
            $table->string('payment_notes')->nullable(); // Untuk nomor referensi transfer
            
            // Status
            $table->enum('status', ['completed', 'pending'])->default('completed');
            
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Index untuk performa
            $table->index('transaction_date');
            $table->index('invoice_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
