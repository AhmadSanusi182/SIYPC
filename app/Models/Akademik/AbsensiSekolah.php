<?php

namespace App\Models\Akademik;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AbsensiSekolah extends Model
{
    //
    protected $table = 'absensi_sekolah';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'siswa_id',
        'jadwal_mengajar_id',
        'tanggal',
        'status',
        'keterangan',
    ];
    protected $casts = [
        'tanggal' => 'date:Y-m-d',
        'deleted_at' => 'datetime',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function jadwalMengajar()
    {
        return $this->belongsTo(JadwalMengajar::class);
    }
}
