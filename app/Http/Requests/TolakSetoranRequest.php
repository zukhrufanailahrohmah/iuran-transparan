<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TolakSetoranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware peran:bendahara
    }

    public function rules(): array
    {
        return [
            'catatan_verifikasi' => ['required', 'string', 'min:5', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_verifikasi.required' => 'Alasan penolakan wajib diisi.',
            'catatan_verifikasi.min'      => 'Alasan penolakan minimal 5 karakter.',
            'catatan_verifikasi.max'      => 'Alasan penolakan maksimal 255 karakter.',
        ];
    }
}
