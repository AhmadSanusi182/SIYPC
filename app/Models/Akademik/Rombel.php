<?php

namespace App\Models\Akademik;

use App\Models\Akademik\Kelas;
use App\Models\Akademik\SiswaRombel;
use App\Models\Akademik\TahunAjaran;
use App\Models\Guru;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Rombel extends Model
{
    //
    protected $table = 'rombel';
    use HasFactory, SoftDeletes;
    
    protected $fillable = [
        'kelas_id',
        'nama',
        'kode',
        'tahun_ajaran_id',
        'wali_kelas_id',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function waliKelas()
    {
        return $this->belongsTo(Guru::class, 'wali_kelas_id');
    }

    public function siswaRombel()
    {
        return $this->hasMany(SiswaRombel::class);
    }
}
