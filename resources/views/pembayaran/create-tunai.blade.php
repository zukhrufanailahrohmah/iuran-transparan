@php
    $wargaAktif = $residents->where('status', 'aktif')->values();
    $iuranAktif = $jenisIuran->where('status', 'aktif')->values();
@endphp

<x-app-layout>
    <div class="mx-auto max-w-2xl space-y-6"
         x-data="{
             nominal: @js($iuranAktif->pluck('nominal', 'id')),
             iuran: @js((string) old('contribution_type_id', '')),
             jumlah: @js((string) old('jumlah', '')),
             pilihIuran() { this.jumlah = this.iuran ? String(this.nominal[this.iuran] ?? '') : ''; },
             rp(n) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(Number(n) || 0); }
         }">

        <div>
            <a href="{{ route('pembayaran.index') }}" class="text-sm font-medium text-slate-500 hover:text-blue-700">&larr; Kembali ke Pembayaran</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-800">Catat Pembayaran Tunai</h1>
            <p class="mt-1 text-sm text-slate-500">Catat uang iuran yang kamu terima langsung dari warga.</p>
        </div>

        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <div class="flex items-start gap-3 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-blue-800">
            <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
            <p>
                Pembayaran tunai <span class="font-semibold">langsung berstatus lunas</span> tanpa perlu verifikasi.
                Kalau warga sudah membuat janji lewat
                <a href="{{ route('jadwal-tunai.index') }}" class="font-semibold underline hover:text-blue-900">Jadwal Bayar Cash</a>,
                lebih mudah tekan <span class="font-semibold">Uang sudah diterima</span> di sana.
            </p>
        </div>

        <form method="POST" action="{{ route('pembayaran.store-tunai') }}" class="space-y-6">
            @csrf

            <section class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                {{-- Warga --}}
                <div>
                    <label for="resident_id" class="block text-sm font-medium text-slate-700">Warga</label>
                    <select id="resident_id" name="resident_id"
                            class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih warga</option>
                        @foreach ($wargaAktif as $w)
                            <option value="{{ $w->id }}" @selected((string) old('resident_id') === (string) $w->id)>
                                {{ $w->nama }}@if ($w->alamat) &mdash; {{ $w->alamat }}@endif
                            </option>
                        @endforeach
                    </select>
                    @error('resident_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Iuran --}}
                <div>
                    <label for="contribution_type_id" class="block text-sm font-medium text-slate-700">Jenis iuran</label>
                    <select id="contribution_type_id" name="contribution_type_id" x-model="iuran" @change="pilihIuran()"
                            class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih iuran</option>
                        @foreach ($iuranAktif as $j)
                            <option value="{{ $j->id }}">{{ $j->nama }} (Rp {{ number_format($j->nominal, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                    @error('contribution_type_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    {{-- Periode --}}
                    <div>
                        <label for="periode" class="block text-sm font-medium text-slate-700">Periode</label>
                        <input id="periode" type="month" name="periode" value="{{ old('periode', now()->format('Y-m')) }}"
                               class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        @error('periode') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    {{-- Jumlah --}}
                    <div>
                        <label for="jumlah" class="block text-sm font-medium text-slate-700">Jumlah diterima</label>
                        <div class="relative mt-1">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-sm font-medium text-slate-500">Rp</span>
                            <input id="jumlah" type="number" name="jumlah" min="1" step="1" x-model="jumlah" placeholder="0"
                                   class="w-full rounded-lg border-slate-300 pl-10 focus:border-blue-500 focus:ring-blue-500">
                        </div>
                        <p class="mt-1 text-xs text-slate-400">Terisi otomatis sesuai iuran. Ubah kalau jumlahnya berbeda.</p>
                        @error('jumlah') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- Ringkasan dan kirim --}}
            <section class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-slate-500">Jumlah yang dicatat</p>
                    <p class="text-2xl font-bold text-slate-800" x-text="rp(jumlah)">Rp 0</p>
                </div>

                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('pembayaran.index') }}"
                       class="inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50">Batal</a>
                    <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                        Catat pembayaran tunai
                    </button>
                </div>
            </section>
        </form>
    </div>
</x-app-layout>
