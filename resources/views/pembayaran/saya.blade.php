@php
    // Ringkasan dihitung dari data yang sudah dikirim controller.
    if ($resident) {
        $totalTagihan = $statusPerIuran->sum(fn ($b) => $b['iuran']->nominal);
        $totalLunas   = $statusPerIuran
            ->filter(fn ($b) => $b['payment'] && $b['payment']->status === 'lunas')
            ->sum(fn ($b) => $b['iuran']->nominal);
        $totalMenunggu = $statusPerIuran
            ->filter(fn ($b) => $b['payment'] && in_array($b['payment']->status, ['menunggu_verifikasi', 'pending']))
            ->sum(fn ($b) => $b['iuran']->nominal);
        $sisaBayar = max($totalTagihan - $totalLunas - $totalMenunggu, 0);
        $semuaLunas = $statusPerIuran->isNotEmpty() && $sisaBayar === 0 && $totalMenunggu === 0;

        $namaPeriode = \Carbon\Carbon::parse($periode . '-01')->locale('id')->translatedFormat('F Y');

        // Jadwal bayar cash yang sedang berjalan (kosong kalau tabelnya belum ada).
        $janjiCash = rescue(fn () => \App\Models\CashAppointment::where('resident_id', $resident->id)->aktif()->orderBy('tanggal')->first(), null, false);
    }
@endphp

<x-app-layout>
    <div class="mx-auto max-w-4xl space-y-6">

        {{-- Judul --}}
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-800">Tagihan Iuran</h1>
                <p class="mt-1 text-sm text-slate-500">Pantau iuran RT yang perlu kamu bayar bulan ini.</p>
            </div>
            @if ($resident)
                <span class="inline-flex items-center gap-2 rounded-full bg-blue-50 px-4 py-1.5 text-sm font-semibold text-blue-700 ring-1 ring-inset ring-blue-200">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    {{ $namaPeriode }}
                </span>
            @endif
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        @if (! $resident)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                Akunmu belum terhubung dengan data warga. Hubungi bendahara.
            </div>
        @else

            {{-- Ringkasan --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Total tagihan</p>
                    <p class="mt-2 text-2xl font-bold text-slate-800">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $statusPerIuran->count() }} jenis iuran</p>
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Sudah lunas</p>
                    <p class="mt-2 text-2xl font-bold text-emerald-600">Rp {{ number_format($totalLunas, 0, ',', '.') }}</p>
                    @if ($totalMenunggu > 0)
                        <p class="mt-1 text-xs text-amber-600">+ Rp {{ number_format($totalMenunggu, 0, ',', '.') }} menunggu verifikasi</p>
                    @else
                        <p class="mt-1 text-xs text-slate-400">Sudah diverifikasi bendahara</p>
                    @endif
                </div>
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm text-slate-500">Belum dibayar</p>
                    <p class="mt-2 text-2xl font-bold {{ $sisaBayar > 0 ? 'text-rose-600' : 'text-slate-800' }}">Rp {{ number_format($sisaBayar, 0, ',', '.') }}</p>
                    <p class="mt-1 text-xs text-slate-400">{{ $sisaBayar > 0 ? 'Yuk, selesaikan bulan ini' : 'Tidak ada tunggakan bulan ini' }}</p>
                </div>
            </div>

            @if ($semuaLunas)
                <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                    <svg class="h-6 w-6 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Semua iuran bulan ini sudah lunas. Terima kasih sudah membayar tepat waktu!
                </div>
            @endif

            {{-- Daftar iuran --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 class="font-semibold text-slate-800">Rincian iuran periode {{ $namaPeriode }}</h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Iuran</th>
                                <th class="px-5 py-3 text-right font-semibold">Nominal</th>
                                <th class="px-5 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($statusPerIuran as $baris)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-5 py-4 font-medium text-slate-800">{{ $baris['iuran']->nama }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-slate-700">
                                        Rp {{ number_format($baris['iuran']->nominal, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($baris['payment'])
                                            @include('pembayaran._status', ['payment' => $baris['payment']])
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700 ring-1 ring-inset ring-rose-200">
                                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                                Belum dibayar
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-10 text-center text-slate-500">Belum ada jenis iuran aktif.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Jadwal bayar cash yang sedang berjalan --}}
            @if ($janjiCash)
                <a href="{{ route('jadwal-tunai.create') }}"
                   class="flex items-center gap-4 rounded-2xl border border-blue-200 bg-blue-50 p-4 hover:bg-blue-100/60">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="font-semibold text-blue-950">
                            Jadwal bayar cash: {{ \Carbon\Carbon::parse($janjiCash->tanggal)->locale('id')->translatedFormat('l, j F Y') }}, pukul {{ str_replace(':', '.', $janjiCash->jam) }}
                        </p>
                        <p class="text-sm text-blue-800">
                            {{ $janjiCash->status === 'disetujui' ? 'Disetujui bendahara. Siapkan uang Rp ' . number_format($janjiCash->total, 0, ',', '.') . '.' : 'Menunggu persetujuan bendahara.' }}
                        </p>
                    </div>
                    <span class="text-sm font-semibold text-blue-700">Lihat</span>
                </a>
            @endif

            {{-- Aksi --}}
            <div class="flex flex-col gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-semibold text-slate-800">Mau bayar iuran?</p>
                    <p class="text-sm text-slate-500">Pilih cara pembayaran yang paling nyaman untukmu.</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('jadwal-tunai.create') }}"
                       class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                        Bayar cash
                    </a>
                    <a href="{{ route('pembayaran.online.buat') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-blue-600 bg-white px-4 py-2.5 text-sm font-semibold text-blue-600 hover:bg-blue-50">
                        Bayar online
                    </a>
                    <a href="{{ route('pembayaran.riwayat') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Lihat riwayat
                    </a>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
