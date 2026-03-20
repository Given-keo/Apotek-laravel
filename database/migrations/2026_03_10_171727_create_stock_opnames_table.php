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
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('opname_number')->unique(); // Contoh: OP-20260310-0001
            $table->date('opname_date');
            
            // Relasi
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict'); // User yang melakukan opname
            
            // Data Stock
            $table->integer('stock_before')->default(0); // Stok sebelum opname
            $table->integer('stock_after')->default(0); // Stok setelah opname
            $table->integer('adjustment')->default(0); // Selisih (bisa + atau -)
            
            $table->enum('adjustment_type', ['gain', 'loss'])->nullable(); // gain = tambah, loss = kurang
            
            $table->text('notes')->nullable();
            $table->text('reason')->nullable(); // Alasan penyesuaian
            
            $table->timestamps();
            $table->softDeletes();
            
            // Index
            $table->index('opname_date');
            $table->index('product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_opnames');
    }
};
