<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrangTuaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $orangTuaId = $this->route('orangTua')?->id;
        return [
            'user_id' => 'sometimes|required|exists:users,id|unique:orang_tua,user_id,' . $orangTuaId,
            'nik' => 'sometimes|required|unique:orang_tua,nik,' . $orangTuaId,
            'hubungan' => 'nullable|string',
            'pekerjaan' => 'nullable|string',
            'no_hp' => 'nullable|string',
            'tempat_lahir' => 'nullable|string',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'agama' => 'nullable|string',
            'pendidikan' => 'nullable|string',
            'status' => 'nullable|in:aktif,tidak_aktif',
        ];
    }
}
