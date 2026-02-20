<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSantriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $santriId = $this->route('santri')?->id;
        return [
            'user_id' => 'sometimes|required|exists:users,id|unique:santri,user_id,' . $santriId,
            'noru' => 'sometimes|required|unique:santri,noru,' . $santriId,
            'orang_tua_id' => 'sometimes|required|exists:orang_tua,id',
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ];
    }
}
