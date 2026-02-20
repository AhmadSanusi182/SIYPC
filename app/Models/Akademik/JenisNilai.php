<?php

namespace App\Models\Akademik;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisNilai extends Model
{
    //
    protected $table = 'jenis_nilai';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama',
        'bobot',
    ];

    protected $casts = [
        'bobot' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
    
}
