<x-app-layout>
    <div class="max-w-5xl mx-auto p-6 space-y-6">
        <h1 class="text-xl font-semibold">Pendaftaran Peserta Arisan</h1>

        @include('arisan._tabs')

        @if (session('success'))
            <div class="p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        @if (! $periode)
            <div class="p-3 rounded bg-yellow-100 text-yellow-800">
                Belum ada periode arisan yang berjalan. Buka periode di halaman
                <a href="{{ route('arisan.index') }}" class="underline">Putaran</a>.
            </div>
        @else
            <p class="text-sm text-gray-600">
                {{ $periode->nama }} &middot; Warga mendaftar lewat halaman Arisan Saya, kamu memverifikasinya di sini.
            </p>

            {{-- Menunggu verifikasi --}}
            <div class="rounded-lg bg-white p-4 shadow-sm overflow-x-auto">
                <h2 class="font-medium mb-3">Menunggu verifikasi ({{ $menunggu->count() }})</h2>
                <table class="w-full text-sm text-left">
                    <thead class="border-b">
                        <tr>
                            <th class="py-2 pr-4">Warga</th>
                            <th class="py-2 pr-4">Alamat</th>
                            <th class="py-2 pr-4">Catatan warga</th>
                            <th class="py-2 pr-4">Mendaftar</th>
                            <th class="py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($menunggu as $d)
                            <tr class="border-b align-top">
                                <td class="py-2 pr-4">{{ $d->resident->nama }}</td>
                                <td class="py-2 pr-4">{{ $d->resident->alamat }}</td>
                                <td class="py-2 pr-4">{{ $d->catatan ?: '-' }}</td>
                                <td class="py-2 pr-4">{{ $d->created_at->format('d M Y') }}</td>
                                <td class="py-2">
                                    <form method="POST" action="{{ route('arisan.pendaftaran.setujui', $d) }}" class="inline">
                                        @csrf
                                        <button type="submit" class="px-3 py-1 rounded bg-green-600 text-white text-xs">Setujui</button>
                                    </form>
                                    <form method="POST" action="{{ route('arisan.pendaftaran.tolak', $d) }}" class="mt-2 space-y-1">
                                        @csrf
                                        <input type="text" name="catatan_verifikasi" placeholder="Alasan penolakan" class="w-full rounded border-gray-300 text-xs">
                                        <button type="submit" class="px-3 py-1 rounded bg-red-600 text-white text-xs">Tolak</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-gray-500">Tidak ada pendaftaran yang menunggu.</td></tr>
                        @endforelse
                    </tbody>
                </table>
                @error('catatan_verifikasi') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                {{-- Peserta terdaftar --}}
                <div class="rounded-lg bg-white p-4 shadow-sm">
                    <h2 class="font-medium mb-2">Peserta terdaftar ({{ $disetujui->count() }})</h2>
                    <ul class="text-sm space-y-1">
                        @forelse ($disetujui as $d)
                            <li>{{ $d->resident->nama }} <span class="text-gray-500">&middot; {{ $d->resident->alamat }}</span></li>
                        @empty
                            <li class="text-gray-500">Belum ada peserta.</li>
                        @endforelse
                    </ul>
                </div>

                {{-- Ditolak --}}
                <div class="rounded-lg bg-white p-4 shadow-sm">
                    <h2 class="font-medium mb-2">Ditolak ({{ $ditolak->count() }})</h2>
                    <ul class="text-sm space-y-1">
                        @forelse ($ditolak as $d)
                            <li>{{ $d->resident->nama }} <span class="text-gray-500">&middot; {{ $d->catatan_verifikasi }}</span></li>
                        @empty
                            <li class="text-gray-500">Tidak ada.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
