<?php

namespace App\Models\Keuangan;

use App\Models\Keuangan\JenisTagihan;
use App\Models\Keuangan\Pembayaran;
use App\Models\Keuangan\SubjekKeuangan;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tagihan extends Model
{
    //
    protected $table = 'tagihan';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'jenis_tagihan_id',
        'subjek_id',
        'periode',
        'nominal',
        'diskon',
        'total',
        'status',
    ];

    protected $casts = [
        'periode' => 'date',
        'nominal' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total' => 'decimal:2',
        'deleted_at' => 'datetime',
    ];

    public function jenisTagihan()
    {
        return $this->belongsTo(JenisTagihan::class, 'jenis_tagihan_id');
    }

    public function subjek()
    {
        return $this->belongsTo(SubjekKeuangan::class, 'subjek_id');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'tagihan_id');
    }

}
