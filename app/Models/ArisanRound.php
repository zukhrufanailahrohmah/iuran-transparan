<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Putaran arisan. Satu putaran = satu kali pengumpulan setoran dan satu undian.
 */
class ArisanRound extends Model
{
    use HasFactory;

    public const STATUS_BERJALAN = 'berjalan';
    public const STATUS_SELESAI = 'selesai';

    protected $fillable = [
        'arisan_period_id', 'nomor', 'tanggal', 'nominal', 'status', 'pemenang_id', 'diundi_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'     => 'date',
            'diundi_pada' => 'datetime',
        ];
    }

    public function period(): BelongsTo
    {
        return $this->belongsTo(ArisanPeriod::class, 'arisan_period_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(ArisanPayment::class);
    }

    public function pemenang(): BelongsTo
    {
        return $this->belongsTo(Resident::class, 'pemenang_id');
    }

    public function isBerjalan(): bool
    {
        return $this->status === self::STATUS_BERJALAN;
    }

    public function isSelesai(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }

    /**
     * Putaran yang ditutup bersama periodenya tanpa undian.
     */
    public function tanpaUndian(): bool
    {
        return $this->isSelesai() && $this->pemenang_id === null;
    }

    /**
     * ID peserta yang setorannya sudah lunas pada putaran ini.
     */
    private function idSudahSetor(): array
    {
        return $this->payments()
            ->where('status', ArisanPayment::STATUS_LUNAS)
            ->pluck('resident_id')
            ->all();
    }

    /**
     * Peserta yang setorannya sudah lunas pada putaran ini.
     */
    public function pesertaSudahSetor(): Collection
    {
        return $this->period->queryPeserta()
            ->whereIn('id', $this->idSudahSetor())
            ->orderBy('nama')
            ->get();
    }

    /**
     * Peserta yang belum punya setoran lunas pada putaran ini.
     */
    public function pesertaBelumSetor(): Collection
    {
        return $this->period->queryPeserta()
            ->whereNotIn('id', $this->idSudahSetor())
            ->orderBy('nama')
            ->get();
    }

    /**
     * Peserta yang boleh ikut diundi: sudah setor lunas dan belum pernah menang
     * di periode yang sama. Pemenang periode lama boleh ikut lagi di periode baru.
     */
    public function kandidatUndian(): Collection
    {
        $sudahMenang = self::where('arisan_period_id', $this->arisan_period_id)
            ->whereNotNull('pemenang_id')
            ->pluck('pemenang_id')
            ->all();

        return $this->period->queryPeserta()
            ->whereIn('id', $this->idSudahSetor())
            ->whereNotIn('id', $sudahMenang)
            ->orderBy('nama')
            ->get();
    }
}
