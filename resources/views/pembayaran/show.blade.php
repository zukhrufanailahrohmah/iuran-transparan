@php
    use Carbon\Carbon;

    $adalahBendahara = auth()->user()->peran === 'bendahara';
    $s = $payment->status;

    try {
        $namaPeriode = Carbon::parse($payment->periode . '-01')->locale('id')->translatedFormat('F Y');
    } catch (\Throwable $e) {
        $namaPeriode = $payment->periode;
    }

    $labelMetode = ['tunai' => 'Tunai', 'transfer_manual' => 'Transfer manual'] + config('payment.metode');

    // Tiga tahap perjalanan sebuah pembayaran.
    $tahapBayar = match (true) {
        $s === 'pending' => 'sedang',
        in_array($s, ['menunggu_verifikasi', 'lunas', 'ditolak']) => 'selesai',
        default => 'gagal', // gagal, kedaluwarsa, dibatalkan
    };
    $tahapVerifikasi = match ($s) {
        'lunas' => 'selesai',
        'menunggu_verifikasi' => 'sedang',
        'ditolak' => 'gagal',
        default => 'menunggu',
    };
    $langkah = [
        ['judul' => 'Tagihan dibuat', 'state' => 'selesai'],
        ['judul' => 'Pembayaran', 'state' => $tahapBayar],
        ['judul' => 'Verifikasi bendahara', 'state' => $tahapVerifikasi],
    ];

    $ekstensiBukti = $payment->bukti_transfer ? strtolower(pathinfo($payment->bukti_transfer, PATHINFO_EXTENSION)) : null;
    $buktiGambar = in_array($ekstensiBukti, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true);

    $bisaLanjutBayar = ! $adalahBendahara && $s === 'pending' && array_key_exists($payment->metode, config('payment.metode'));
@endphp

<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <a href="{{ $adalahBendahara ? route('pembayaran.index') : route('pembayaran.riwayat') }}"
               class="text-sm font-medium text-slate-500 hover:text-blue-700">&larr; Kembali</a>
            <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                <h1 class="text-2xl font-bold tracking-tight text-slate-800">Detail Pembayaran #{{ $payment->id }}</h1>
                @include('pembayaran._status', ['payment' => $payment])
            </div>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        {{-- Jumlah dan perjalanan pembayaran --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-slate-500">Jumlah pembayaran</p>
            <p class="mt-1 text-3xl font-bold text-slate-800">Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ $payment->contributionType->nama }} &middot; {{ $namaPeriode }}</p>

            <ol class="mt-6 flex items-start">
                @foreach ($langkah as $i => $l)
                    @php
                        [$lingkaran, $teks] = match ($l['state']) {
                            'selesai'  => ['bg-emerald-500 text-white', 'text-slate-800'],
                            'sedang'   => ['bg-blue-600 text-white ring-4 ring-blue-100', 'text-slate-800'],
                            'gagal'    => ['bg-red-500 text-white', 'text-red-700'],
                            default    => ['bg-slate-200 text-slate-500', 'text-slate-400'],
                        };
                    @endphp
                    <li class="relative flex-1 text-center">
                        @if (! $loop->first)
                            <span class="absolute right-1/2 top-4 h-0.5 w-full {{ $langkah[$i - 1]['state'] === 'selesai' && $l['state'] !== 'menunggu' ? 'bg-emerald-500' : 'bg-slate-200' }}"></span>
                        @endif
                        <span class="relative z-10 mx-auto flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold {{ $lingkaran }}">
                            @if ($l['state'] === 'selesai')
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            @elseif ($l['state'] === 'gagal')
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            @else
                                {{ $i + 1 }}
                            @endif
                        </span>
                        <p class="mt-2 px-1 text-xs font-medium {{ $teks }}">{{ $l['judul'] }}</p>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Rincian --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-800">Rincian</h2>

            <dl class="mt-4 divide-y divide-slate-100 text-sm">
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Warga</dt>
                    <dd class="text-right font-medium text-slate-800">{{ $payment->resident->nama }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Iuran</dt>
                    <dd class="text-right font-medium text-slate-800">{{ $payment->contributionType->nama }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Periode</dt>
                    <dd class="text-right font-medium text-slate-800">{{ $namaPeriode }}</dd>
                </div>
                <div class="flex justify-between gap-4 py-3">
                    <dt class="text-slate-500">Metode</dt>
                    <dd class="text-right font-medium text-slate-800">{{ $labelMetode[$payment->metode] ?? $payment->metode }}</dd>
                </div>
                @if ($payment->order_id)
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Order ID</dt>
                        <dd class="text-right font-mono text-xs font-medium text-slate-800">{{ $payment->order_id }}</dd>
                    </div>
                @endif
                @if ($payment->dibayar_pada)
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Dibayar pada</dt>
                        <dd class="text-right font-medium text-slate-800">{{ $payment->dibayar_pada->format('d M Y H:i') }}</dd>
                    </div>
                @endif
                @if ($payment->diverifikasi_pada)
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Diverifikasi pada</dt>
                        <dd class="text-right font-medium text-slate-800">{{ $payment->diverifikasi_pada->format('d M Y H:i') }}</dd>
                    </div>
                @endif
                @if ($payment->catatan_verifikasi)
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Catatan bendahara</dt>
                        <dd class="max-w-xs text-right font-medium text-slate-800">{{ $payment->catatan_verifikasi }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        {{-- Bukti transfer --}}
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="font-semibold text-slate-800">Bukti pembayaran</h2>

            @if ($payment->bukti_transfer)
                @php $urlBukti = asset('storage/' . $payment->bukti_transfer); @endphp

                @if ($buktiGambar)
                    <a href="{{ $urlBukti }}" target="_blank" class="mt-4 block w-fit overflow-hidden rounded-xl border border-slate-200">
                        <img src="{{ $urlBukti }}" alt="Bukti pembayaran" class="max-h-64 w-auto object-contain">
                    </a>
                @endif

                <a href="{{ $urlBukti }}" target="_blank"
                   class="mt-4 inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Buka bukti di tab baru
                </a>
            @else
                <p class="mt-2 text-sm text-slate-500">Tidak ada bukti yang diunggah untuk pembayaran ini.</p>
            @endif
        </section>

        {{-- Aksi --}}
        <div class="flex flex-wrap gap-3">
            @if ($s === 'lunas' && Route::has('pembayaran.kuitansi'))
                <a href="{{ route('pembayaran.kuitansi', $payment) }}"
                   class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Unduh kuitansi</a>
            @endif

            @if ($bisaLanjutBayar)
                <a href="{{ route('pembayaran.online.bayar', $payment) }}"
                   class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Lanjut bayar</a>
            @endif

            <a href="{{ $adalahBendahara ? route('pembayaran.index') : route('pembayaran.saya') }}"
               class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                {{ $adalahBendahara ? 'Kembali ke Pembayaran' : 'Kembali ke Tagihan Iuran' }}
            </a>
        </div>
    </div>
</x-app-layout>
