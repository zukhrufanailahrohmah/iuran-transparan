<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">
        <h1 class="text-xl font-semibold">Arisan Warga</h1>

        @include('arisan._tabs')

        @if (session('success'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        @if (! $periode)
            {{-- Belum ada periode berjalan --}}
            <div class="rounded-lg bg-white p-6 shadow-sm space-y-3">
                <h2 class="font-medium">Belum ada periode arisan yang berjalan</h2>
                <p class="text-sm text-gray-600">
                    Satu periode berlangsung 1 tahun. Setelah periode dibuka, warga bisa mendaftar dan kamu memverifikasinya.
                </p>
                <form method="POST" action="{{ route('arisan.periode.buka') }}" class="flex flex-wrap items-end gap-3">
                    @csrf
                    <div>
                        <label for="tanggal_mulai" class="block text-sm font-medium">Tanggal mulai periode</label>
                        <input id="tanggal_mulai" type="date" name="tanggal_mulai" value="{{ old('tanggal_mulai', now()->toDateString()) }}" class="rounded border-gray-300">
                        @error('tanggal_mulai') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Buka periode arisan</button>
                </form>
            </div>
        @else
            {{-- Periode berjalan --}}
            <div class="rounded-lg bg-white p-4 shadow-sm flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-sm text-gray-500">Periode berjalan</p>
                    <p class="text-lg font-semibold">{{ $periode->nama }}</p>
                    <p class="text-sm text-gray-600">
                        {{ $periode->tanggal_mulai->format('d M Y') }} &ndash; {{ $periode->tanggal_selesai->format('d M Y') }}
                        &middot; sisa {{ max($sisaHari, 0) }} hari
                    </p>
                </div>
                <a href="{{ route('arisan.create') }}" class="px-4 py-2 rounded bg-indigo-600 text-white">Buat putaran baru</a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="rounded-lg bg-white p-4 shadow-sm">
                    <p class="text-sm text-gray-500">Peserta</p>
                    <p class="text-2xl font-semibold">{{ $jumlahPeserta }}</p>
                </div>
                <a href="{{ route('arisan.pendaftaran.index') }}" class="rounded-lg bg-white p-4 shadow-sm hover:bg-gray-50">
                    <p class="text-sm text-gray-500">Menunggu verifikasi</p>
                    <p class="text-2xl font-semibold {{ $jumlahMenunggu > 0 ? 'text-red-600' : '' }}">{{ $jumlahMenunggu }}</p>
                </a>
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
                <h2 class="font-medium mb-3">Putaran periode ini</h2>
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
                            <tr><td colspan="7" class="py-4 text-gray-500">Belum ada putaran pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $putaran->links() }}</div>
            </div>

            <details class="rounded-lg border border-red-200 bg-red-50 p-3 text-sm">
                <summary class="cursor-pointer font-medium text-red-700">Tutup periode sekarang</summary>
                <p class="mt-2 text-gray-700">
                    Periode ditutup otomatis setelah 1 tahun. Kalau ditutup lebih awal, seluruh data periode ini masuk ke
                    <strong>Arsip</strong>, putaran yang belum diundi ditutup tanpa pemenang, dan periode baru langsung dibuka.
                    Peserta harus mendaftar ulang di periode baru.
                </p>
                <form method="POST" action="{{ route('arisan.periode.tutup') }}" class="mt-3">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white">Ya, tutup periode dan mulai yang baru</button>
                </form>
            </details>
        @endif
    </div>
</x-app-layout>
