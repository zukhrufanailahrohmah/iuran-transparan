<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Model pengeluaran RT (modul Nabila).
 * Hanya pengeluaran berstatus "aktif" yang dihitung ke saldo dan laporan.
 */
class Expense extends Model
{
    use HasFactory;

    public const STATUS_AKTIF = 'aktif';
    public const STATUS_DIBATALKAN = 'dibatalkan';

    /**
     * Daftar kategori pengeluaran yang boleh dipilih.
     */
    public const KATEGORI = [
        'Kebersihan',
        'Keamanan',
        'Perbaikan Fasilitas',
        'Kegiatan Warga',
        'Administrasi',
        'Lainnya',
    ];

    protected $fillable = [
        'tanggal',
        'kategori',
        'keterangan',
        'jumlah',
        'nota',
        'status',
        'dicatat_oleh',
        'catatan_pembatalan',
        'dibatalkan_oleh',
        'dibatalkan_pada',
    ];

    protected function casts(): array
    {
        return [
            'tanggal'         => 'date',
            'jumlah'          => 'integer',
            'dibatalkan_pada' => 'datetime',
        ];
    }

    /**
     * Bendahara yang mencatat pengeluaran.
     */
    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dicatat_oleh');
    }

    /**
     * Bendahara yang membatalkan pengeluaran.
     */
    public function pembatal(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibatalkan_oleh');
    }

    /**
     * Jumlah berformat rupiah. Pemakaian: $expense->jumlah_rupiah => "Rp 150.000"
     */
    protected function jumlahRupiah(): Attribute
    {
        return Attribute::get(fn () => 'Rp ' . number_format($this->jumlah, 0, ',', '.'));
    }

    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    public function isDibatalkan(): bool
    {
        return $this->status === self::STATUS_DIBATALKAN;
    }

    /**
     * Hanya pengeluaran yang masih berlaku. Dipakai saldo, riwayat, dan laporan.
     */
    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /**
     * Filter berdasarkan status. Kosong = semua status.
     */
    public function scopeBerstatus(Builder $query, ?string $status): Builder
    {
        return $query->when($status, fn (Builder $query, string $status) => $query->where('status', $status));
    }

    /**
     * Filter berdasarkan kategori. Kosong = semua kategori.
     */
    public function scopeKategori(Builder $query, ?string $kategori): Builder
    {
        return $query->when($kategori, fn (Builder $query, string $kategori) => $query->where('kategori', $kategori));
    }

    /**
     * Pencarian berdasarkan keterangan atau kategori. Kosong = semua data.
     */
    public function scopeCari(Builder $query, ?string $kata): Builder
    {
        return $query->when($kata, function (Builder $query, string $kata) {
            $query->where(function (Builder $query) use ($kata) {
                $query->where('keterangan', 'like', "%{$kata}%")
                    ->orWhere('kategori', 'like', "%{$kata}%");
            });
        });
    }

    /**
     * Filter satu bulan. Format periode YYYY-MM, contoh 2026-10. Kosong = semua bulan.
     */
    public function scopePadaPeriode(Builder $query, ?string $periode): Builder
    {
        return $query->when($periode, function (Builder $query, string $periode) {
            $awal  = Carbon::createFromFormat('!Y-m', $periode)->startOfMonth();
            $akhir = $awal->copy()->endOfMonth();

            $query->whereBetween('tanggal', [$awal, $akhir]);
        });
    }
}
