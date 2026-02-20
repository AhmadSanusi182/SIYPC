<?php

namespace App\Models\Akademik;

use App\Models\Akademik\Rombel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TahunAjaran extends Model
{
    //
    protected $table = 'tahun_ajaran';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'is_active' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function rombel()
    {
        return $this->hasMany(Rombel::class);
    }

}
