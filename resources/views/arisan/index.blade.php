<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold">Arisan Warga</h1>
            <a href="{{ route('arisan.create') }}" class="px-4 py-2 rounded bg-indigo-600 text-white">Buat putaran baru</a>
        </div>

        @if (session('success'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-lg bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Peserta arisan</p>
                <p class="text-2xl font-semibold">{{ $jumlahPeserta }}</p>
            </div>
            <div class="rounded-lg bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Sudah menang</p>
                <p class="text-2xl font-semibold">{{ $sudahMenang }}</p>
            </div>
            <div class="rounded-lg bg-white p-4 shadow-sm">
                <p class="text-sm text-gray-500">Sisa putaran</p>
                <p class="text-2xl font-semibold">{{ $sisaPutaran }}</p>
            </div>
        </div>

        <div class="rounded-lg bg-white p-4 shadow-sm overflow-x-auto">
            <h2 class="font-medium mb-3">Riwayat putaran</h2>
            <table class="w-full text-sm text-left">
                <thead class="border-b">
                    <tr>
                        <th class="py-2 pr-4">No.</th>
                        <th class="py-2 pr-4">Tanggal</th>
                        <th class="py-2 pr-4">Setoran</th>
                        <th class="py-2 pr-4">Sudah setor</th>
                        <th class="py-2 pr-4">Status</th>
                        <th class="py-2 pr-4">Pemenang</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($putaran as $p)
                        <tr class="border-b">
                            <td class="py-2 pr-4">{{ $p->nomor }}</td>
                            <td class="py-2 pr-4">{{ $p->tanggal->format('d M Y') }}</td>
                            <td class="py-2 pr-4">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                            <td class="py-2 pr-4">{{ $p->setoran_lunas_count }} dari {{ $jumlahPeserta }}</td>
                            <td class="py-2 pr-4">
                                <span class="inline-block px-2 py-1 rounded text-xs {{ $p->isSelesai() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $p->isSelesai() ? 'Selesai' : 'Berjalan' }}
                                </span>
                            </td>
                            <td class="py-2 pr-4">{{ $p->pemenang?->nama ?? '-' }}</td>
                            <td class="py-2"><a href="{{ route('arisan.show', $p) }}" class="text-indigo-600 underline">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-4 text-gray-500">Belum ada putaran arisan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $putaran->links() }}</div>
        </div>
    </div>
</x-app-layout>
