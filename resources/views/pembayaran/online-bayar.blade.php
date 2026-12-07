@php
    use Carbon\Carbon;

    $pending = $payment->status === 'pending';
    $namaPeriode = Carbon::parse($payment->periode . '-01')->locale('id')->translatedFormat('F Y');
    $labelMetode = config('payment.metode')[$payment->metode] ?? $payment->metode;

    // Angka tetap per transaksi, dipakai untuk nomor VA dan kode bayar simulasi.
    $angka = sprintf('%010u', crc32((string) $payment->order_id));

    // Pilihan bank (Virtual Account). Prefix hanya untuk simulasi.
    $daftarBank = [
        'bca'     => ['nama' => 'BCA',     'warna' => '#0060AF', 'prefix' => '39108'],
        'bni'     => ['nama' => 'BNI',     'warna' => '#F15A23', 'prefix' => '8808'],
        'bri'     => ['nama' => 'BRI',     'warna' => '#00529C', 'prefix' => '26215'],
        'mandiri' => ['nama' => 'Mandiri', 'warna' => '#003D79', 'prefix' => '88608'],
        'permata' => ['nama' => 'Permata', 'warna' => '#00A651', 'prefix' => '8528'],
    ];

    // Pilihan e-wallet.
    $daftarEwallet = [
        'gopay'     => ['nama' => 'GoPay',     'warna' => '#00AED6'],
        'shopeepay' => ['nama' => 'ShopeePay', 'warna' => '#EE4D2D'],
        'dana'      => ['nama' => 'DANA',      'warna' => '#118EEA'],
        'ovo'       => ['nama' => 'OVO',       'warna' => '#4C2A86'],
        'linkaja'   => ['nama' => 'LinkAja',   'warna' => '#E82529'],
    ];

    $kodeBayar = substr($angka, 0, 8);
    $isiQr = 'IURANTRANSPARAN-SIMULASI|' . $payment->order_id . '|' . (int) $payment->jumlah;
    $rp = 'Rp ' . number_format($payment->jumlah, 0, ',', '.');
@endphp

