<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrangTua extends Model
{
    //
    use HasFactory, SoftDeletes;
    protected $table = 'orang_tua';
    protected $fillable = [
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_ayah',
        'pekerjaan_ibu',
        'no_telepon',
        'alamat_id',
        'user_id',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function alamat()
    {
        return $this->belongsTo(Alamat::class);
    }

    public function siswa()
    {
        return $this->hasOne(Siswa::class);
    }

    public function santri()
    {
        return $this->hasOne(Santri::class);
    }
}
