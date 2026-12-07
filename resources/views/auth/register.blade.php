@php
    $kelasInput = 'w-full px-4 py-3.5 border border-blue-100 rounded-xl bg-slate-50 focus:bg-white text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition';
    $kelasLabel = 'block text-sm font-bold text-blue-950 mb-2';
@endphp

<x-guest-layout>
    <div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-sky-100 via-white to-blue-100">

        <!-- DEKORASI -->
        <div class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-white/60 blur-3xl"></div>
        <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-blue-300/30 blur-3xl"></div>

        <div class="relative z-10 flex min-h-screen flex-col items-center justify-center px-4 py-10">

            <!-- LOGO -->
            <a href="{{ url('/') }}" class="mb-6 flex items-center gap-4">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white shadow-lg">
                    <svg class="h-9 w-9 text-blue-700" viewBox="0 0 48 48" fill="none">
                        <path d="M5 22L24 6L43 22" stroke="currentColor" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M10 20V39H38V20" stroke="currentColor" stroke-width="4" stroke-linejoin="round"/>
                        <circle cx="24" cy="20" r="4" fill="currentColor"/>
                        <circle cx="15" cy="25" r="3" fill="currentColor"/>
                        <circle cx="33" cy="25" r="3" fill="currentColor"/>
                        <path d="M17 34C17 29 20 27 24 27C28 27 31 29 31 34" fill="currentColor"/>
                        <path d="M5 43C13 47 29 47 43 41" stroke="#FBBF24" stroke-width="3" stroke-linecap="round"/>
                    </svg>
                </div>
                <div>
                    <p class="text-2xl font-extrabold tracking-tight text-blue-950">IuranTransparan</p>
                    <p class="text-sm font-medium text-blue-900">Sistem Informasi Kas RT</p>
                </div>
            </a>

            <!-- KARTU DAFTAR -->
            <div class="w-full max-w-lg rounded-3xl border border-white bg-white/95 p-7 shadow-2xl shadow-blue-950/20 backdrop-blur-xl sm:p-9">

                <div class="mb-6 text-center">
                    <h1 class="text-3xl font-extrabold text-blue-950">Buat Akun Warga</h1>
                    <p class="mt-3 text-sm text-slate-500 sm:text-base">
                        Daftar sekali, lalu pantau tagihan iuran dan kegiatan RT dari mana saja.
                    </p>
                </div>

                <div class="mb-6 flex items-start gap-3 rounded-xl bg-blue-50 p-4 text-sm text-blue-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/></svg>
                    <p>Kalau datamu sudah dicatat bendahara (nama dan nomor HP sama), akunmu otomatis terhubung ke data itu.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-5" x-data="{ lihat: false }">
                    @csrf

                    <!-- NAMA -->
                    <div>
                        <label for="name" class="{{ $kelasLabel }}">Nama Lengkap</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                               autocomplete="name" placeholder="Nama sesuai KTP" class="{{ $kelasInput }}">
                        @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- ALAMAT DAN NO HP -->
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="alamat" class="{{ $kelasLabel }}">Alamat / Blok</label>
                            <input id="alamat" type="text" name="alamat" value="{{ old('alamat') }}" required
                                   autocomplete="street-address" placeholder="Blok A No. 12" class="{{ $kelasInput }}">
                            @error('alamat') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="no_hp" class="{{ $kelasLabel }}">Nomor HP</label>
                            <input id="no_hp" type="tel" name="no_hp" value="{{ old('no_hp') }}" required inputmode="tel"
                                   autocomplete="tel" placeholder="081234567890" class="{{ $kelasInput }}">
                            @error('no_hp') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label for="email" class="{{ $kelasLabel }}">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               autocomplete="email" placeholder="nama@email.com" class="{{ $kelasInput }}">
                        @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- PASSWORD -->
                    <div>
                        <div class="mb-2 flex items-center justify-between">
                            <label for="password" class="block text-sm font-bold text-blue-950">Password</label>
                            <button type="button" @click="lihat = !lihat" class="text-xs font-semibold text-blue-600 hover:text-blue-800"
                                    x-text="lihat ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</button>
                        </div>
                        <input id="password" type="password" :type="lihat ? 'text' : 'password'" name="password" required
                               autocomplete="new-password" placeholder="Minimal 8 karakter" class="{{ $kelasInput }}">
                        @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="{{ $kelasLabel }}">Ulangi Password</label>
                        <input id="password_confirmation" type="password" :type="lihat ? 'text' : 'password'" name="password_confirmation" required
                               autocomplete="new-password" placeholder="Ketik ulang password" class="{{ $kelasInput }}">
                    </div>

                    <!-- TOMBOL DAFTAR -->
                    <button type="submit"
                            class="flex w-full items-center justify-center gap-3 rounded-xl bg-gradient-to-r from-blue-700 to-blue-600 py-4 font-bold text-white shadow-lg shadow-blue-600/25 transition duration-200 hover:-translate-y-0.5 hover:from-blue-800 hover:to-blue-700">
                        Daftar Sekarang
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </button>
                </form>

                <div class="mt-7 border-t border-blue-100 pt-5 text-center">
                    <p class="text-sm text-slate-600">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-bold text-blue-700 hover:text-blue-900 hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </div>

            <p class="mt-6 text-xs font-semibold text-blue-950">
                © {{ date('Y') }} IuranTransparan. Kelola Kas RT dengan Transparan.
            </p>
        </div>
    </div>
</x-guest-layout>
