<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateKesehatanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $kesehatanId = $this->route('kesehatan')?->id;
        return [
            'santri_id' => 'sometimes|required|exists:santri,id',
            'tanggal_periksa' => 'sometimes|required|date',
            'berat_badan' => 'nullable|numeric|min:0',
            'tinggi_badan' => 'nullable|numeric|min:0',
            'golongan_darah' => 'nullable|in:A,B,AB,O',
            'riwayat_penyakit' => 'nullable|string',
            'alergi' => 'nullable|string',
            'catatan_kesehatan' => 'nullable|string',
        ];
    }
}
