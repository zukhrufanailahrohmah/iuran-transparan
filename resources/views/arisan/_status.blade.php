{{-- Badge status setoran arisan. Pemakaian: @include('arisan._status', ['payment' => $setoran]) --}}
@php
    $teks = match ($payment->status) {
        'lunas' => 'Lunas',
        'menunggu_verifikasi' => 'Menunggu verifikasi bendahara',
        'ditolak' => 'Ditolak' . ($payment->catatan_verifikasi ? ': ' . $payment->catatan_verifikasi : ''),
        'dibatalkan' => 'Dibatalkan' . ($payment->catatan_verifikasi ? ': ' . $payment->catatan_verifikasi : ''),
        default => ucfirst(str_replace('_', ' ', $payment->status)),
    };
    $warna = match ($payment->status) {
        'lunas' => 'bg-green-100 text-green-800',
        'menunggu_verifikasi' => 'bg-yellow-100 text-yellow-800',
        'ditolak', 'dibatalkan' => 'bg-red-100 text-red-800',
        default => 'bg-gray-100 text-gray-800',
    };
@endphp
<span class="inline-block px-2 py-1 rounded text-xs {{ $warna }}">{{ $teks }}</span>
