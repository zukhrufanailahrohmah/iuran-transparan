<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Janji bayar cash antara warga dan bendahara.
 *
 * Alur status: menunggu -> disetujui -> selesai.
 * Bisa berakhir di ditolak (oleh bendahara) atau dibatalkan (oleh warga).
 */
class CashAppointment extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';
    public const STATUS_DISETUJUI = 'disetujui';
    public const STATUS_DITOLAK = 'ditolak';
    public const STATUS_SELESAI = 'selesai';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $fillable = [
        'resident_id', 'periode', 'iuran_ids', 'total', 'tanggal', 'jam', 'catatan',
        'status', 'catatan_bendahara', 'diproses_oleh', 'diproses_pada',
    ];

    protected function casts(): array
    {
        return [
            'iuran_ids'     => 'array',
            'diproses_pada' => 'datetime',
        ];
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function pemroses(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    /** Janji yang masih berjalan (belum selesai, ditolak, atau dibatalkan). */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->whereIn('status', [self::STATUS_MENUNGGU, self::STATUS_DISETUJUI]);
    }
}
