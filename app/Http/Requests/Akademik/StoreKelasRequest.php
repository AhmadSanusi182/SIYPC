<?php

namespace App\Http\Requests\Akademik;

use Illuminate\Foundation\Http\FormRequest;

class StoreKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string',
            'kode' => 'required|string|unique:kelas,kode',
            'jenjang_id' => 'required|exists:jenjang,id',
        ];
    }
}
