@php
    use Carbon\Carbon;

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
    <div class="mx-auto max-w-6xl space-y-6">

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-800">Antrian Verifikasi Pembayaran</h1>
                <p class="mt-1 text-sm text-slate-500">Periksa pembayaran warga, lalu setujui atau tolak dengan alasan.</p>
            </div>
            <span class="rounded-full bg-amber-50 px-4 py-1.5 text-sm font-semibold text-amber-700 ring-1 ring-inset ring-amber-200">
                {{ $payments->total() }} menunggu
            </span>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        {{-- Pesan kesalahan validasi (misalnya alasan penolakan terlalu pendek) --}}
        @if ($errors->any())
            <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800" role="alert">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                <div>
                    <p class="font-semibold">Penolakan belum tersimpan.</p>
                    <p>{{ $errors->first() }}</p>
                </div>
            </div>
        @endif

        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            @if ($payments->isEmpty())
                <div class="px-6 py-14 text-center">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <p class="mt-4 font-semibold text-slate-800">Antrian kosong</p>
                    <p class="mt-1 text-sm text-slate-500">Tidak ada pembayaran yang menunggu verifikasi.</p>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Warga</th>
                                <th class="px-5 py-3 font-semibold">Iuran</th>
                                <th class="px-5 py-3 text-right font-semibold">Jumlah</th>
                                <th class="px-5 py-3 font-semibold">Metode</th>
                                <th class="px-5 py-3 font-semibold">Bukti</th>
                                <th class="px-5 py-3 font-semibold">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($payments as $p)
                                @php
                                    // Kesalahan validasi hanya ditampilkan pada baris yang baru saja dikirim.
                                    $barisIni = (string) old('payment_id') === (string) $p->id;
                                @endphp
                                <tr class="align-top hover:bg-slate-50/70" x-data="{ tolak: {{ $barisIni && $errors->has('catatan_verifikasi') ? 'true' : 'false' }} }">
                                    <td class="px-5 py-4 font-medium text-slate-800">{{ $p->resident->nama }}</td>
                                    <td class="px-5 py-4">
                                        <p class="font-medium text-slate-800">{{ $p->contributionType->nama }}</p>
                                        <p class="mt-0.5 text-xs text-slate-500">{{ $namaPeriode($p->periode) }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-semibold text-slate-700">
                                        Rp {{ number_format($p->jumlah, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-4 text-slate-600">{{ $labelMetode[$p->metode] ?? $p->metode }}</td>
                                    <td class="px-5 py-4">
                                        @if ($p->bukti_transfer)
                                            <a href="{{ asset('storage/' . $p->bukti_transfer) }}" target="_blank"
                                               class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Lihat bukti</a>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                    <td class="min-w-[260px] px-5 py-4">
                                        <div class="flex flex-wrap gap-2">
                                            <form method="POST" action="{{ route('pembayaran.setujui', $p) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700">Setujui</button>
                                            </form>

                                            <button type="button" @click="tolak = !tolak"
                                                    class="rounded-lg border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">Tolak</button>
                                        </div>

                                        {{-- Form penolakan: muncul setelah tombol Tolak ditekan --}}
                                        <form method="POST" action="{{ route('pembayaran.tolak', $p) }}" x-show="tolak" x-cloak class="mt-3 space-y-2">
                                            @csrf
                                            <input type="hidden" name="payment_id" value="{{ $p->id }}">

                                            <label for="alasan-{{ $p->id }}" class="block text-xs font-medium text-slate-600">Alasan penolakan (minimal 5 karakter)</label>
                                            <input id="alasan-{{ $p->id }}" type="text" name="catatan_verifikasi"
                                                   value="{{ $barisIni ? old('catatan_verifikasi') : '' }}"
                                                   required minlength="5" maxlength="255"
                                                   placeholder="Contoh: bukti transfer tidak terbaca"
                                                   class="w-full rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500 {{ $barisIni && $errors->has('catatan_verifikasi') ? 'border-red-400' : '' }}">

                                            @if ($barisIni)
                                                @error('catatan_verifikasi')
                                                    <p class="text-xs text-red-600">{{ $message }}</p>
                                                @enderror
                                            @endif

                                            <button type="submit"
                                                    class="rounded-lg bg-red-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-red-700">Kirim penolakan</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($payments->hasPages())
                    <div class="border-t border-slate-200 px-5 py-4">{{ $payments->links() }}</div>
                @endif
            @endif
        </section>
    </div>
</x-app-layout>
