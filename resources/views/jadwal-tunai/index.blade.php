@php
    use Carbon\Carbon;

    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $tgl = fn ($t) => Carbon::parse($t)->locale('id')->translatedFormat('l, j F Y');
    $jamTampil = fn ($j) => str_replace(':', '.', $j);

    $badge = fn ($status) => match ($status) {
        'menunggu'   => ['Menunggu persetujuan', 'bg-amber-50 text-amber-700 ring-amber-200', 'bg-amber-500'],
        'disetujui'  => ['Disetujui', 'bg-blue-50 text-blue-700 ring-blue-200', 'bg-blue-500'],
        'selesai'    => ['Selesai, lunas', 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'bg-emerald-500'],
        'ditolak'    => ['Ditolak', 'bg-red-50 text-red-700 ring-red-200', 'bg-red-500'],
        default      => ['Dibatalkan warga', 'bg-slate-100 text-slate-600 ring-slate-200', 'bg-slate-400'],
    };
@endphp

<x-app-layout>
    <div class="mx-auto max-w-5xl space-y-6">

        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-800">Jadwal Bayar Cash</h1>
                <p class="mt-1 text-sm text-slate-500">Janji warga untuk menyerahkan iuran secara langsung.</p>
            </div>
            <a href="{{ route('pembayaran.create-tunai') }}"
               class="inline-flex items-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">
                Catat tunai langsung
            </a>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ $errors->first() }}</div>
        @endif

        {{-- Tab --}}
        <div class="flex gap-2">
            <a href="{{ route('jadwal-tunai.index') }}"
               class="inline-flex items-center gap-2 rounded-lg border px-4 py-2 text-sm font-medium {{ $tab === 'aktif' ? 'border-blue-600 bg-blue-600 text-white shadow-sm' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                Jadwal aktif
                <span class="rounded-full px-2 py-0.5 text-xs font-bold {{ $tab === 'aktif' ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $jumlahAktif }}</span>
            </a>
            <a href="{{ route('jadwal-tunai.index', ['tab' => 'riwayat']) }}"
               class="inline-flex items-center rounded-lg border px-4 py-2 text-sm font-medium {{ $tab === 'riwayat' ? 'border-blue-600 bg-blue-600 text-white shadow-sm' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                Riwayat
            </a>
        </div>

        @if ($jadwal->isEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white px-6 py-14 text-center shadow-sm">
                <p class="font-semibold text-slate-800">{{ $tab === 'aktif' ? 'Belum ada jadwal aktif' : 'Belum ada riwayat jadwal' }}</p>
                <p class="mt-1 text-sm text-slate-500">
                    {{ $tab === 'aktif' ? 'Jadwal yang dibuat warga akan muncul di sini.' : 'Jadwal yang selesai, ditolak, atau dibatalkan akan muncul di sini.' }}
                </p>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($jadwal as $j)
                    @php
                        [$teksStatus, $kelasStatus, $kelasTitik] = $badge($j->status);
                        $hariIni = Carbon::parse($j->tanggal)->isToday();
                        $lewat = Carbon::parse($j->tanggal)->isPast() && ! $hariIni;
                        $aktif = in_array($j->status, ['menunggu', 'disetujui'], true);
                    @endphp

                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" x-data="{ tolak: false }">
                        <div class="flex flex-wrap items-start justify-between gap-4">
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl {{ $hariIni && $aktif ? 'bg-blue-600 text-white' : 'bg-slate-100 text-slate-600' }}">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">
                                        {{ $tgl($j->tanggal) }}, {{ $jamTampil($j->jam) }}
                                        @if ($hariIni && $aktif)
                                            <span class="ml-1 rounded-full bg-blue-100 px-2 py-0.5 text-xs font-semibold text-blue-700">Hari ini</span>
                                        @elseif ($lewat && $aktif)
                                            <span class="ml-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-700">Lewat jadwal</span>
                                        @endif
                                    </p>
                                    <p class="mt-0.5 text-sm text-slate-600">{{ $j->resident->nama }}</p>
                                </div>
                            </div>

                            <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $kelasStatus }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $kelasTitik }}"></span>{{ $teksStatus }}
                            </span>
                        </div>

                        <dl class="mt-4 grid gap-3 border-t border-slate-100 pt-4 text-sm sm:grid-cols-3">
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-slate-400">Iuran</dt>
                                <dd class="mt-1 font-medium text-slate-800">
                                    {{ collect($j->iuran_ids)->map(fn ($id) => $namaIuran[$id] ?? 'Iuran')->implode(', ') }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-slate-400">Total diterima</dt>
                                <dd class="mt-1 text-base font-bold text-slate-800">{{ $rp($j->total) }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase tracking-wider text-slate-400">Catatan warga</dt>
                                <dd class="mt-1 text-slate-700">{{ $j->catatan ?: '-' }}</dd>
                            </div>
                        </dl>

                        @if ($j->status === 'ditolak' && $j->catatan_bendahara)
                            <p class="mt-3 text-sm text-red-600">Alasan ditolak: {{ $j->catatan_bendahara }}</p>
                        @endif

                        @if ($aktif)
                            <div class="mt-4 flex flex-wrap gap-2 border-t border-slate-100 pt-4">
                                @if ($j->status === 'menunggu')
                                    <form method="POST" action="{{ route('jadwal-tunai.setujui', $j) }}">
                                        @csrf
                                        <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Setujui jadwal</button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('jadwal-tunai.selesai', $j) }}"
                                      onsubmit="return confirm('Uang {{ $rp($j->total) }} dari {{ addslashes($j->resident->nama) }} sudah diterima? Pembayarannya akan dicatat lunas.')">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">Uang sudah diterima</button>
                                </form>

                                <button type="button" @click="tolak = !tolak"
                                        class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">Tolak</button>
                            </div>

                            <form method="POST" action="{{ route('jadwal-tunai.tolak', $j) }}" x-show="tolak" x-cloak class="mt-3 flex flex-col gap-2 sm:flex-row">
                                @csrf
                                <input type="text" name="catatan_bendahara" maxlength="200" placeholder="Alasan penolakan, misalnya: saya tidak di rumah hari itu"
                                       class="flex-1 rounded-lg border-slate-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-red-700">Kirim penolakan</button>
                            </form>
                        @endif
                    </article>
                @endforeach
            </div>

            @if ($jadwal->hasPages())
                <div>{{ $jadwal->links() }}</div>
            @endif
        @endif
    </div>
</x-app-layout>
