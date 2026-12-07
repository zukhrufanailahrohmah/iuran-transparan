<x-app-layout>
    <div class="max-w-4xl mx-auto space-y-6">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">Arisan Saya</h1>

        @include('arisan._tabs')

        @if (session('success'))
            <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded-xl border border-red-200 bg-red-50 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        @if (! $warga)
            <div class="p-3 rounded bg-yellow-100 text-yellow-800">
                Akunmu belum terhubung dengan data warga. Hubungi bendahara.
            </div>
        @else
            {{-- Status pendaftaran pada periode berjalan --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="font-medium">Pendaftaran arisan</h2>
                    @if ($periode)
                        <p class="text-sm text-gray-600">
                            {{ $periode->nama }} &middot; {{ $periode->tanggal_mulai->format('d M Y') }} &ndash; {{ $periode->tanggal_selesai->format('d M Y') }}
                        </p>
                    @endif
                </div>

                @if (! $periode)
                    <p class="text-sm text-gray-600">Belum ada periode arisan yang dibuka. Pendaftaran dibuka bendahara di awal periode.</p>
                @elseif ($pendaftaran && $pendaftaran->status === 'disetujui')
                    <p class="text-sm">
                        <span class="inline-block px-2 py-1 rounded text-xs bg-green-100 text-green-800">Peserta arisan</span>
                        Pendaftaranmu sudah disetujui bendahara.
                    </p>
                @elseif ($pendaftaran && $pendaftaran->status === 'menunggu_verifikasi')
                    <p class="text-sm">
                        <span class="inline-block px-2 py-1 rounded text-xs bg-yellow-100 text-yellow-800">Menunggu verifikasi bendahara</span>
                        Pendaftaranmu sudah terkirim.
                    </p>
                @else
                    @if ($pendaftaran && $pendaftaran->status === 'ditolak')
                        <p class="text-sm">
                            <span class="inline-block px-2 py-1 rounded text-xs bg-red-100 text-red-800">Ditolak</span>
                            {{ $pendaftaran->catatan_verifikasi }}. Kamu boleh mendaftar ulang.
                        </p>
                    @else
                        <p class="text-sm text-gray-600">Kamu belum terdaftar. Isi formulir ini untuk ikut arisan periode ini, lalu tunggu verifikasi bendahara.</p>
                    @endif

                    <form method="POST" action="{{ route('arisan.daftar') }}" class="space-y-3">
                        @csrf
                        <div>
                            <label for="catatan" class="block text-sm font-medium">Catatan untuk bendahara (boleh kosong)</label>
                            <input id="catatan" type="text" name="catatan" value="{{ old('catatan') }}" maxlength="255" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('catatan') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="flex items-start gap-2 text-sm">
                                <input type="checkbox" name="setuju" value="1" class="mt-1 rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500" @checked(old('setuju'))>
                                <span>Saya bersedia mengikuti arisan dan menyetor di setiap putaran sampai periode berakhir.</span>
                            </label>
                            @error('setuju') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Daftar arisan</button>
                    </form>
                @endif
            </section>

            @if ($peserta)
                @if ($kemenangan->isNotEmpty())
                    <div class="p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-sm text-emerald-800">
                        Selamat! Kamu menang di putaran
                        {{ $kemenangan->pluck('nomor')->map(fn ($n) => '#'.$n)->join(', ') }} pada periode ini.
                    </div>
                @endif

                <section>
                    <h2 class="font-medium mb-2">Putaran yang sedang berjalan</h2>
                    <div class="space-y-3">
                        @forelse ($putaranBerjalan as $baris)
                            @php($setoran = $baris['setoran'])
                            @php($round = $baris['round'])
                            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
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
                                        <a href="{{ route('arisan.show', $round) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline text-sm">Detail</a>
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
                                        <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Kirim bukti setoran</button>
                                    </form>
                                @endif
                            </div>
                        @empty
                            <p class="text-sm text-gray-500">Tidak ada putaran yang sedang berjalan.</p>
                        @endforelse
                    </div>
                </section>
            @endif

            @if ($riwayatSetoran)
                <section>
                    <h2 class="font-medium mb-2">Riwayat setoran</h2>
                    <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <table class="w-full text-sm text-left">
                            <thead class="border-b border-slate-200 text-xs uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="py-2 pr-4">Periode</th>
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
                                        <td class="py-2 pr-4">{{ $s->round->period->nama }}</td>
                                        <td class="py-2 pr-4">#{{ $s->round->nomor }}</td>
                                        <td class="py-2 pr-4">Rp {{ number_format($s->jumlah, 0, ',', '.') }}</td>
                                        <td class="py-2 pr-4">{{ $s->metode === 'tunai' ? 'Tunai' : 'Transfer manual' }}</td>
                                        <td class="py-2 pr-4">@include('arisan._status', ['payment' => $s])</td>
                                        <td class="py-2"><a href="{{ route('arisan.show', $s->round) }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Detail</a></td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="py-4 text-gray-500">Belum ada setoran.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                        <div class="mt-4">{{ $riwayatSetoran->links() }}</div>
                    </div>
                </section>
            @endif
        @endif
    </div>
</x-app-layout>
