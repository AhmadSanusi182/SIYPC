<?php

namespace App\Http\Requests\Akademik;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJenjangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $jenjangId = $this->route('jenjang')?->id;
        return [
            'nama' => 'required|string|unique:jenjang,nama,' . $jenjangId,
        ];
    }
}
