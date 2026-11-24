<?php

namespace App\Http\Requests;

use App\Models\ArisanRegistration;
use App\Models\Resident;
use App\Services\ArisanPeriodeService;
use Illuminate\Foundation\Http\FormRequest;

class DaftarArisanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // akses dijaga middleware peran:warga
    }

    public function rules(): array
    {
        return [
            'setuju'  => ['accepted'],
            'catatan' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'setuju.accepted' => 'Centang pernyataan kesediaan mengikuti arisan untuk melanjutkan.',
            'catatan.max'     => 'Catatan maksimal 255 karakter.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }

            $periode = app(ArisanPeriodeService::class)->aktif();
            if (! $periode) {
                $v->errors()->add('setuju', 'Belum ada periode arisan yang dibuka.');
                return;
            }

            $warga = Resident::where('user_id', $this->user()->id)->first();
            if (! $warga || ! $warga->isAktif()) {
                $v->errors()->add('setuju', 'Akun ini belum terhubung dengan data warga yang aktif.');
                return;
            }

            $sudahAda = ArisanRegistration::where('arisan_period_id', $periode->id)
                ->where('resident_id', $warga->id)
                ->whereIn('status', [ArisanRegistration::STATUS_MENUNGGU, ArisanRegistration::STATUS_DISETUJUI])
                ->exists();

            if ($sudahAda) {
                $v->errors()->add('setuju', 'Kamu sudah mendaftar pada periode ini.');
            }
        });
    }
}
