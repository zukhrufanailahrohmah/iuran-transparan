<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Satu periode arisan = satu tahun. Setelah ditutup, periode masuk arsip.
 */
class ArisanPeriod extends Model
{
    use HasFactory;

    public const STATUS_BERJALAN = 'berjalan';
    public const STATUS_SELESAI = 'selesai';

    protected $fillable = [
        'nama', 'tanggal_mulai', 'tanggal_selesai', 'status', 'ditutup_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai'   => 'date',
            'tanggal_selesai' => 'date',
            'ditutup_pada'    => 'datetime',
        ];
    }

    public function rounds(): HasMany
    {
        return $this->hasMany(ArisanRound::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(ArisanRegistration::class);
    }

    public function isBerjalan(): bool
    {
        return $this->status === self::STATUS_BERJALAN;
    }

    /**
     * Periode yang sedang berjalan (maksimal satu).
     */
    public static function aktif(): ?self
    {
        return self::where('status', self::STATUS_BERJALAN)->latest('tanggal_mulai')->first();
    }

    /**
     * Satu periode berakhir tepat satu tahun setelah tanggal mulainya.
     */
    public static function selesaiDari(Carbon $mulai): Carbon
    {
        return $mulai->copy()->addYear()->subDay();
    }

    /**
     * Peserta periode ini: warga aktif yang pendaftarannya sudah disetujui bendahara.
     */
    public function queryPeserta(): Builder
    {
        $idPeserta = $this->registrations()
            ->where('status', ArisanRegistration::STATUS_DISETUJUI)
            ->pluck('resident_id')
            ->all();

        return Resident::aktif()->whereIn('id', $idPeserta);
    }
}
