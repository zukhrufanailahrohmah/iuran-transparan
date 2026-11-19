<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 space-y-8">
        <h1 class="text-xl font-semibold">Iuran Saya</h1>

        @if (session('success'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        @if (! $resident)
            <div class="p-3 rounded bg-yellow-100 text-yellow-800">
                Akunmu belum terhubung dengan data warga. Hubungi bendahara.
            </div>
        @else
            <section>
                <h2 class="font-medium mb-2">Iuran periode {{ $periode }}</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b">
                            <tr>
                                <th class="py-2 pr-4">Iuran</th>
                                <th class="py-2 pr-4">Nominal</th>
                                <th class="py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($statusPerIuran as $baris)
                                <tr class="border-b">
                                    <td class="py-2 pr-4">{{ $baris['iuran']->nama }}</td>
                                    <td class="py-2 pr-4">Rp {{ number_format($baris['iuran']->nominal, 0, ',', '.') }}</td>
                                    <td class="py-2">
                                        @if ($baris['payment'])
                                            @include('pembayaran._status', ['payment' => $baris['payment']])
                                        @else
                                            <span class="inline-block px-2 py-1 rounded text-xs bg-gray-100 text-gray-800">Belum dibayar</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-4 text-gray-500">Belum ada jenis iuran aktif.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <a href="{{ route('pembayaran.create-transfer') }}" class="inline-block mt-3 px-4 py-2 rounded bg-indigo-600 text-white">Bayar lewat transfer</a>
                <a href="{{ route('pembayaran.online.buat') }}" class="inline-block mt-3 ml-2 px-4 py-2 rounded border border-indigo-600 text-indigo-600">Bayar online</a>
            </section>

            <section>
                <h2 class="font-medium mb-2">Riwayat pembayaran</h2>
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
                <div class="mt-4">{{ $riwayat->links() }}</div>
            </section>
        @endif
    </div>
</x-app-layout>