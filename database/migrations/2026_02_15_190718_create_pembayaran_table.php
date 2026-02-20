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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tagihan_id')
                ->constrained('tagihan')
                ->cascadeOnDelete();
            
            $table->date              ('tanggal_bayar'); // tanggal pembayaran
            $table->decimal           ('jumlah_bayar', 15, 2); // jumlah pembayaran
            $table->string            ('metode_pembayaran'); // contoh: transfer bank, tunai, dll
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
