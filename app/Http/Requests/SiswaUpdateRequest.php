<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiswaUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $siswa = $this->route('siswa');
        return [
            'nis' => 'unique:siswa,nis,' . ($siswa ? $siswa->id : 'NULL'),
            'nisn' => 'nullable|unique:siswa,nisn,' . ($siswa ? $siswa->id : 'NULL'),
            'kelas_id' => 'exists:kelas,id',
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
