<?php

namespace App\Models\Akademik;

use App\Models\Akademik\Jenjang;
use App\Models\Akademik\Rombel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kelas extends Model
{
    //
    protected $table = 'kelas';

    use HasFactory, SoftDeletes;
    protected $fillable = [
        'nama',
        'kode',
        'jenjang_id',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }

    public function rombel()
    {
        return $this->hasMany(Rombel::class);
    }
}
