<?php

namespace App\Http\Requests;

use App\Models\ArisanRound;
use App\Models\Resident;
use Illuminate\Foundation\Http\FormRequest;

class StoreSetoranTransferRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware peran:warga
    }

    public function rules(): array
    {
        return [
            'bukti_transfer' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.file'     => 'Bukti transfer harus berupa file.',
            'bukti_transfer.mimes'    => 'Bukti harus berupa file JPG, PNG, atau PDF.',
            'bukti_transfer.max'      => 'Ukuran bukti maksimal 2 MB.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            /** @var ArisanRound $round */
            $round = $this->route('round');

            if (! $round->isBerjalan()) {
                $v->errors()->add('bukti_transfer', 'Putaran ini sudah selesai, setoran tidak bisa ditambah.');
                return;
            }

            $warga = Resident::where('user_id', $this->user()->id)->first();
            if (! $warga) {
                $v->errors()->add('bukti_transfer', 'Akun ini belum terhubung dengan data warga.');
                return;
            }

            if (! $round->period->queryPeserta()->whereKey($warga->id)->exists()) {
                $v->errors()->add('bukti_transfer', 'Kamu belum terdaftar sebagai peserta arisan pada periode ini.');
                return;
            }

            if (StoreSetoranTunaiRequest::sudahAdaSetoran($round, $warga)) {
                $v->errors()->add('bukti_transfer', 'Kamu sudah menyetor atau setoranmu sedang menunggu verifikasi.');
            }
        });
    }
}
