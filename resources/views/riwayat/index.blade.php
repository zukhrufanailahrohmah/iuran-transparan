<x-app-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Riwayat Transaksi</h1>
            <p class="text-sm text-slate-500 mt-1">
                Uang masuk (pembayaran lunas) dan uang keluar (pengeluaran aktif) dalam satu daftar.
            </p>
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

        <form method="GET" action="{{ route('riwayat.index') }}"
              class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-4 items-end">
            <div>
                <x-input-label for="q" value="Cari" />
                <x-text-input id="q" type="text" name="q" class="mt-1 block w-full" :value="request('q')" placeholder="Nama, iuran, atau keterangan" />
            </div>
            <div>
                <x-input-label for="tipe" value="Jenis transaksi" />
                <select id="tipe" name="tipe" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">Semua</option>
                    <option value="masuk" @selected(request('tipe') === 'masuk')>Uang masuk</option>
                    <option value="keluar" @selected(request('tipe') === 'keluar')>Uang keluar</option>
                </select>
            </div>
            <div>
                <x-input-label for="periode" value="Bulan" />
                <x-text-input id="periode" type="month" name="periode" class="mt-1 block w-full" :value="request('periode')" />
            </div>
            <div class="flex flex-wrap gap-2">
                <x-primary-button>Terapkan</x-primary-button>
                <x-secondary-link-button :href="route('riwayat.index')">Atur ulang</x-secondary-link-button>
            </div>
        </form>

        <div class="flex flex-wrap items-center gap-3">
            <x-secondary-link-button :href="route('laporan.bulanan', array_filter(['periode' => request('periode')]))">Kembali ke laporan</x-secondary-link-button>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500">Total uang masuk</p>
                <p class="text-xl font-bold text-emerald-600 mt-1">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500">Total uang keluar</p>
                <p class="text-xl font-bold text-red-600 mt-1">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500">Selisih (sesuai filter)</p>
                <p class="text-xl font-bold text-slate-800 mt-1">Rp {{ number_format($totalMasuk - $totalKeluar, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b bg-slate-50 text-slate-600">
                    <tr>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Jenis</th>
                        <th class="py-3 px-4">Uraian</th>
                        <th class="py-3 px-4">Metode / Kategori</th>
                        <th class="py-3 px-4 text-right">Jumlah</th>
                        <th class="py-3 px-4">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayat as $r)
                        <tr class="border-b align-top">
                            <td class="py-3 px-4 whitespace-nowrap">{{ $r['tanggal']->format('d/m/Y') }}</td>
                            <td class="py-3 px-4">
                                @if ($r['tipe'] === 'masuk')
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-green-100 text-green-800">Masuk</span>
                                @else
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-red-100 text-red-800">Keluar</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">{{ $r['uraian'] }}</td>
                            <td class="py-3 px-4">{{ $r['kategori'] }}</td>
                            <td class="py-3 px-4 text-right whitespace-nowrap font-medium {{ $r['tipe'] === 'masuk' ? 'text-emerald-700' : 'text-red-700' }}">
                                {{ $r['tipe'] === 'masuk' ? '+' : '-' }} Rp {{ number_format($r['jumlah'], 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4"><x-small-link-button :href="$r['url']">Lihat</x-small-link-button></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">Belum ada transaksi yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $riwayat->links() }}</div>
    </div>
</x-app-layout>
