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
    $warna = match ($payment->status) {
        'lunas' => 'bg-green-100 text-green-800',
        'pending', 'menunggu_verifikasi' => 'bg-yellow-100 text-yellow-800',
        'ditolak', 'dibatalkan', 'gagal', 'kedaluwarsa' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',
    };
@endphp
<span class="inline-block px-2 py-1 rounded text-xs {{ $warna }}">{{ $teks }}</span>