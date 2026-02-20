<?php

namespace App\Models\Keuangan;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubjekKeuangan extends Model
{
    //
    protected $table = 'subjek_keuangan';

    use HasFactory, SoftDeletes;
    protected $fillable = [
        'tipe',
        'ref_id'
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function tagihan()
    {
        return $this->hasMany(Tagihan::class, 'subjek_id');
    }

    public function subjek()
    {
        return $this->morphTo(null, 'tipe', 'ref_id');
    }
}
