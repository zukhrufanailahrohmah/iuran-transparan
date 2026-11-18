<x-app-layout>
    <div class="max-w-5xl mx-auto p-6">
        <h1 class="text-xl font-semibold mb-4">Antrian Verifikasi Pembayaran</h1>

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b">
                    <tr>
                        <th class="py-2 pr-4">Warga</th>
                        <th class="py-2 pr-4">Iuran</th>
                        <th class="py-2 pr-4">Periode</th>
                        <th class="py-2 pr-4">Jumlah</th>
                        <th class="py-2 pr-4">Metode</th>
                        <th class="py-2 pr-4">Bukti</th>
                        <th class="py-2">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($payments as $p)
                        <tr class="border-b align-top">
                            <td class="py-2 pr-4">{{ $p->resident->nama }}</td>
                            <td class="py-2 pr-4">{{ $p->contributionType->nama }}</td>
                            <td class="py-2 pr-4">{{ $p->periode }}</td>
                            <td class="py-2 pr-4">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                            <td class="py-2 pr-4">{{ $p->metode }}</td>
                            <td class="py-2 pr-4">
                                @if ($p->bukti_transfer)
                                    <a href="{{ asset('storage/'.$p->bukti_transfer) }}" target="_blank" class="text-indigo-600 underline">Lihat</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="py-2">
                                <form method="POST" action="{{ route('pembayaran.setujui', $p) }}" class="mb-2">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 rounded bg-green-600 text-white">Setujui</button>
                                </form>

                                <form method="POST" action="{{ route('pembayaran.tolak', $p) }}" class="space-y-1">
                                    @csrf
                                    <input type="text" name="catatan_verifikasi" placeholder="Alasan penolakan" class="w-full rounded border-gray-300 text-sm">
                                    <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white">Tolak</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-gray-500">Tidak ada pembayaran yang menunggu verifikasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $payments->links() }}</div>
    </div>
</x-app-layout>