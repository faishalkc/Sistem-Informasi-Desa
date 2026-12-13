<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('username')) {
            $this->merge([
                'username' => strtolower(trim(stripslashes((string) $this->input('username')))),
            ]);
        }
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:30'],
            'username' => ['required', 'string', 'max:30', 'unique:admin,username'],
            'password' => ['required', 'string'],
            'password2' => ['required', 'string', 'same:password'],
        ];
    }

    public function messages(): array
    {
        return [
            'username.unique' => 'Username telah terdaftar.',
            'password2.same' => 'Password konfirmasi tidak sesuai.',
        ];
    }
}
