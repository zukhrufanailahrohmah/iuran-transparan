<x-app-layout>
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Tunggakan Iuran</h1>
            <p class="text-sm text-slate-500 mt-1">
                Dihitung otomatis: warga aktif yang sudah tinggal pada periode itu, dikurangi yang
                pembayarannya sudah berstatus lunas.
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

        <form method="GET" action="{{ route('tunggakan.index') }}"
              class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5 grid gap-4 sm:grid-cols-3 items-end">
            <div>
                <x-input-label for="periode" value="Periode" />
                <x-text-input id="periode" type="month" name="periode" class="mt-1 block w-full" :value="$periode" />
            </div>
            <div>
                <x-input-label for="jenis" value="Jenis iuran" />
                <select id="jenis" name="jenis" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">Semua jenis iuran</option>
                    @foreach ($jenisList as $j)
                        <option value="{{ $j->id }}" @selected($jenisId === $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <x-primary-button>Tampilkan</x-primary-button>
                <x-secondary-link-button :href="route('tunggakan.index')">Atur ulang</x-secondary-link-button>
            </div>
        </form>

        <div class="flex flex-wrap items-center gap-3">
            <x-link-button :href="route('tunggakan.pdf', array_filter(['periode' => $periode, 'jenis' => $jenisId]))">Unduh PDF</x-link-button>
            <x-secondary-link-button :href="route('laporan.bulanan', ['periode' => $periode])">Kembali ke laporan</x-secondary-link-button>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500">Jumlah penunggak ({{ $label }})</p>
                <p class="text-2xl font-bold text-slate-800 mt-1">{{ $jumlah }} warga</p>
            </div>
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                <p class="text-sm text-slate-500">Total tunggakan</p>
                <p class="text-2xl font-bold text-red-600 mt-1">Rp {{ number_format($total, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b bg-slate-50 text-slate-600">
                    <tr>
                        <th class="py-3 px-4">Warga</th>
                        <th class="py-3 px-4">Alamat</th>
                        <th class="py-3 px-4">Nomor HP</th>
                        <th class="py-3 px-4">Iuran belum lunas</th>
                        <th class="py-3 px-4 text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($penunggak as $baris)
                        <tr class="border-b align-top">
                            <td class="py-3 px-4 font-medium">{{ $baris['resident']->nama }}</td>
                            <td class="py-3 px-4">{{ $baris['resident']->alamat }}</td>
                            <td class="py-3 px-4 whitespace-nowrap">{{ $baris['resident']->no_hp }}</td>
                            <td class="py-3 px-4">
                                @foreach ($baris['iuran'] as $iuran)
                                    <span class="inline-flex items-center rounded-full bg-amber-100 text-amber-800 px-2.5 py-0.5 text-xs font-medium mr-1 mb-1">
                                        {{ $iuran->nama }}
                                    </span>
                                @endforeach
                            </td>
                            <td class="py-3 px-4 text-right whitespace-nowrap">Rp {{ number_format($baris['total'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-slate-500">
                                Tidak ada tunggakan pada periode {{ $label }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
