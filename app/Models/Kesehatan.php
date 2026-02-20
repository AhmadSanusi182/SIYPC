<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kesehatan extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $table = 'kesehatan';
    protected $fillable = [
        'santri_id',
        'tanggal_periksa',
        'berat_badan',
        'tinggi_badan',
        'golongan_darah',
        'riwayat_penyakit',
        'alergi',
        'catatan_kesehatan',
        'hasil_periksa',
        'tindakan',
        'rekomendasi',
    ];

    protected $casts = [
        'tanggal_periksa' => 'date:Y-m-d',
        'berat_badan' => 'decimal:2',
        'tinggi_badan' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }
}
