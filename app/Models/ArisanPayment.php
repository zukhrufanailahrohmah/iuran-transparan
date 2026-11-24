<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Setoran satu peserta pada satu putaran arisan.
 */
class ArisanPayment extends Model
{
    use HasFactory;

    public const STATUS_MENUNGGU = 'menunggu_verifikasi';
    public const STATUS_LUNAS = 'lunas';
    public const STATUS_DITOLAK = 'ditolak';

    protected $fillable = [
        'arisan_round_id', 'resident_id', 'jumlah', 'metode', 'status',
        'bukti_transfer', 'diverifikasi_oleh', 'diverifikasi_pada',
        'catatan_verifikasi', 'dibayar_pada',
    ];

    protected function casts(): array
    {
        return [
            'diverifikasi_pada' => 'datetime',
            'dibayar_pada'      => 'datetime',
        ];
    }

    public function round(): BelongsTo
    {
        return $this->belongsTo(ArisanRound::class, 'arisan_round_id');
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }
}
