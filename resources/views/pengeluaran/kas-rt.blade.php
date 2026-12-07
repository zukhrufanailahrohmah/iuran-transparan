<x-app-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Kas RT: Pengeluaran</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar pengeluaran RT beserta nota, terbuka untuk semua warga.</p>
            <a href="{{ route('laporan.bulanan') }}" class="inline-block mt-2 text-sm font-medium text-blue-600 hover:text-blue-800 hover:underline">Lihat laporan bulanan</a>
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

        <form method="GET" action="{{ route('pengeluaran.kas-rt') }}"
              class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 grid gap-4 sm:grid-cols-3 items-end">
            <div>
                <x-input-label for="periode" value="Bulan" />
                <x-text-input id="periode" type="month" name="periode" class="mt-1 block w-full" :value="request('periode')" />
            </div>
            <div>
                <x-input-label for="kategori" value="Kategori" />
                <select id="kategori" name="kategori" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Expense::KATEGORI as $k)
                        <option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <x-primary-button>Terapkan</x-primary-button>
                <a href="{{ route('pengeluaran.kas-rt') }}" class="inline-flex items-center px-4 py-2 text-sm text-gray-600 underline">Atur ulang</a>
            </div>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <p class="text-sm text-slate-500">Total pengeluaran (sesuai filter)</p>
            <p class="text-2xl font-bold text-slate-800 mt-1">Rp {{ number_format($total, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b bg-slate-50 text-slate-600">
                    <tr>
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Kategori</th>
                        <th class="py-3 px-4">Keterangan</th>
                        <th class="py-3 px-4 text-right">Jumlah</th>
                        <th class="py-3 px-4">Nota</th>
                        <th class="py-3 px-4">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($expenses as $e)
                        <tr class="border-b align-top">
                            <td class="py-3 px-4 whitespace-nowrap">{{ $e->tanggal->format('d/m/Y') }}</td>
                            <td class="py-3 px-4">{{ $e->kategori }}</td>
                            <td class="py-3 px-4">{{ $e->keterangan }}</td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">{{ $e->jumlah_rupiah }}</td>
                            <td class="py-3 px-4">
                                @if ($e->nota)
                                    <a href="{{ asset('storage/'.$e->nota) }}" target="_blank" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-3 px-4"><a href="{{ route('pengeluaran.show', $e) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Detail</a></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-slate-500">Belum ada pengeluaran yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>{{ $expenses->links() }}</div>
    </div>
</x-app-layout>
