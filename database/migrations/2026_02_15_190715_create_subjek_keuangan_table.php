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
        Schema::create('subjek_keuangan', function (Blueprint $table) {
            $table->id();
            $table->string('tipe'); // contoh: SPP, Uang Gedung, dll
            $table->unsignedBigInteger('ref_id')->nullable(); // untuk referensi ke tabel lain jika diperlukan
            $table->softDeletes();
            $table->timestamps();

            $table->index(['tipe', 'ref_id'], 'subjek_keuangan_tipe_ref_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjek_keuangan');
    }
};
