<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alamat extends Model
{
    //
    use HasFactory, SoftDeletes;
    protected $table = 'alamat';
    protected $fillable = [
        'provinsi',
        'kabupaten_kota',
        'kecamatan',
        'desa_kelurahan',
        'alamat_detail',
        'kode_pos',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function santri()
    {
        return $this->hasOne(Santri::class);
    }

    public function orangtua()
    {
        return $this->hasOne(OrangTua::class);
    }
}
