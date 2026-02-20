<?php

namespace App\Models;

use App\Models\Akademik\AbsensiSekolah;
use App\Models\Akademik\Jenjang;
use App\Models\Akademik\Kelas;
use App\Models\Akademik\Nilai;
use App\Models\Akademik\SiswaRombel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Siswa extends Model
{
    //
    use HasFactory, SoftDeletes;
    protected $table = 'siswa';

    protected $fillable = [
        'user_id',
        'kelas_id',
        'orang_tua_id',
        'alamat_id',
        'jenjang_id',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_sekolah_asal',
        'nisn',
        'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function orangTua()
    {
        return $this->belongsTo(OrangTua::class);
    }

    public function alamat()
    {
        return $this->belongsTo(Alamat::class);
    }

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }

    public function rombelHistories()
    {
        return $this->hasMany(SiswaRombel::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function absensi()
    {
        return $this->hasMany(AbsensiSekolah::class);
    }
}
