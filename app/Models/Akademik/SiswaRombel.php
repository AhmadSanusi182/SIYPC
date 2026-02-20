<?php

namespace App\Models\Akademik;

use App\Models\Akademik\Rombel;
use App\Models\Akademik\TahunAjaran;
use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SiswaRombel extends Model
{
    //
    protected $table = 'siswa_rombel';

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'siswa_id',
        'rombel_id',
        'tahun_ajaran_id',
        'status',
    ];

    protected $casts = [
        'deleted_at' => 'datetime',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function rombel()
    {
        return $this->belongsTo(Rombel::class);
    }

    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

}
