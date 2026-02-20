<?php

namespace App\Http\Requests\Akademik;

use Illuminate\Foundation\Http\FormRequest;

class StoreNilaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'siswa_id' => 'required|exists:siswa,id',
            'mapel_id' => 'required|exists:mapel,id',
            'jenis_nilai_id' => 'required|exists:jenis_nilai,id',
            'tahun_ajaran_id' => 'required|exists:tahun_ajaran,id',
            'rombel_id' => 'required|exists:rombel,id',
            'nilai' => 'required|numeric|between:0,100',
            'semester' => 'required|in:1,2',
        ];
    }
}
