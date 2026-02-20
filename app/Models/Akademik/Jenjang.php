<?php

namespace App\Models\Akademik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jenjang extends Model
{
    //
    protected $table = 'jenjang';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama'
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }

    public function mapel()
    {
        return $this->hasMany(Mapel::class);
    }
}
