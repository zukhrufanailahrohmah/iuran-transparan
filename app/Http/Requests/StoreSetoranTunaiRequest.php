<?php

namespace App\Http\Requests;

use App\Models\ArisanPayment;
use App\Models\ArisanRound;
use App\Models\Resident;
use Illuminate\Foundation\Http\FormRequest;

class StoreSetoranTunaiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware peran:bendahara
    }

    public function rules(): array
    {
        return [
            'resident_id' => ['required', 'exists:residents,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'resident_id.required' => 'Pilih peserta yang menyetor.',
            'resident_id.exists'   => 'Peserta tidak ditemukan.',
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
                $v->errors()->add('resident_id', 'Putaran ini sudah selesai, setoran tidak bisa ditambah.');
                return;
            }

            $peserta = $round->period->queryPeserta()->find($this->resident_id);
            if (! $peserta) {
                $v->errors()->add('resident_id', 'Warga ini bukan peserta arisan yang aktif pada periode ini.');
                return;
            }

            if (self::sudahAdaSetoran($round, $peserta)) {
                $v->errors()->add('resident_id', 'Peserta ini sudah menyetor atau setorannya sedang menunggu verifikasi.');
            }
        });
    }

    public static function sudahAdaSetoran(ArisanRound $round, Resident $peserta): bool
    {
        return ArisanPayment::where('arisan_round_id', $round->id)
            ->where('resident_id', $peserta->id)
            ->whereIn('status', [ArisanPayment::STATUS_LUNAS, ArisanPayment::STATUS_MENUNGGU])
            ->exists();
    }
}
