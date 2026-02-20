<?php

namespace App\Http\Requests\Keuangan;

use Illuminate\Foundation\Http\FormRequest;

class StoreJenisTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama' => 'required|string|unique:jenis_tagihan,nama',
            'kategori' => 'required|string',
            'is_bulanan' => 'boolean',
        ];
    }
}
