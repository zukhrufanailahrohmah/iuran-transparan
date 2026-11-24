<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 space-y-6">
        <h1 class="text-xl font-semibold">Riwayat Pembayaran</h1>

        @if (! $resident)
            <div class="p-3 rounded bg-yellow-100 text-yellow-800">
                Akunmu belum terhubung dengan data warga. Hubungi bendahara.
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="border-b">
                        <tr>
                            <th class="py-2 pr-4">Iuran</th>
                            <th class="py-2 pr-4">Periode</th>
                            <th class="py-2 pr-4">Jumlah</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayat as $p)
                            <tr class="border-b">
                                <td class="py-2 pr-4">{{ $p->contributionType->nama }}</td>
                                <td class="py-2 pr-4">{{ $p->periode }}</td>
                                <td class="py-2 pr-4">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                                <td class="py-2 pr-4">@include('pembayaran._status', ['payment' => $p])</td>
                                <td class="py-2"><a href="{{ route('pembayaran.show', $p) }}" class="text-indigo-600 underline">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-gray-500">Belum ada riwayat pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div>{{ $riwayat->links() }}</div>
        @endif

        <a href="{{ route('pembayaran.saya') }}" class="inline-block text-indigo-600 underline">Kembali ke Tagihan Iuran</a>
    </div>
</x-app-layout>