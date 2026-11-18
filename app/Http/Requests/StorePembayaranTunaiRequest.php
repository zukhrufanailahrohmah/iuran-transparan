<?php

namespace App\Http\Requests;

use App\Models\Payment;
use Illuminate\Foundation\Http\FormRequest;

class StorePembayaranTunaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses sudah dijaga middleware peran:bendahara
    }

    public function rules(): array
    {
        return [
            'resident_id'    => ['required', 'exists:residents,id'],      // sesuaikan
            'contribution_type_id' => ['required', 'exists:contribution_types,id'],    // sesuaikan
            'periode'        => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'jumlah'         => ['required', 'integer', 'min:1'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $sudahLunas = Payment::where('resident_id', $this->resident_id)
                ->where('contribution_type_id', $this->contribution_type_id)
                ->where('periode', $this->periode)
                ->where('status', 'lunas')
                ->exists();

            if ($sudahLunas) {
                $v->errors()->add('periode', 'Warga ini sudah lunas untuk iuran dan periode tersebut.');
            }
        });
    }
}