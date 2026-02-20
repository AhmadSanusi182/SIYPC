<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SantriUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $santri = $this->route('santri');
        return [
            'noru' => 'unique:santri,noru,' . ($santri ? $santri->id : 'NULL'),
            'orang_tua_id' => 'exists:orang_tua,id',
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ];
    }
}
