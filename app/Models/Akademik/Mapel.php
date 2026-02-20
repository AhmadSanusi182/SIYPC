<?php

namespace App\Models\Akademik;

use App\Models\Akademik\Jenjang;
use App\Models\Akademik\Nilai;
use App\Models\Guru;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Mapel extends Model
{
    //
    protected $table = 'mapel';

    use HasFactory, SoftDeletes;
    protected $fillable = [
        'nama',
        'kode',
        'kkm',
        'jenjang_id',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }

    public function guru()
    {
        return $this->belongsToMany(Guru::class, 'guru_mapel', 'mapel_id', 'guru_id');
    }
}
