@php
    $teks = match ($payment->status) {
        'lunas' => 'Lunas',
        'pending' => 'Menunggu pembayaran',
        'menunggu_verifikasi' => 'Sudah dibayar, menunggu verifikasi bendahara',
        'ditolak' => 'Ditolak' . ($payment->catatan_verifikasi ? ': ' . $payment->catatan_verifikasi : ''),
        'dibatalkan' => 'Dibatalkan' . ($payment->catatan_verifikasi ? ': ' . $payment->catatan_verifikasi : ''),
        'gagal' => 'Pembayaran gagal',
        'kedaluwarsa' => 'Waktu pembayaran habis',
        default => ucfirst(str_replace('_', ' ', $payment->status)),
    };
    [$warna, $titik] = match ($payment->status) {
        'lunas' => ['bg-emerald-50 text-emerald-700 ring-emerald-200', 'bg-emerald-500'],
        'pending', 'menunggu_verifikasi' => ['bg-amber-50 text-amber-700 ring-amber-200', 'bg-amber-500'],
        'ditolak', 'dibatalkan', 'gagal', 'kedaluwarsa' => ['bg-red-50 text-red-700 ring-red-200', 'bg-red-500'],
        default => ['bg-slate-100 text-slate-700 ring-slate-200', 'bg-slate-400'],
    };
@endphp
<span class="inline-flex items-start gap-1.5 rounded-lg px-2.5 py-1 text-xs font-medium leading-snug ring-1 ring-inset {{ $warna }}">
    <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full {{ $titik }}"></span>
    <span>{{ $teks }}</span>
</span>
