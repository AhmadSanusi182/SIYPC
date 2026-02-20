<?php

namespace App\Models\Keuangan;

use App\Models\Keuangan\Tagihan;
use App\Models\Keuangan\TarifTagihan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisTagihan extends Model
{
    //
    protected $table = 'jenis_tagihan';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'nama',
        'kategori',
        'is_bulanan',
    ];

    protected $casts = [
        'is_bulanan' => 'boolean',
        'deleted_at' => 'datetime',
    ];

    public function tarif()
    {
        return $this->hasMany(TarifTagihan::class, 'jenis_tagihan_id');
    }

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'jenis_tagihan_id');
    }
}
