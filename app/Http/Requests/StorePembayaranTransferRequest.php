<?php

namespace App\Http\Requests;

use App\Models\Payment;
use App\Models\Resident;
use Illuminate\Foundation\Http\FormRequest;

class StorePembayaranTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware peran:warga
    }

    public function rules(): array
    {
        return [
            'contribution_type_id' => ['required', 'exists:contribution_types,id'],
            'periode'              => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'jumlah'               => ['required', 'integer', 'min:1'],
            'bukti_transfer'       => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'bukti_transfer.mimes' => 'Bukti harus berupa file JPG, PNG, atau PDF.',
            'bukti_transfer.max'   => 'Ukuran bukti maksimal 2 MB.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $resident = Resident::where('user_id', $this->user()->id)->first();

            if (! $resident) {
                $v->errors()->add('periode', 'Akun ini belum terhubung dengan data warga.');
                return;
            }

            $sudahAda = Payment::where('resident_id', $resident->id)
                ->where('contribution_type_id', $this->contribution_type_id)
                ->where('periode', $this->periode)
                ->whereIn('status', ['lunas', 'menunggu_verifikasi'])
                ->exists();

            if ($sudahAda) {
                $v->errors()->add('periode', 'Iuran periode ini sudah lunas atau sedang menunggu verifikasi.');
            }
        });
    }
}