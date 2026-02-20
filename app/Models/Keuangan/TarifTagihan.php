<?php

namespace App\Models\Keuangan;

use App\Models\Akademik\Jenjang;
use App\Models\Akademik\Kelas;
use App\Models\Keuangan\JenisTagihan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TarifTagihan extends Model
{
    //
    protected $table = 'tarif_tagihan';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'jenis_tagihan_id',
        'jenjang_id',
        'kelas_id',
        'nominal',
        'berlaku_mulai',
        'berlaku_sampai',
    ];

    protected $casts = [
        'berlaku_mulai' => 'date',
        'berlaku_sampai' => 'date',
        'nominal' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    public function jenisTagihan()
    {
        return $this->belongsTo(JenisTagihan::class, 'jenis_tagihan_id');
    }

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class, 'jenjang_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
}
