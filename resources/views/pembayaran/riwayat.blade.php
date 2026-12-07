@php
    use Carbon\Carbon;

    // "2026-12" menjadi "Desember 2026". Kalau formatnya tak terduga, tampilkan apa adanya.
    $namaPeriode = function ($nilai) {
        try {
            return Carbon::parse($nilai . '-01')->locale('id')->translatedFormat('F Y');
        } catch (\Throwable $e) {
            return $nilai;
        }
    };

    $labelMetode = ['tunai' => 'Tunai', 'transfer_manual' => 'Transfer manual'] + config('payment.metode');
@endphp

<x-app-layout>
    <div class="mx-auto max-w-4xl space-y-6">

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-800">Riwayat Pembayaran</h1>
                <p class="mt-1 text-sm text-slate-500">Semua pembayaran iuran yang pernah kamu lakukan.</p>
            </div>
            <a href="{{ route('pembayaran.saya') }}"
               class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                &larr; Tagihan Iuran
            </a>
        </div>

        @if (! $resident)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                Akunmu belum terhubung dengan data warga. Hubungi bendahara.
            </div>
        @else
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="flex items-center justify-between border-b border-slate-200 px-5 py-4">
                    <h2 class="font-semibold text-slate-800">Daftar pembayaran</h2>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                        {{ $riwayat->total() }} transaksi
                    </span>
                </div>

                @if ($riwayat->isEmpty())
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                        </div>
                        <p class="mt-4 font-semibold text-slate-800">Belum ada riwayat pembayaran</p>
                        <p class="mt-1 text-sm text-slate-500">Pembayaran yang kamu lakukan akan muncul di sini.</p>
                        <a href="{{ route('pembayaran.saya') }}"
                           class="mt-5 inline-flex rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                            Lihat tagihan iuran
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-5 py-3 font-semibold">Iuran</th>
                                    <th class="px-5 py-3 text-right font-semibold">Jumlah</th>
                                    <th class="px-5 py-3 font-semibold">Status</th>
                                    <th class="px-5 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($riwayat as $p)
                                    @php
                                        $bisaLanjutBayar = $p->status === 'pending'
                                            && array_key_exists($p->metode, config('payment.metode'));
                                    @endphp
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-5 py-4">
                                            <p class="font-medium text-slate-800">{{ $p->contributionType->nama }}</p>
                                            <p class="mt-0.5 text-xs text-slate-500">
                                                {{ $namaPeriode($p->periode) }} &middot; {{ $labelMetode[$p->metode] ?? $p->metode }}
                                            </p>
                                        </td>
                                        <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-slate-700">
                                            Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                                        </td>
                                        <td class="px-5 py-4">@include('pembayaran._status', ['payment' => $p])</td>
                                        <td class="whitespace-nowrap px-5 py-4 text-right">
                                            @if ($bisaLanjutBayar)
                                                <a href="{{ route('pembayaran.online.bayar', $p) }}"
                                                   class="mr-2 inline-flex rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white shadow-sm hover:bg-blue-700">Lanjut bayar</a>
                                            @endif
                                            <a href="{{ route('pembayaran.show', $p) }}"
                                               class="inline-flex rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Detail</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($riwayat->hasPages())
                        <div class="border-t border-slate-200 px-5 py-4">{{ $riwayat->links() }}</div>
                    @endif
                @endif
            </section>
        @endif
    </div>
</x-app-layout>
