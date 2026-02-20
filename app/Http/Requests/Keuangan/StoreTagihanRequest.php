<?php

namespace App\Http\Requests\Keuangan;

use Illuminate\Foundation\Http\FormRequest;

class StoreTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis_tagihan_id' => 'required|exists:jenis_tagihan,id',
            'subjek_id' => 'required|exists:subjek_keuangan,id',
            'periode' => 'required|date',
            'nominal' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'status' => 'required|in:belum_bayar,lunas,dibatalkan',
        ];
    }
}
