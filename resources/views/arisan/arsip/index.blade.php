<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">
        <h1 class="text-xl font-semibold">Arsip Arisan</h1>

        @include('arisan._tabs')

        <p class="text-sm text-gray-600">
            Periode arisan yang sudah ditutup tersimpan di sini lengkap dengan putaran, pemenang, dan setorannya.
        </p>

        <div class="rounded-lg bg-white p-4 shadow-sm overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b">
                    <tr>
                        <th class="py-2 pr-4">Periode</th>
                        <th class="py-2 pr-4">Masa berlaku</th>
                        <th class="py-2 pr-4">Peserta</th>
                        <th class="py-2 pr-4">Putaran</th>
                        <th class="py-2"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($periode as $p)
                        <tr class="border-b">
                            <td class="py-2 pr-4 font-medium">{{ $p->nama }}</td>
                            <td class="py-2 pr-4">{{ $p->tanggal_mulai->format('d M Y') }} &ndash; {{ $p->tanggal_selesai->format('d M Y') }}</td>
                            <td class="py-2 pr-4">{{ $p->peserta_count }}</td>
                            <td class="py-2 pr-4">{{ $p->rounds_count }}</td>
                            <td class="py-2 whitespace-nowrap">
                                <a href="{{ route('arisan.arsip.show', $p) }}" class="text-indigo-600 underline">Lihat</a>
                                &middot;
                                <a href="{{ route('arisan.arsip.pdf', $p) }}" class="text-indigo-600 underline">Unduh PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-4 text-gray-500">Belum ada periode yang diarsipkan.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="mt-4">{{ $periode->links() }}</div>
        </div>
    </div>
</x-app-layout>
