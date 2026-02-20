<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GuruUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $guru = $this->route('guru');
        return [
            'nip' => 'unique:guru,nip,' . ($guru ? $guru->id : 'NULL'),
            'nipy' => 'nullable|unique:guru,nipy,' . ($guru ? $guru->id : 'NULL'),
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ];
    }
}
