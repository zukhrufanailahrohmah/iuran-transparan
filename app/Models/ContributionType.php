<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model jenis iuran (Fitur 3).
 *
 * CATATAN UNTUK PEMBAYARAN (Fitur 4): nominal di tabel ini boleh berubah kapan saja.
 * Karena itu tabel pembayaran harus menyimpan kolom "jumlah" sendiri saat transaksi
 * terjadi, jangan mengambil nominal dari sini, supaya pembayaran lama tidak ikut berubah.
 */
class ContributionType extends Model
{
    use HasFactory;

    public const STATUS_AKTIF = 'aktif';
    public const STATUS_NONAKTIF = 'nonaktif';

    protected $fillable = [
        'nama',
        'nominal',
        'periode',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'integer',
        ];
    }

    /**
     * Pembayaran untuk jenis iuran ini.
     * Model Payment dikerjakan teman satu tim (Fitur 4). Butuh kolom contribution_type_id.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Nominal berformat rupiah. Pemakaian: $jenis->nominal_rupiah  =>  "Rp 15.000"
     */
    protected function nominalRupiah(): Attribute
    {
        return Attribute::get(fn () => 'Rp ' . number_format($this->nominal, 0, ',', '.'));
    }

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    public function scopeBerstatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $query, string $status) => $query->where('status', $status));
    }
}
