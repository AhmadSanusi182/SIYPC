<?php

namespace App\Http\Requests\Keuangan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJenisTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $jenisTagihanId = $this->route('jenisTagihan')?->id;
        return [
            'nama' => 'required|string|unique:jenis_tagihan,nama,' . $jenisTagihanId,
            'kategori' => 'required|string',
            'is_bulanan' => 'boolean',
        ];
    }
}
