<?php

namespace App\Http\Requests\Keuangan;

use Illuminate\Foundation\Http\FormRequest;

class StoreTarifTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis_tagihan_id' => 'required|exists:jenis_tagihan,id',
            'jenjang_id' => 'required|exists:jenjang,id',
            'kelas_id' => 'required|exists:kelas,id',
            'nominal' => 'required|numeric|min:0',
            'berlaku_mulai' => 'required|date',
            'berlaku_sampai' => 'required|date|after:berlaku_mulai',
        ];
    }
}
