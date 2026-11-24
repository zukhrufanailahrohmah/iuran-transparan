<?php

namespace App\Http\Requests;

use App\Services\ArisanPeriodeService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePutaranArisanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware peran:bendahara
    }

    public function rules(): array
    {
        // Nomor putaran hanya perlu unik di dalam periode yang sedang berjalan.
        $nomorUnik = Rule::unique('arisan_rounds', 'nomor');
        $periode = app(ArisanPeriodeService::class)->aktif();
        if ($periode) {
            $nomorUnik->where('arisan_period_id', $periode->id);
        }

        return [
            'nomor'   => ['required', 'integer', 'min:1', $nomorUnik],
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
            'nomor.unique'     => 'Nomor putaran ini sudah dipakai di periode ini.',
            'tanggal.required' => 'Tanggal putaran wajib diisi.',
            'tanggal.date'     => 'Tanggal putaran tidak valid.',
            'nominal.required' => 'Nominal setoran wajib diisi.',
            'nominal.integer'  => 'Nominal setoran harus berupa angka.',
            'nominal.min'      => 'Nominal setoran harus lebih dari 0.',
            'nominal.max'      => 'Nominal setoran terlalu besar.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            if (! app(ArisanPeriodeService::class)->aktif()) {
                $v->errors()->add('nomor', 'Belum ada periode arisan yang berjalan. Buka periode dulu.');
            }
        });
    }
}
