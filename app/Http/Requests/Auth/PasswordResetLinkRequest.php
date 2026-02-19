<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PasswordResetLinkRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => [
                'string',
                'lowercase',
                'required',
                'email',
                'max:255',
                Rule::exists('users', 'email')->whereNotNull('email_verified_at')
            ]
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute wajib diisi, tidak boleh kosong',
            'min' => ':attribute minimal :min karakter',
            'max' => ':attribute maksimal :max karakter',
            'email' => ':attribute harus berupa email yang valid',
            'string' => ':attribute harus berupa huruf',
            'exists' => ':attribute belum terdaftar atau belum terverifikasi',
        ];
    }
}
