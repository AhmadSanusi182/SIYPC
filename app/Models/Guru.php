<?php

namespace App\Models;

use App\Models\Akademik\JadwalMengajar;
use App\Models\Akademik\Mapel;
use App\Models\Akademik\Rombel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guru extends Model
{
    //
    use HasFactory, SoftDeletes;

    protected $table = 'guru';

    protected $fillable = [
        'user_id',
        'nip',
        'status',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mapel()
    {
        return $this->belongsToMany(Mapel::class, 'guru_mapel', 'guru_id', 'mapel_id');
    }

    public function waliKelas()
    {
        return $this->hasMany(Rombel::class, 'wali_kelas_id');
    }

    public function jadwalMengajar()
    {
        return $this->hasMany(JadwalMengajar::class, 'guru_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
