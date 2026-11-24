<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePutaranArisanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware peran:bendahara
    }

    public function rules(): array
    {
        return [
            'nomor'   => ['required', 'integer', 'min:1', 'unique:arisan_rounds,nomor'],
            'tanggal' => ['required', 'date'],
            'nominal' => ['required', 'integer', 'min:1', 'max:100000000'],
        ];
    }

    public function messages(): array
    {
        return [
            'nomor.required'   => 'Nomor putaran wajib diisi.',
            'nomor.integer'    => 'Nomor putaran harus berupa angka.',
            'nomor.min'        => 'Nomor putaran minimal 1.',
            'nomor.unique'     => 'Nomor putaran ini sudah dipakai.',
            'tanggal.required' => 'Tanggal putaran wajib diisi.',
            'tanggal.date'     => 'Tanggal putaran tidak valid.',
            'nominal.required' => 'Nominal setoran wajib diisi.',
            'nominal.integer'  => 'Nominal setoran harus berupa angka.',
            'nominal.min'      => 'Nominal setoran harus lebih dari 0.',
            'nominal.max'      => 'Nominal setoran terlalu besar.',
        ];
    }
}
