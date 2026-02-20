<?php

namespace App\Http\Requests\Akademik;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kelasId = $this->route('kelas')?->id;
        return [
            'nama' => 'required|string',
            'kode' => 'required|string|unique:kelas,kode,' . $kelasId,
            'jenjang_id' => 'required|exists:jenjang,id',
        ];
    }
}
