<?php

namespace App\Http\Requests\Akademik;

use Illuminate\Foundation\Http\FormRequest;

class StoreMapelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string',
            'kode' => 'required|string|unique:mapel,kode',
            'kkm' => 'required|integer|between:0,100',
            'jenjang_id' => 'required|exists:jenjang,id',
        ];
    }
}
