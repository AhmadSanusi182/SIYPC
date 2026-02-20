<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Santri extends Model
{
    //
    use HasFactory, SoftDeletes;
    protected $table = 'santri';
    protected $fillable = [
        'user_id',
        'orang_tua_id',
        'alamat_id',
        'nis_santri',
        'tempat_lahir',
        'tanggal_lahir',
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

    public function orangTua()
    {
        return $this->belongsTo(OrangTua::class);
    }

    public function alamat()
    {
        return $this->belongsTo(Alamat::class);
    }

    public function kesehatan()
    {
        return $this->hasMany(Kesehatan::class);
    }
}
