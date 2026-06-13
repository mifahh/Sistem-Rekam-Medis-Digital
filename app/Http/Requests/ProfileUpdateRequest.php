<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => ['string', 'max:255', 'regex:/^[A-Za-z\s\.\,\-]+$/'],
            'email' => [
                'string',
                'lowercase',
                'email',
                'max:255',
                'regex:/^[\w\.-]+@[\w\.-]+\.\w{2,4}$/',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
            'current_password' => ['current_password'],
            'nomor_telepon' => [
                'string',
                'max:20',
                'regex:/^08[0-9]{8,11}$/',
                Rule::unique(User::class)->ignore($this->user()->id),
            ],
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute wajib diisi, tidak boleh kosong',
            'min' => ':attribute minimal :min karakter',
            'max' => ':attribute maksimal :max karakter',
            'unique' => ':attribute sudah digunakan',
            'email' => ':attribute harus berupa email yang valid',
            'string' => ':attribute harus berupa huruf',
            'regex' => ':attribute tidak valid',
            'current_password' => 'Password yang Anda masukkan tidak sesuai',
        ];
    }
}
