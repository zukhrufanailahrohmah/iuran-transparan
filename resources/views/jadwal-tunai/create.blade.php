@php
    use Carbon\Carbon;

    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $tgl = fn ($t) => Carbon::parse($t)->locale('id')->translatedFormat('l, j F Y');
    $jamTampil = fn ($j) => str_replace(':', '.', $j);

    $periodeTampil = Carbon::parse($periode . '-01')->locale('id')->translatedFormat('F Y');

    $badge = fn ($status) => match ($status) {
        'menunggu'   => ['Menunggu persetujuan', 'bg-amber-50 text-amber-700 ring-amber-200', 'bg-amber-500'],
        'disetujui'  => ['Disetujui', 'bg-blue-50 text-blue-700 ring-blue-200', 'bg-blue-500'],
        'selesai'    => ['Selesai, sudah lunas', 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'bg-emerald-500'],
        'ditolak'    => ['Ditolak', 'bg-red-50 text-red-700 ring-red-200', 'bg-red-500'],
        default      => ['Dibatalkan', 'bg-slate-100 text-slate-600 ring-slate-200', 'bg-slate-400'],
    };
@endphp

<x-app-layout>
    <div class="mx-auto max-w-3xl space-y-6">

        <div>
            <a href="{{ route('pembayaran.saya') }}" class="text-sm font-medium text-slate-500 hover:text-blue-700">&larr; Kembali ke Tagihan Iuran</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-800">Bayar Cash</h1>
            <p class="mt-1 text-sm text-slate-500">Buat janji bertemu bendahara untuk menyerahkan uang iuran secara langsung.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif

        @if (! $resident)
            <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-800">
                Akunmu belum terhubung dengan data warga. Hubungi bendahara.
            </div>

        @elseif ($janjiAktif)
            {{-- ============ Janji yang sedang aktif ============ --}}
            @php [$teksStatus, $kelasStatus, $kelasTitik] = $badge($janjiAktif->status); @endphp

            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="font-semibold text-slate-800">Jadwal bayar cash kamu</h2>
                    <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $kelasStatus }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $kelasTitik }}"></span>{{ $teksStatus }}
                    </span>
                </div>

                <div class="mt-5 flex items-center gap-4 rounded-xl bg-blue-50 p-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-600 text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-blue-950">{{ $tgl($janjiAktif->tanggal) }}</p>
                        <p class="text-sm text-blue-800">Pukul {{ $jamTampil($janjiAktif->jam) }}</p>
                    </div>
                </div>

                <dl class="mt-5 divide-y divide-slate-100 text-sm">
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Iuran</dt>
                        <dd class="text-right font-medium text-slate-800">
                            {{ collect($janjiAktif->iuran_ids)->map(fn ($id) => $namaIuran[$id] ?? 'Iuran')->implode(', ') }}
                        </dd>
                    </div>
                    <div class="flex justify-between gap-4 py-3">
                        <dt class="text-slate-500">Uang yang disiapkan</dt>
                        <dd class="text-right text-base font-bold text-slate-800">{{ $rp($janjiAktif->total) }}</dd>
                    </div>
                    @if ($janjiAktif->catatan)
                        <div class="flex justify-between gap-4 py-3">
                            <dt class="text-slate-500">Catatanmu</dt>
                            <dd class="max-w-xs text-right text-slate-800">{{ $janjiAktif->catatan }}</dd>
                        </div>
                    @endif
                </dl>

                <p class="mt-4 text-sm text-slate-500">
                    @if ($janjiAktif->status === 'disetujui')
                        Datang sesuai jadwal dan siapkan uang pas. Status iuran jadi lunas setelah bendahara menerima uangnya.
                    @else
                        Bendahara akan meninjau jadwalmu. Cek halaman ini lagi nanti untuk melihat jawabannya.
                    @endif
                </p>

                <form method="POST" action="{{ route('jadwal-tunai.batal', $janjiAktif) }}" class="mt-5"
                      onsubmit="return confirm('Batalkan jadwal bayar cash ini?')">
                    @csrf
                    <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-100">
                        Batalkan jadwal
                    </button>
                </form>
            </section>

        @elseif ($iuranBelum->isEmpty())
            <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-sm text-emerald-800">
                <svg class="h-6 w-6 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <p>Semua iuran periode {{ $periodeTampil }} sudah lunas atau sedang diverifikasi, jadi tidak ada yang perlu dibayar cash.</p>
            </div>

        @else
            {{-- ============ Form jadwal baru ============ --}}
            <form method="POST" action="{{ route('jadwal-tunai.store') }}" class="space-y-6"
                  x-data="{
                      iuran: @js($iuranBelum->pluck('nominal', 'id')),
                      terpilih: @js($iuranBelum->pluck('id')->map(fn ($i) => (string) $i)->values()),
                      tanggal: @js((string) old('tanggal', '')),
                      jam: @js((string) old('jam', '')),
                      terpakai: @js($terpakai),
                      slot: @js($jamTersedia),
                      hariIni: new Date().toLocaleDateString('sv-SE'),
                      sekarang: new Date().toTimeString().slice(0, 5),
                      maks: new Date(Date.now() + 29 * 86400000).toLocaleDateString('sv-SE'),
                      get total() { return this.terpilih.reduce((t, id) => t + (this.iuran[id] ?? 0), 0) },
                      rp(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(n) },
                      get namaHari() {
                          if (!this.tanggal) return '';
                          return new Date(this.tanggal + 'T00:00:00').toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
                      },
                      nonaktif(j) {
                          const dipesan = (this.terpakai[this.tanggal] || []).includes(j);
                          const lewat = this.tanggal === this.hariIni && j <= this.sekarang;
                          return dipesan || lewat;
                      },
                      get siap() { return this.terpilih.length > 0 && this.tanggal !== '' && this.jam !== '' && !this.nonaktif(this.jam); }
                  }"
                  x-effect="if (jam && nonaktif(jam)) jam = ''">
                @csrf

                {{-- 1. Pilih iuran --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="font-semibold text-slate-800">1. Iuran yang akan dibayar</h2>
                    <p class="mt-1 text-sm text-slate-500">Periode {{ $periodeTampil }}. Hilangkan centang untuk iuran yang belum mau dibayar.</p>

                    <div class="mt-4 space-y-3">
                        @foreach ($iuranBelum as $i)
                            <label class="flex cursor-pointer items-center gap-4 rounded-xl border p-4 transition"
                                   :class="terpilih.includes('{{ $i->id }}') ? 'border-blue-600 bg-blue-50' : 'border-slate-200 hover:bg-slate-50'">
                                <input type="checkbox" name="iuran_ids[]" value="{{ $i->id }}" x-model="terpilih"
                                       class="h-5 w-5 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                <span class="flex-1 font-medium text-slate-800">{{ $i->nama }}</span>
                                <span class="font-semibold text-slate-700">{{ $rp($i->nominal) }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('iuran_ids') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    @error('iuran_ids.*') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                </section>

                {{-- 2. Tanggal dan jam --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <h2 class="font-semibold text-slate-800">2. Kapan mau bertemu bendahara?</h2>

                    <div class="mt-4">
                        <label for="tanggal" class="block text-sm font-medium text-slate-700">Tanggal</label>
                        <input id="tanggal" type="date" name="tanggal" x-model="tanggal" :min="hariIni" :max="maks"
                               class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 sm:w-72">
                        <p class="mt-1 text-sm font-medium text-blue-700" x-show="namaHari" x-text="namaHari"></p>
                        @error('tanggal') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-5">
                        <p class="block text-sm font-medium text-slate-700">Jam</p>
                        <p class="mt-1 text-sm text-slate-400" x-show="!tanggal">Pilih tanggal dulu untuk melihat jam yang tersedia.</p>

                        <div class="mt-2 grid grid-cols-4 gap-2 sm:grid-cols-6" x-show="tanggal" x-cloak>
                            <template x-for="j in slot" :key="j">
                                <button type="button" @click="jam = j" :disabled="nonaktif(j)"
                                        :class="jam === j
                                            ? 'border-blue-600 bg-blue-600 text-white shadow-sm'
                                            : (nonaktif(j)
                                                ? 'cursor-not-allowed border-slate-100 bg-slate-50 text-slate-300 line-through'
                                                : 'border-slate-200 bg-white text-slate-700 hover:border-blue-300 hover:bg-blue-50')"
                                        class="rounded-lg border px-2 py-2 text-sm font-medium"
                                        x-text="j.replace(':', '.')"></button>
                            </template>
                        </div>
                        <p class="mt-2 text-xs text-slate-400" x-show="tanggal" x-cloak>Jam yang dicoret sudah lewat atau sudah dipesan warga lain.</p>

                        <input type="hidden" name="jam" :value="jam">
                        @error('jam') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="mt-5">
                        <label for="catatan" class="block text-sm font-medium text-slate-700">Catatan untuk bendahara <span class="font-normal text-slate-400">(opsional)</span></label>
                        <textarea id="catatan" name="catatan" rows="2" maxlength="200" placeholder="Contoh: saya tunggu di teras rumah"
                                  class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('catatan') }}</textarea>
                        @error('catatan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </section>

                {{-- Ringkasan dan kirim --}}
                <section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm text-slate-500">Uang yang perlu disiapkan</p>
                        <p class="text-2xl font-bold text-slate-800" x-text="rp(total)">Rp 0</p>
                        <p class="mt-1 text-sm text-slate-500" x-show="tanggal && jam" x-cloak>
                            <span x-text="namaHari"></span>, pukul <span x-text="jam.replace(':', '.')"></span>
                        </p>
                    </div>
                    <button type="submit" :disabled="!siap"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50">
                        Kirim jadwal
                    </button>
                </section>
            </form>
        @endif

        {{-- Riwayat jadwal --}}
        @if ($resident && $riwayat->isNotEmpty())
            <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-200 px-5 py-4">
                    <h2 class="font-semibold text-slate-800">Riwayat jadwal bayar cash</h2>
                </div>
                <ul class="divide-y divide-slate-100">
                    @foreach ($riwayat as $r)
                        @php [$teksStatus, $kelasStatus, $kelasTitik] = $badge($r->status); @endphp
                        <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-4 text-sm">
                            <div>
                                <p class="font-medium text-slate-800">{{ $tgl($r->tanggal) }}, {{ $jamTampil($r->jam) }}</p>
                                <p class="mt-0.5 text-xs text-slate-500">
                                    {{ collect($r->iuran_ids)->map(fn ($id) => $namaIuran[$id] ?? 'Iuran')->implode(', ') }} &middot; {{ $rp($r->total) }}
                                </p>
                                @if ($r->status === 'ditolak' && $r->catatan_bendahara)
                                    <p class="mt-1 text-xs text-red-600">Alasan: {{ $r->catatan_bendahara }}</p>
                                @endif
                            </div>
                            <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1 text-xs font-medium ring-1 ring-inset {{ $kelasStatus }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $kelasTitik }}"></span>{{ $teksStatus }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-app-layout>
