<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateGuruRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $guruId = $this->route('guru')?->id;
        return [
            'user_id' => 'sometimes|required|exists:users,id|unique:guru,user_id,' . $guruId,
            'nip' => 'sometimes|required|unique:guru,nip,' . $guruId,
            'nipy' => 'nullable|unique:guru,nipy,' . $guruId,
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ];
    }
}
