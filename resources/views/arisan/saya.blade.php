<x-app-layout>
    <div class="max-w-4xl mx-auto p-6 space-y-8">
        <h1 class="text-xl font-semibold">Arisan Saya</h1>

        @if (session('success'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        @if (! $warga)
            <div class="p-3 rounded bg-yellow-100 text-yellow-800">
                Akunmu belum terhubung dengan data warga. Hubungi bendahara.
            </div>
        @elseif (! $peserta)
            <div class="p-3 rounded bg-yellow-100 text-yellow-800">
                Kamu belum terdaftar sebagai peserta arisan. Hubungi bendahara jika ingin ikut.
            </div>
        @else
            @if ($kemenangan->isNotEmpty())
                <div class="p-3 rounded bg-green-100 text-green-800">
                    Kamu sudah menang di putaran
                    {{ $kemenangan->pluck('nomor')->map(fn ($n) => '#'.$n)->join(', ') }}.
                </div>
            @endif

            <section>
                <h2 class="font-medium mb-2">Putaran yang sedang berjalan</h2>
                <div class="space-y-3">
                    @forelse ($putaranBerjalan as $baris)
                        @php($setoran = $baris['setoran'])
                        @php($round = $baris['round'])
                        <div class="rounded-lg bg-white p-4 shadow-sm">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div>
                                    <p class="font-medium">Putaran #{{ $round->nomor }} &middot; {{ $round->tanggal->format('d M Y') }}</p>
                                    <p class="text-sm text-gray-600">Setoran: Rp {{ number_format($round->nominal, 0, ',', '.') }}</p>
                                </div>
                                <div class="flex items-center gap-3">
                                    @if ($setoran)
                                        @include('arisan._status', ['payment' => $setoran])
                                    @else
                                        <span class="inline-block px-2 py-1 rounded text-xs bg-gray-100 text-gray-800">Belum setor</span>
                                    @endif
                                    <a href="{{ route('arisan.show', $round) }}" class="text-indigo-600 underline text-sm">Detail</a>
                                </div>
                            </div>

                            @if (! $setoran || $setoran->status === 'ditolak')
                                <form method="POST" action="{{ route('arisan.setoran.transfer', $round) }}" enctype="multipart/form-data" class="mt-3 space-y-2">
                                    @csrf
                                    <label for="bukti_transfer_{{ $round->id }}" class="block text-sm font-medium">Bukti transfer (JPG, PNG, PDF, maks 2 MB)</label>
                                    <input id="bukti_transfer_{{ $round->id }}" type="file" name="bukti_transfer" class="w-full text-sm">
                                    @error('bukti_transfer')
                                        @if (old('_putaran') == $round->id)
                                            <p class="text-sm text-red-600">{{ $message }}</p>
                                        @endif
                                    @enderror
                                    <input type="hidden" name="_putaran" value="{{ $round->id }}">
                                    <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Kirim bukti setoran</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">Tidak ada putaran yang sedang berjalan.</p>
                    @endforelse
                </div>
            </section>

            <section>
                <h2 class="font-medium mb-2">Riwayat setoran</h2>
                <div class="overflow-x-auto rounded-lg bg-white p-4 shadow-sm">
                    <table class="w-full text-sm text-left">
                        <thead class="border-b">
                            <tr>
                                <th class="py-2 pr-4">Putaran</th>
                                <th class="py-2 pr-4">Jumlah</th>
                                <th class="py-2 pr-4">Metode</th>
                                <th class="py-2 pr-4">Status</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayatSetoran as $s)
                                <tr class="border-b">
                                    <td class="py-2 pr-4">#{{ $s->round->nomor }}</td>
                                    <td class="py-2 pr-4">Rp {{ number_format($s->jumlah, 0, ',', '.') }}</td>
                                    <td class="py-2 pr-4">{{ $s->metode === 'tunai' ? 'Tunai' : 'Transfer manual' }}</td>
                                    <td class="py-2 pr-4">@include('arisan._status', ['payment' => $s])</td>
                                    <td class="py-2"><a href="{{ route('arisan.show', $s->round) }}" class="text-indigo-600 underline">Detail</a></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="py-4 text-gray-500">Belum ada setoran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-4">{{ $riwayatSetoran->links() }}</div>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
