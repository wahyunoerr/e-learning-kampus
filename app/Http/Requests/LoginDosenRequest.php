<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginDosenRequest extends FormRequest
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
            'nidn' => 'required|min:10',
            'password' => 'required'
        ];
    }

    public function messages()
    {
        return [
            'nidn.required' => 'NIDN wajib diisi',
            'nidn.min' => 'NIDN minimal 10 angka',
            'password' => 'Password tidak boleh kosong'
        ];
    }
}
