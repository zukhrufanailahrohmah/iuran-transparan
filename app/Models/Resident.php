<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model warga (Fitur 2).
 * Modul Acara VII (Eloquent) dan Acara IX (relasi antar tabel).
 */
class Resident extends Model
{
    use HasFactory;

    public const STATUS_AKTIF = 'aktif';
    public const STATUS_NONAKTIF = 'nonaktif';

    protected $fillable = [
        'user_id',
        'nama',
        'alamat',
        'no_hp',
        'status',
        'tanggal_mulai_tinggal',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai_tinggal' => 'date',
        ];
    }

    /**
     * Akun login milik warga ini (boleh kosong).
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Pembayaran milik warga ini.
     * Model Payment dikerjakan teman satu tim (Fitur 4). Method ini baru bisa
     * dipakai setelah model Payment ada dan tabelnya punya kolom resident_id.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    /**
     * Hanya warga aktif. Dipakai Fitur Tunggakan: Resident::aktif()->get()
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /**
     * Pencarian berdasarkan nama, alamat, atau nomor HP. Kosong = semua data.
     */
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return $query->when($kata, function (Builder $query, string $kata) {
            $query->where(function (Builder $query) use ($kata) {
                $query->where('nama', 'like', "%{$kata}%")
                    ->orWhere('alamat', 'like', "%{$kata}%")
                    ->orWhere('no_hp', 'like', "%{$kata}%");
            });
        });
    }

    /**
     * Filter berdasarkan status. Kosong = semua status.
     */
    public function scopeBerstatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $query, string $status) => $query->where('status', $status));
    }
}
