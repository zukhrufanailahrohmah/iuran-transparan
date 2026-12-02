<x-app-layout>
    @php
        $bendahara = auth()->user()->peran === 'bendahara';
        $rp = fn ($angka) => 'Rp ' . number_format($angka, 0, ',', '.');
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-800">Laporan Bulanan</h1>
                <p class="text-sm text-slate-500 mt-1">Periode {{ $laporan['label'] }}</p>
            </div>

            <form method="GET" action="{{ route('laporan.bulanan') }}" class="flex items-end gap-2">
                <div>
                    <x-input-label for="periode" value="Bulan" />
                    <x-text-input id="periode" type="month" name="periode" class="mt-1 block" :value="$laporan['periode']" />
                </div>
                <x-primary-button>Tampilkan</x-primary-button>
            </form>
        </div>

        @if ($errors->any())
            <div class="rounded-md bg-red-50 p-4 text-sm text-red-800" role="alert">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500">Saldo awal</p>
                <p class="text-xl font-bold text-slate-800 mt-1">{{ $rp($laporan['saldo_awal']) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500">Pemasukan</p>
                <p class="text-xl font-bold text-emerald-600 mt-1">{{ $rp($laporan['pemasukan']) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500">Pengeluaran</p>
                <p class="text-xl font-bold text-red-600 mt-1">{{ $rp($laporan['pengeluaran']) }}</p>
            </div>
            <div class="bg-blue-900 text-white rounded-2xl shadow-sm p-5">
                <p class="text-sm text-blue-100">Saldo akhir</p>
                <p class="text-xl font-bold mt-1">{{ $rp($laporan['saldo_akhir']) }}</p>
            </div>
        </div>

        <p class="text-xs text-slate-500">
            Rumus: saldo akhir = saldo awal + pemasukan - pengeluaran. Hanya pembayaran berstatus lunas
            dan pengeluaran berstatus aktif yang dihitung.
        </p>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h2 class="font-semibold text-slate-800 mb-3">Pemasukan per jenis iuran</h2>
                <table class="w-full text-sm">
                    <tbody>
                        @forelse ($laporan['pemasukan_per_jenis'] as $nama => $jumlah)
                            <tr class="border-b"><td class="py-2">{{ $nama }}</td><td class="py-2 text-right">{{ $rp($jumlah) }}</td></tr>
                        @empty
                            <tr><td class="py-3 text-slate-500">Belum ada pemasukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h2 class="font-semibold text-slate-800 mb-3">Pemasukan per metode</h2>
                <table class="w-full text-sm">
                    <tbody>
                        @forelse ($laporan['pemasukan_per_metode'] as $metode => $jumlah)
                            <tr class="border-b"><td class="py-2">{{ $metode }}</td><td class="py-2 text-right">{{ $rp($jumlah) }}</td></tr>
                        @empty
                            <tr><td class="py-3 text-slate-500">Belum ada pemasukan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <h2 class="font-semibold text-slate-800 mb-3">Pengeluaran per kategori</h2>
                <table class="w-full text-sm">
                    <tbody>
                        @forelse ($laporan['pengeluaran_per_kategori'] as $kategori => $jumlah)
                            <tr class="border-b"><td class="py-2">{{ $kategori }}</td><td class="py-2 text-right">{{ $rp($jumlah) }}</td></tr>
                        @empty
                            <tr><td class="py-3 text-slate-500">Belum ada pengeluaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h2 class="font-semibold text-slate-800">Penunggak periode {{ $laporan['label'] }}</h2>
            <p class="text-sm text-slate-500 mt-1">
                {{ $laporan['jumlah_penunggak'] }} warga, total tunggakan {{ $rp($laporan['total_tunggakan']) }}.
            </p>

            @if ($bendahara)
                <div class="overflow-x-auto mt-4">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b bg-slate-50 text-slate-600">
                            <tr>
                                <th class="py-2 px-3">Warga</th>
                                <th class="py-2 px-3">Iuran belum lunas</th>
                                <th class="py-2 px-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($laporan['penunggak'] as $baris)
                                <tr class="border-b">
                                    <td class="py-2 px-3">{{ $baris['resident']->nama }}</td>
                                    <td class="py-2 px-3">{{ $baris['iuran']->pluck('nama')->join(', ') }}</td>
                                    <td class="py-2 px-3 text-right">{{ $rp($baris['total']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-4 text-center text-slate-500">Tidak ada tunggakan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <x-link-button :href="route('laporan.bulanan.pdf', ['periode' => $laporan['periode']])">Unduh PDF</x-link-button>
            @if ($bendahara)
                <x-secondary-link-button :href="route('tunggakan.index', ['periode' => $laporan['periode']])">Lihat detail tunggakan</x-secondary-link-button>
                <x-secondary-link-button :href="route('riwayat.index', ['periode' => $laporan['periode']])">Lihat riwayat transaksi bulan ini</x-secondary-link-button>
            @else
                <x-secondary-link-button :href="route('pengeluaran.kas-rt', ['periode' => $laporan['periode']])">Lihat rincian pengeluaran</x-secondary-link-button>
            @endif
        </div>
    </div>
</x-app-layout>
