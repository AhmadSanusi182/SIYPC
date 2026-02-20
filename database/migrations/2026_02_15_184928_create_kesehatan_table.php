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
        Schema::create('kesehatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')
                ->constrained('santri')
                ->cascadeOnDelete();

            $table->date('tanggal_periksa')->nullable();
            $table->decimal('tinggi_badan', 5, 2)->change();
            $table->decimal('berat_badan', 5, 2)->change();
            $table->string('golongan_darah', 3)->nullable();
            $table->text('riwayat_penyakit')->nullable();
            $table->text('alergi')->nullable();
            $table->text('catatan_kesehatan')->nullable();
            $table->text('hasil_periksa')->nullable();
            $table->text('tindakan')->nullable();
            $table->text('rekomendasi')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kesehatan');
    }
};
