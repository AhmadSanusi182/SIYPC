<?php

namespace App\Models\Akademik;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Nilai extends Model
{
    //
    protected $table = 'nilai';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'siswa_id',
        'mapel_id',
        'jenis_nilai_id',
        'tahun_ajaran_id',
        'rombel_id',
        'nilai',
        'semester',
    ];

    protected $casts = [
        'nilai' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function jenisNilai()
    {
        return $this->belongsTo(JenisNilai::class);
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }
}
