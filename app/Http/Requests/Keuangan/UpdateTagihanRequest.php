<?php

namespace App\Http\Requests\Keuangan;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTagihanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nominal' => 'required|numeric|min:0',
            'diskon' => 'nullable|numeric|min:0',
            'status' => 'required|in:belum_bayar,lunas,dibatalkan',
        ];
    }
}