<x-app-layout>
    <div class="mx-auto max-w-5xl space-y-6">

        <div>
            <a href="{{ route('pembayaran.saya') }}" class="text-sm font-medium text-slate-500 hover:text-blue-700">&larr; Kembali ke Tagihan Iuran</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-800">Pembayaran Online</h1>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Ringkasan tagihan --}}
            <aside class="lg:order-2">
                <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:sticky lg:top-24">
                    <div>
                        <p class="text-sm text-slate-500">Total pembayaran</p>
                        <p class="mt-1 text-3xl font-bold text-slate-800">{{ $rp }}</p>
                    </div>

                    <dl class="space-y-3 border-t border-slate-100 pt-4 text-sm">
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">Iuran</dt>
                            <dd class="text-right font-medium text-slate-800">{{ $payment->contributionType->nama }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">Periode</dt>
                            <dd class="font-medium text-slate-800">{{ $namaPeriode }}</dd>
                        </div>
                        <div class="flex justify-between gap-4">
                            <dt class="text-slate-500">Metode</dt>
                            <dd class="font-medium text-slate-800">{{ $labelMetode }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-4" x-data="{ ok: false }">
                            <dt class="text-slate-500">Order ID</dt>
                            <dd class="flex items-center gap-2 font-mono text-xs font-medium text-slate-800">
                                {{ $payment->order_id }}
                                <button type="button"
                                        @click="navigator.clipboard.writeText('{{ $payment->order_id }}'); ok = true; setTimeout(() => ok = false, 1500)"
                                        class="rounded-md border border-slate-200 px-1.5 py-0.5 font-sans text-[11px] text-slate-500 hover:bg-slate-50"
                                        x-text="ok ? 'Tersalin' : 'Salin'">Salin</button>
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-4">
                            <dt class="text-slate-500">Status</dt>
                            <dd>@include('pembayaran._status', ['payment' => $payment])</dd>
                        </div>
                    </dl>
                </div>
            </aside>

            {{-- Area pembayaran --}}
            <section class="space-y-6 lg:order-1 lg:col-span-2">

                @if ($pending)

                    @if ($simulasi)
                        <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                            <p><span class="font-semibold">Mode simulasi.</span> Nomor VA, kode bayar, dan QR di bawah hanya contoh, tidak bisa dipakai membayar sungguhan.</p>
                        </div>

                        {{-- ============ BANK (Virtual Account) ============ --}}
                        @if ($payment->metode === 'bank')
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" x-data="{ pilih: null }">
                                <h2 class="font-semibold text-slate-800">Pilih bank</h2>
                                <p class="mt-1 text-sm text-slate-500">Bayar lewat transfer Virtual Account dari bank pilihanmu.</p>

                                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                    @foreach ($daftarBank as $kode => $b)
                                        <button type="button" @click="pilih = '{{ $kode }}'"
                                                :class="pilih === '{{ $kode }}' ? 'border-blue-600 bg-blue-50 ring-2 ring-blue-600/20' : 'border-slate-200 hover:border-blue-300 hover:bg-slate-50'"
                                                class="flex items-center gap-3 rounded-xl border p-3 text-left">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-sm font-bold text-white" style="background: {{ $b['warna'] }}">{{ mb_substr($b['nama'], 0, 1) }}</span>
                                            <span class="text-sm font-semibold text-slate-800">{{ $b['nama'] }}</span>
                                        </button>
                                    @endforeach
                                </div>

                                @foreach ($daftarBank as $kode => $b)
                                    @php $va = $b['prefix'] . $angka; @endphp
                                    <div x-show="pilih === '{{ $kode }}'" x-cloak class="mt-5 space-y-4 rounded-xl bg-slate-50 p-5" x-data="{ ok: false }">
                                        <div>
                                            <p class="text-sm text-slate-500">Nomor Virtual Account {{ $b['nama'] }}</p>
                                            <div class="mt-1 flex flex-wrap items-center gap-3">
                                                <span class="font-mono text-2xl font-bold tracking-wider text-slate-800">{{ trim(chunk_split($va, 4, ' ')) }}</span>
                                                <button type="button"
                                                        @click="navigator.clipboard.writeText('{{ $va }}'); ok = true; setTimeout(() => ok = false, 1500)"
                                                        class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                                        x-text="ok ? 'Tersalin' : 'Salin nomor'">Salin nomor</button>
                                            </div>
                                            <p class="mt-1 text-sm text-slate-500">Jumlah yang harus dibayar: <span class="font-semibold text-slate-800">{{ $rp }}</span></p>
                                        </div>

                                        <div>
                                            <p class="text-sm font-semibold text-slate-700">Cara membayar</p>
                                            <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm text-slate-600">
                                                <li>Buka m-banking {{ $b['nama'] }} atau datang ke ATM.</li>
                                                <li>Pilih menu <span class="font-medium">Transfer</span> lalu <span class="font-medium">Virtual Account</span>.</li>
                                                <li>Masukkan nomor VA di atas dan pastikan nominalnya {{ $rp }}.</li>
                                                <li>Konfirmasi dan selesaikan pembayaran.</li>
                                            </ol>
                                        </div>
                                    </div>
                                @endforeach

                                <p x-show="pilih === null" class="mt-5 text-sm text-slate-400">Pilih salah satu bank untuk melihat nomor Virtual Account.</p>
                            </div>
                        @endif

                        {{-- ============ E-WALLET ============ --}}
                        @if ($payment->metode === 'ewallet')
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm" x-data="{ pilih: null }">
                                <h2 class="font-semibold text-slate-800">Pilih e-wallet</h2>
                                <p class="mt-1 text-sm text-slate-500">Bayar langsung dari saldo aplikasi pilihanmu.</p>

                                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3">
                                    @foreach ($daftarEwallet as $kode => $e)
                                        <button type="button" @click="pilih = '{{ $kode }}'"
                                                :class="pilih === '{{ $kode }}' ? 'border-blue-600 bg-blue-50 ring-2 ring-blue-600/20' : 'border-slate-200 hover:border-blue-300 hover:bg-slate-50'"
                                                class="flex items-center gap-3 rounded-xl border p-3 text-left">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-sm font-bold text-white" style="background: {{ $e['warna'] }}">{{ mb_substr($e['nama'], 0, 1) }}</span>
                                            <span class="text-sm font-semibold text-slate-800">{{ $e['nama'] }}</span>
                                        </button>
                                    @endforeach
                                </div>

                                @foreach ($daftarEwallet as $kode => $e)
                                    <div x-show="pilih === '{{ $kode }}'" x-cloak class="mt-5 space-y-4 rounded-xl bg-slate-50 p-5" x-data="{ ok: false }">
                                        <div>
                                            <p class="text-sm text-slate-500">Kode pembayaran {{ $e['nama'] }}</p>
                                            <div class="mt-1 flex flex-wrap items-center gap-3">
                                                <span class="font-mono text-2xl font-bold tracking-widest text-slate-800">{{ $kodeBayar }}</span>
                                                <button type="button"
                                                        @click="navigator.clipboard.writeText('{{ $kodeBayar }}'); ok = true; setTimeout(() => ok = false, 1500)"
                                                        class="rounded-lg border border-slate-300 bg-white px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50"
                                                        x-text="ok ? 'Tersalin' : 'Salin kode'">Salin kode</button>
                                            </div>
                                            <p class="mt-1 text-sm text-slate-500">Jumlah yang harus dibayar: <span class="font-semibold text-slate-800">{{ $rp }}</span></p>
                                        </div>

                                        <div>
                                            <p class="text-sm font-semibold text-slate-700">Cara membayar</p>
                                            <ol class="mt-2 list-decimal space-y-1 pl-5 text-sm text-slate-600">
                                                <li>Buka aplikasi {{ $e['nama'] }} di ponselmu.</li>
                                                <li>Pilih menu <span class="font-medium">Bayar</span> lalu masukkan kode pembayaran di atas.</li>
                                                <li>Periksa nominal {{ $rp }} dan masukkan PIN.</li>
                                                <li>Tunggu notifikasi pembayaran berhasil.</li>
                                            </ol>
                                        </div>
                                    </div>
                                @endforeach

                                <p x-show="pilih === null" class="mt-5 text-sm text-slate-400">Pilih salah satu e-wallet untuk melihat kode pembayaran.</p>
                            </div>
                        @endif

                        {{-- ============ QRIS ============ --}}
                        @if ($payment->metode === 'qris')
                            <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center shadow-sm">
                                <h2 class="font-semibold text-slate-800">Scan QRIS untuk membayar</h2>
                                <p class="mt-1 text-sm text-slate-500">Bisa dari GoPay, ShopeePay, DANA, OVO, LinkAja, atau m-banking apa pun.</p>

                                <div id="qris-box" class="mx-auto mt-5 flex h-60 w-60 items-center justify-center rounded-2xl bg-white p-3 ring-1 ring-slate-200"></div>

                                <p class="mt-4 text-2xl font-bold text-slate-800">{{ $rp }}</p>
                                <p class="mt-1 text-xs text-slate-400">QR ini contoh untuk simulasi dan tidak bisa dipindai untuk membayar sungguhan.</p>
                            </div>

                            <script src="https://cdn.jsdelivr.net/npm/qrcode-generator@1.4.4/qrcode.js"></script>
                            <script>
                                (function () {
                                    var kotak = document.getElementById('qris-box');
                                    if (!kotak) { return; }

                                    if (typeof qrcode !== 'function') {
                                        kotak.innerHTML = '<p class="px-4 text-sm text-slate-500">QR belum bisa dimuat. Periksa koneksi internet lalu muat ulang halaman.</p>';
                                        return;
                                    }

                                    var qr = qrcode(0, 'M');
                                    qr.addData(@js($isiQr));
                                    qr.make();

                                    var n = qr.getModuleCount();
                                    var tepi = 4;
                                    var ukuran = n + tepi * 2;
                                    var kotakHitam = '';

                                    for (var r = 0; r < n; r++) {
                                        for (var c = 0; c < n; c++) {
                                            if (qr.isDark(r, c)) {
                                                kotakHitam += '<rect x="' + (c + tepi) + '" y="' + (r + tepi) + '" width="1" height="1"/>';
                                            }
                                        }
                                    }

                                    kotak.innerHTML =
                                        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' + ukuran + ' ' + ukuran + '" shape-rendering="crispEdges" class="h-full w-full" role="img" aria-label="QR pembayaran">' +
                                        '<rect width="' + ukuran + '" height="' + ukuran + '" fill="#ffffff"/>' +
                                        '<g fill="#0f172a">' + kotakHitam + '</g></svg>';
                                })();
                            </script>
                        @endif

                        {{-- ============ Tombol simulasi hasil ============ --}}
                        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-6">
                            <h2 class="font-semibold text-slate-800">Simulasikan hasil pembayaran</h2>
                            <p class="mt-1 text-sm text-slate-500">Karena ini mode simulasi, pilih hasilnya sendiri untuk mencoba alur selanjutnya.</p>

                            <div class="mt-4 flex flex-wrap gap-3">
                                <form method="POST" action="{{ route('pembayaran.online.simulasi', $payment) }}">
                                    @csrf
                                    <input type="hidden" name="hasil" value="berhasil">
                                    <button type="submit" class="rounded-lg bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Pembayaran berhasil</button>
                                </form>
                                <form method="POST" action="{{ route('pembayaran.online.simulasi', $payment) }}">
                                    @csrf
                                    <input type="hidden" name="hasil" value="gagal">
                                    <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-100">Pembayaran gagal</button>
                                </form>
                            </div>
                        </div>

                    @else
                        {{-- ============ Mode Midtrans (Snap) ============ --}}
                        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                            <h2 class="font-semibold text-slate-800">Selesaikan pembayaran</h2>
                            <p class="mt-1 text-sm text-slate-500">Pilih bank, e-wallet, atau scan QRIS di jendela pembayaran yang akan terbuka.</p>

                            @if ($error)
                                <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ $error }}</div>
                            @elseif ($snapToken)
                                <button type="button" id="bayar-midtrans"
                                        class="mt-5 rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Bayar sekarang</button>
                                <script src="{{ $snapJs }}" data-client-key="{{ $clientKey }}"></script>
                                <script>
                                    document.getElementById('bayar-midtrans').addEventListener('click', function () {
                                        window.snap.pay(@js($snapToken), {
                                            onSuccess: function () { window.location.reload(); },
                                            onPending: function () { window.location.reload(); },
                                            onError:   function () { window.location.reload(); }
                                        });
                                    });
                                </script>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('pembayaran.online.cek', $payment) }}">
                            @csrf
                            <button type="submit" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Cek status pembayaran</button>
                        </form>
                    @endif

                @elseif ($payment->status === 'menunggu_verifikasi')
                    <div class="flex items-start gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
                        <svg class="h-8 w-8 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="font-semibold text-emerald-900">Pembayaran diterima</p>
                            <p class="mt-1 text-sm text-emerald-800">Pembayaranmu sedang menunggu verifikasi bendahara. Statusnya akan berubah jadi lunas setelah dicek.</p>
                            <a href="{{ route('pembayaran.riwayat') }}" class="mt-3 inline-block text-sm font-semibold text-emerald-900 hover:underline">Lihat riwayat pembayaran</a>
                        </div>
                    </div>

                @elseif ($payment->status === 'lunas')
                    <div class="flex items-start gap-4 rounded-2xl border border-emerald-200 bg-emerald-50 p-6">
                        <svg class="h-8 w-8 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="font-semibold text-emerald-900">Pembayaran lunas</p>
                            <p class="mt-1 text-sm text-emerald-800">Terima kasih, iuran ini sudah lunas.</p>
                        </div>
                    </div>

                @else
                    <div class="flex items-start gap-4 rounded-2xl border border-red-200 bg-red-50 p-6">
                        <svg class="h-8 w-8 shrink-0 text-red-500" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                        <div>
                            <p class="font-semibold text-red-900">Pembayaran tidak berhasil</p>
                            <p class="mt-1 text-sm text-red-800">Pembayaran ini gagal, dibatalkan, atau waktunya habis. Kamu bisa mencoba membayar lagi.</p>
                            <a href="{{ route('pembayaran.online.buat') }}"
                               class="mt-3 inline-block rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Coba bayar lagi</a>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
