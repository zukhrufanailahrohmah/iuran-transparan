<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="text-xl font-semibold">Putaran Arisan #{{ $round->nomor }}</h1>
            @if ($bendahara)
                <a href="{{ route('arisan.index') }}" class="px-4 py-2 rounded border">Kembali</a>
            @else
                <a href="{{ route('arisan.saya') }}" class="px-4 py-2 rounded border">Kembali</a>
            @endif
        </div>

        @if (session('success'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        {{-- Ringkasan putaran --}}
        <dl class="grid grid-cols-3 gap-y-2 text-sm rounded-lg bg-white p-4 shadow-sm">
            <dt class="text-gray-500">Tanggal</dt>
            <dd class="col-span-2">{{ $round->tanggal->format('d M Y') }}</dd>

            <dt class="text-gray-500">Nominal setoran</dt>
            <dd class="col-span-2">Rp {{ number_format($round->nominal, 0, ',', '.') }}</dd>

            <dt class="text-gray-500">Status</dt>
            <dd class="col-span-2">
                <span class="inline-block px-2 py-1 rounded text-xs {{ $round->isSelesai() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                    {{ $round->isSelesai() ? 'Selesai' : 'Berjalan' }}
                </span>
            </dd>

            <dt class="text-gray-500">Pemenang</dt>
            <dd class="col-span-2 font-medium">
                @if ($round->pemenang)
                    {{ $round->pemenang->nama }}
                    <span class="text-gray-500 font-normal">(diundi {{ $round->diundi_pada?->format('d M Y H:i') }})</span>
                @else
                    Belum diundi
                @endif
            </dd>

            <dt class="text-gray-500">Sudah setor</dt>
            <dd class="col-span-2">{{ $sudahSetor->count() }} dari {{ $sudahSetor->count() + $belumSetor->count() }} peserta</dd>
        </dl>

        {{-- Aksi bendahara --}}
        @if ($bendahara && $round->isBerjalan())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <form method="POST" action="{{ route('arisan.setoran.tunai', $round) }}" class="rounded-lg bg-white p-4 shadow-sm space-y-3">
                    @csrf
                    <h2 class="font-medium">Catat setoran tunai</h2>
                    <div>
                        <label for="resident_id" class="block text-sm font-medium">Peserta</label>
                        <select id="resident_id" name="resident_id" class="w-full rounded border-gray-300">
                            <option value="">Pilih peserta</option>
                            @foreach ($belumSetor as $peserta)
                                <option value="{{ $peserta->id }}" @selected(old('resident_id') == $peserta->id)>{{ $peserta->nama }}</option>
                            @endforeach
                        </select>
                        @error('resident_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Catat lunas</button>
                </form>

                <form method="POST" action="{{ route('arisan.undi', $round) }}" class="rounded-lg bg-white p-4 shadow-sm space-y-3"
                      onsubmit="return confirm('Undi pemenang sekarang? Hasil undian tidak bisa diubah.');">
                    @csrf
                    <h2 class="font-medium">Undian</h2>
                    <p class="text-sm text-gray-600">
                        Yang ikut diundi: peserta yang sudah setor lunas dan belum pernah menang.
                        Saat ini ada <strong>{{ $kandidat->count() }}</strong> peserta yang memenuhi syarat.
                    </p>
                    <button type="submit" class="px-4 py-2 rounded bg-green-600 text-white disabled:opacity-50" @disabled($kandidat->isEmpty())>Undi pemenang</button>
                </form>
            </div>
        @endif

        {{-- Daftar setoran --}}
        <div class="rounded-lg bg-white p-4 shadow-sm overflow-x-auto">
            <h2 class="font-medium mb-3">Daftar setoran</h2>
            <table class="w-full text-sm text-left">
                <thead class="border-b">
                    <tr>
                        <th class="py-2 pr-4">Peserta</th>
                        <th class="py-2 pr-4">Jumlah</th>
                        <th class="py-2 pr-4">Metode</th>
                        <th class="py-2 pr-4">Status</th>
                        @if ($bendahara)
                            <th class="py-2 pr-4">Bukti</th>
                            <th class="py-2">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($setoran as $s)
                        <tr class="border-b align-top">
                            <td class="py-2 pr-4">{{ $s->resident->nama }}</td>
                            <td class="py-2 pr-4">Rp {{ number_format($s->jumlah, 0, ',', '.') }}</td>
                            <td class="py-2 pr-4">{{ $s->metode === 'tunai' ? 'Tunai' : 'Transfer manual' }}</td>
                            <td class="py-2 pr-4">@include('arisan._status', ['payment' => $s])</td>
                            @if ($bendahara)
                                <td class="py-2 pr-4">
                                    @if ($s->bukti_transfer)
                                        <a href="{{ asset('storage/'.$s->bukti_transfer) }}" target="_blank" class="text-indigo-600 underline">Lihat</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="py-2">
                                    @if ($s->status === 'menunggu_verifikasi' && $round->isBerjalan())
                                        <form method="POST" action="{{ route('arisan.setoran.setujui', $s) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="px-3 py-1 rounded bg-green-600 text-white text-xs">Setujui</button>
                                        </form>
                                        <form method="POST" action="{{ route('arisan.setoran.tolak', $s) }}" class="mt-2 space-y-1">
                                            @csrf
                                            <input type="text" name="catatan_verifikasi" placeholder="Alasan penolakan" class="w-full rounded border-gray-300 text-xs">
                                            <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white text-xs">Tolak</button>
                                        </form>
                                    @endif
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-4 text-gray-500">Belum ada setoran pada putaran ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
            @if ($bendahara)
                @error('catatan_verifikasi') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            @endif
        </div>

        {{-- Siapa yang sudah dan belum setor --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="rounded-lg bg-white p-4 shadow-sm">
                <h2 class="font-medium mb-2">Sudah setor ({{ $sudahSetor->count() }})</h2>
                <ul class="text-sm space-y-1">
                    @forelse ($sudahSetor as $p)
                        <li>{{ $p->nama }}</li>
                    @empty
                        <li class="text-gray-500">Belum ada.</li>
                    @endforelse
                </ul>
            </div>
            <div class="rounded-lg bg-white p-4 shadow-sm">
                <h2 class="font-medium mb-2">Belum setor ({{ $belumSetor->count() }})</h2>
                <ul class="text-sm space-y-1">
                    @forelse ($belumSetor as $p)
                        <li>{{ $p->nama }}</li>
                    @empty
                        <li class="text-gray-500">Semua peserta sudah setor.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
