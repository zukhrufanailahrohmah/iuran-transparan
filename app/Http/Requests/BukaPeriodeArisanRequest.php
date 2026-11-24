<?php

namespace App\Http\Requests;

use App\Models\ArisanPeriod;
use Illuminate\Foundation\Http\FormRequest;

class BukaPeriodeArisanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware peran:bendahara
    }

    public function rules(): array
    {
        return [
            'tanggal_mulai' => ['required', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'tanggal_mulai.required' => 'Tanggal mulai periode wajib diisi.',
            'tanggal_mulai.date'     => 'Tanggal mulai periode tidak valid.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            if (ArisanPeriod::aktif()) {
                $v->errors()->add('tanggal_mulai', 'Masih ada periode arisan yang berjalan.');
            }
        });
    }
}
