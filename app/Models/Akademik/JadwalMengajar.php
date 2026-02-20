<?php

namespace App\Models\Akademik;

use App\Models\Akademik\Mapel;
use App\Models\Akademik\TahunAjaran;
use App\Models\Guru;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JadwalMengajar extends Model
{
    //
    protected $table = 'jadwal_mengajar';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'guru_id',
        'mapel_id',
        'rombel_id',
        'tahun_ajaran_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];

    protected $casts = [
        'jam_mulai' => 'time',
        'jam_selesai' => 'time',
        'deleted_at' => 'datetime',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    public function absensi()
    {
        return $this->hasMany(AbsensiSekolah::class);
    }
}
