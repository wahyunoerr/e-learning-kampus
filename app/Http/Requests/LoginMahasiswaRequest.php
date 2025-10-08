<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginMahasiswaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nim' => 'required|min:11',
            'pasword' => 'required'
        ];
    }

    public function message(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi',
            'nim.min' => 'NIM minimal 10 angka',
            'password' => 'Password tidak boleh kosong'
        ];
    }
}
