<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePendudukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jumlah_laki_laki' => ['nullable', 'array'],
            'jumlah_laki_laki.*' => ['required', 'integer', 'min:0'],
            'jumlah_perempuan' => ['nullable', 'array'],
            'jumlah_perempuan.*' => ['required', 'integer', 'min:0'],
        ];
    }
}
