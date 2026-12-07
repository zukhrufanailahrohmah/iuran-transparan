@php
    $simulasi = config('payment.driver') === 'simulasi';

    // Keterangan singkat tiap metode (kunci mengikuti config/payment.php).
    $infoMetode = [
        'bank' => [
            'ket'  => 'Virtual Account BCA, BNI, BRI, Mandiri, Permata',
            'ikon' => 'M12 21v-8.25M15.75 21v-8.25M8.25 21v-8.25M3 9l9-6 9 6m-1.5 12V10.332A48.36 48.36 0 0012 9.75c-2.551 0-5.056.2-7.5.582V21M3 21h18M12 6.75h.008v.008H12V6.75z',
        ],
        'ewallet' => [
            'ket'  => 'GoPay, ShopeePay, DANA, OVO, LinkAja',
            'ikon' => 'M21 12a2.25 2.25 0 00-2.25-2.25H15a3 3 0 11-6 0H5.25A2.25 2.25 0 003 12m18 0v6a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18v-6m18 0V9M3 12V9m18 0a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 9m18 0V6a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 6v3',
        ],
        'qris' => [
            'ket'  => 'Scan satu QR dari aplikasi e-wallet atau m-banking apa pun',
            'ikon' => 'M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 0113.5 9.375v-4.5zM6.75 6.75h.75v.75h-.75v-.75zM6.75 16.5h.75v.75h-.75v-.75zM16.5 6.75h.75v.75h-.75v-.75zM13.5 13.5h.75v.75h-.75v-.75zM13.5 19.5h.75v.75h-.75v-.75zM19.5 13.5h.75v.75h-.75v-.75zM19.5 19.5h.75v.75h-.75v-.75zM16.5 16.5h.75v.75h-.75v-.75z',
        ],
    ];
@endphp

<x-app-layout>
    <div class="mx-auto max-w-2xl space-y-6"
         x-data="{ harga: @js($jenisIuran->pluck('nominal', 'id')), id: @js((string) old('contribution_type_id', '')) }">

        <div>
            <a href="{{ route('pembayaran.saya') }}" class="text-sm font-medium text-slate-500 hover:text-blue-700">&larr; Kembali ke Tagihan Iuran</a>
            <h1 class="mt-2 text-2xl font-bold tracking-tight text-slate-800">Bayar Iuran Online</h1>
            <p class="mt-1 text-sm text-slate-500">Pilih iuran dan cara pembayaran, lalu lanjut ke halaman bayar.</p>
        </div>

        @if ($simulasi)
            <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-3 text-sm text-amber-800">
                <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                <p><span class="font-semibold">Mode simulasi.</span> Tidak ada uang sungguhan yang dipindahkan.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('pembayaran.online.store') }}" class="space-y-6">
            @csrf

            {{-- Iuran dan periode --}}
            <section class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-800">1. Pilih iuran</h2>

                <div>
                    <label for="contribution_type_id" class="block text-sm font-medium text-slate-700">Jenis iuran</label>
                    <select id="contribution_type_id" name="contribution_type_id" x-model="id"
                            class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                        <option value="">Pilih iuran</option>
                        @foreach ($jenisIuran as $j)
                            <option value="{{ $j->id }}">{{ $j->nama }} (Rp {{ number_format($j->nominal, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                    @error('contribution_type_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="periode" class="block text-sm font-medium text-slate-700">Periode</label>
                    <input id="periode" type="month" name="periode" value="{{ old('periode', now()->format('Y-m')) }}"
                           class="mt-1 w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    @error('periode') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
            </section>

            {{-- Metode --}}
            <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="font-semibold text-slate-800">2. Pilih cara pembayaran</h2>
                <p class="mt-1 text-sm text-slate-500">Bank atau e-wallet spesifiknya kamu pilih di langkah berikutnya.</p>

                <div class="mt-4 grid gap-3">
                    @foreach ($metode as $kode => $label)
                        <label class="block cursor-pointer">
                            <input type="radio" name="metode" value="{{ $kode }}" class="peer sr-only" @checked(old('metode') === $kode)>
                            <div class="flex items-center gap-4 rounded-xl border border-slate-200 p-4 transition hover:border-blue-300 hover:bg-slate-50
                                        peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:ring-2 peer-checked:ring-blue-600/20
                                        peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $infoMetode[$kode]['ikon'] ?? $infoMetode['bank']['ikon'] }}"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-slate-800">{{ $label }}</p>
                                    <p class="text-sm text-slate-500">{{ $infoMetode[$kode]['ket'] ?? '' }}</p>
                                </div>
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('metode') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </section>

            {{-- Total dan tombol --}}
            <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm text-slate-500">Total yang dibayar</p>
                    <p class="text-2xl font-bold text-slate-800"
                       x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(harga[id] ?? 0)">Rp 0</p>
                </div>
                <button type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                    Lanjut bayar
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
