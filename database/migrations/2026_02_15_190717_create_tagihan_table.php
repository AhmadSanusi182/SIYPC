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
        Schema::create('tagihan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subjek_id')
                ->constrained('subjek_keuangan')
                ->cascadeOnDelete();
            $table->foreignId('jenis_tagihan_id')
                ->constrained('jenis_tagihan')
                ->cascadeOnDelete();
            

            $table->string('periode')->nullable(); // contoh: '2026-02' untuk tagihan bulanan, atau '2026' untuk tagihan tahunan
            $table->decimal('nominal')->nullable(); // jumlah tagihan, bisa diisi nanti saat pembuatan tagihan berdasarkan jenis_tagihan dan subjek_keuangan
            $table->decimal('diskon')->nullable(); // diskon jika ada
            $table->decimal('total')->nullable(); // total setelah diskon
            $table->enum('status', ['belum_bayar', 'lunas', 'dibatalkan'])->default('belum_bayar');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihan');
    }
};
