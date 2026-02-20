<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $siswaId = $this->route('siswa')?->id;
        return [
            'user_id' => 'sometimes|required|exists:users,id|unique:siswa,user_id,' . $siswaId,
            'nis' => 'sometimes|required|unique:siswa,nis,' . $siswaId,
            'nisn' => 'nullable|unique:siswa,nisn,' . $siswaId,
            'kelas_id' => 'sometimes|required|exists:kelas,id',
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
