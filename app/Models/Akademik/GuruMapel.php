<?php

namespace App\Models\Akademik;

use App\Models\Guru;
use App\Models\Akademik\Mapel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuruMapel extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'guru_mapel';

    protected $fillable = [
        'guru_id',
        'mapel_id',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }
}
