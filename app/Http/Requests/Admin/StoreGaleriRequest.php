<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreGaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'fileToUpload' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,gif', 'max:51200'],
            'name' => ['required', 'string', 'max:255'],
        ];
    }
}
