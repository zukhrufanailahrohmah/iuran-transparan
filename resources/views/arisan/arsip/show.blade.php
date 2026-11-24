<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold">Arsip: {{ $periode->nama }}</h1>
            <div class="flex gap-2">
                <a href="{{ route('arisan.arsip.pdf', $periode) }}" class="px-4 py-2 rounded bg-indigo-600 text-white">Unduh dokumen PDF</a>
                <a href="{{ route('arisan.arsip.index') }}" class="px-4 py-2 rounded border">Kembali</a>
            </div>
        </div>

        @include('arisan._tabs')

        <dl class="grid grid-cols-3 gap-y-2 text-sm rounded-lg bg-white p-4 shadow-sm">
            <dt class="text-gray-500">Masa berlaku</dt>
            <dd class="col-span-2">{{ $periode->tanggal_mulai->format('d M Y') }} &ndash; {{ $periode->tanggal_selesai->format('d M Y') }}</dd>

            <dt class="text-gray-500">Ditutup pada</dt>
            <dd class="col-span-2">{{ $periode->ditutup_pada?->format('d M Y H:i') ?? '-' }}</dd>

            <dt class="text-gray-500">Peserta</dt>
            <dd class="col-span-2">{{ $peserta->count() }} orang</dd>

            <dt class="text-gray-500">Putaran</dt>
            <dd class="col-span-2">{{ $putaran->count() }} putaran, {{ $jumlahPemenang }} sudah diundi</dd>

            <dt class="text-gray-500">Total setoran lunas</dt>
            <dd class="col-span-2">Rp {{ number_format($totalSetoran, 0, ',', '.') }}</dd>
        </dl>

        <div class="rounded-lg bg-white p-4 shadow-sm overflow-x-auto">
            <h2 class="font-medium mb-3">Putaran dan pemenang</h2>
            <table class="w-full text-sm text-left">
                <thead class="border-b">
                    <tr>
                        <th class="py-2 pr-4">No.</th>
                        <th class="py-2 pr-4">Tanggal</th>
                        <th class="py-2 pr-4">Setoran lunas</th>
                        <th class="py-2 pr-4">Terkumpul</th>
                        <th class="py-2 pr-4">Pemenang</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($putaran as $r)
                        <tr class="border-b">
                            <td class="py-2 pr-4">{{ $r->nomor }}</td>
                            <td class="py-2 pr-4">{{ $r->tanggal->format('d M Y') }}</td>
                            <td class="py-2 pr-4">{{ $r->setoran_lunas_count }} dari {{ $peserta->count() }}</td>
                            <td class="py-2 pr-4">Rp {{ number_format((int) $r->total_setoran, 0, ',', '.') }}</td>
                            <td class="py-2 pr-4">{{ $r->pemenang?->nama ?? 'Tanpa undian' }}</td>
                            <td class="py-2"><a href="{{ route('arisan.show', $r) }}" class="text-indigo-600 underline">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-gray-500">Tidak ada putaran pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="rounded-lg bg-white p-4 shadow-sm">
            <h2 class="font-medium mb-2">Daftar peserta</h2>
            <ul class="text-sm space-y-1">
                @forelse ($peserta as $d)
                    <li>
                        {{ $d->resident->nama }}
                        @if ($menangDi->has($d->resident_id))
                            <span class="ml-1 inline-block px-2 py-0.5 rounded text-xs bg-green-100 text-green-800">menang putaran #{{ $menangDi[$d->resident_id] }}</span>
                        @endif
                    </li>
                @empty
                    <li class="text-gray-500">Tidak ada peserta.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>
