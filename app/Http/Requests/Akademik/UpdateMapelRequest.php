<?php

namespace App\Http\Requests\Akademik;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMapelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $mapelId = $this->route('mapel')?->id;
        return [
            'nama' => 'required|string',
            'kode' => 'required|string|unique:mapel,kode,' . $mapelId,
            'kkm' => 'required|integer|between:0,100',
            'jenjang_id' => 'required|exists:jenjang,id',
        ];
    }
}
