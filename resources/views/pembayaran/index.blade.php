<x-app-layout>
    <div class="max-w-5xl mx-auto">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800 mb-4">Pembayaran Lunas</h1>

        @if (session('success'))
            <div class="mb-4 p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 rounded-xl border border-red-200 bg-red-50 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @error('catatan_verifikasi')
            <div class="mb-4 p-3 rounded-xl border border-red-200 bg-red-50 text-sm text-red-800">{{ $message }}</div>
        @enderror

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="py-2 pr-4">Warga</th>
                        <th class="py-2 pr-4">Iuran</th>
                        <th class="py-2 pr-4">Periode</th>
                        <th class="py-2 pr-4">Jumlah</th>
                        <th class="py-2 pr-4">Metode</th>
                        <th class="py-2 pr-4">Detail</th>
                        <th class="py-2">Batalkan</th>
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
                            <td class="py-2 pr-4"><a href="{{ route('pembayaran.show', $p) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Lihat</a></td>
                            <td class="py-2">
                                <form method="POST" action="{{ route('pembayaran.batalkan', $p) }}" class="space-y-1">
                                    @csrf
                                    <input type="text" name="catatan_verifikasi" placeholder="Alasan pembatalan" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                                    <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white">Batalkan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-6 text-center text-gray-500">Belum ada pembayaran lunas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $payments->links() }}</div>
    </div>
</x-app-layout>