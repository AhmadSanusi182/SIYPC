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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')
                ->unique()
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('kelas_id')
                ->nullable()
                ->constrained('kelas')
                ->nullOnDelete();
            $table->foreignId('orang_tua_id')
                ->nullable()
                ->constrained('orang_tua')
                ->nullOnDelete();
            $table->foreignId('alamat_id')
                ->nullable()
                ->constrained('alamat')
                ->nullOnDelete();   
            $table->foreignId('jenjang_id')
                ->nullable()
                ->constrained('jenjang')
                ->nullOnDelete();
                
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();  
            $table->string('nama_sekolah_asal')->nullable();
            $table->string('nisn')->nullable()->unique();
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
