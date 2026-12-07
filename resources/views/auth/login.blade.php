<x-guest-layout>
    <div class="min-h-screen relative overflow-hidden bg-sky-100">

        <!-- BACKGROUND FOTO PERUMAHAN -->
        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=2200&q=85"
                alt="Lingkungan rumah"
                class="w-full h-full object-cover"
            >
            <div class="absolute inset-0 bg-gradient-to-r from-sky-100/95 via-sky-100/80 to-blue-100/60"></div>
        </div>

        <!-- DEKORASI -->
        <div class="absolute -top-32 -left-32 w-96 h-96 bg-white/40 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-blue-300/30 rounded-full blur-3xl"></div>

        <div class="relative z-10 min-h-screen grid grid-cols-1 lg:grid-cols-2 items-center px-6 py-8 sm:px-12 lg:px-16 xl:px-20 gap-10">

            <!-- BAGIAN KIRI -->
            <section class="flex flex-col justify-center">

                <!-- LOGO -->
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-16 h-16 bg-white rounded-2xl shadow-lg flex items-center justify-center">
                        <svg class="w-11 h-11 text-blue-700" viewBox="0 0 48 48" fill="none">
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
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-blue-950 tracking-tight">
                            IuranTransparan
                        </h1>
                        <p class="text-sm text-blue-900 font-medium">
                            Sistem Informasi Kas RT
                        </p>
                    </div>
                </div>

                <!-- LABEL -->
                <div class="mb-6">
                    <span class="inline-flex items-center gap-3 bg-white/85 backdrop-blur-md px-5 py-3 rounded-full shadow-md text-blue-900 font-semibold">
                        <span class="w-3 h-3 bg-green-500 rounded-full"></span>
                        Pengelolaan Kas RT Digital
                    </span>
                </div>

                <!-- JUDUL -->
                <div class="max-w-xl">
                    <h2 class="text-4xl sm:text-5xl xl:text-6xl font-extrabold text-blue-950 leading-tight tracking-tight">
                        Kelola Iuran Warga,
                        <span class="block text-blue-600">
                            Lebih Mudah dan Transparan.
                        </span>
                    </h2>

                    <p class="text-blue-950 text-base sm:text-lg mt-6 leading-relaxed max-w-lg">
                        Satu platform untuk mengelola kas RT, pembayaran iuran,
                        pengeluaran, dan kegiatan arisan warga secara terorganisir.
                    </p>
                </div>

                <!-- FITUR -->
                <div class="grid grid-cols-3 gap-3 mt-8 max-w-xl">

                    <div class="bg-white/90 backdrop-blur-md rounded-2xl p-3 sm:p-4 text-center shadow-lg border border-white/80">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <svg class="w-7 h-7 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 7h18v13H3zM3 7l3-4h12l3 4M7 12h10"/>
                            </svg>
                        </div>
                        <p class="text-xs sm:text-sm font-bold text-blue-950">Kas RT</p>
                        <p class="text-xs text-blue-700">Terorganisir</p>
                    </div>

                    <div class="bg-white/90 backdrop-blur-md rounded-2xl p-3 sm:p-4 text-center shadow-lg border border-white/80">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <svg class="w-7 h-7 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M3 17l6-6 4 4 8-9M15 6h6v6"/>
                            </svg>
                        </div>
                        <p class="text-xs sm:text-sm font-bold text-blue-950">Pembayaran</p>
                        <p class="text-xs text-blue-700">Transparan</p>
                    </div>

                    <div class="bg-white/90 backdrop-blur-md rounded-2xl p-3 sm:p-4 text-center shadow-lg border border-white/80">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <svg class="w-7 h-7 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m6-10a4 4 0 100-8 4 4 0 000 8zm14 10v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                            </svg>
                        </div>
                        <p class="text-xs sm:text-sm font-bold text-blue-950">Untuk</p>
                        <p class="text-xs text-blue-700">Warga RT</p>
                    </div>

                </div>

                <!-- FOOTER -->
                <p class="text-xs sm:text-sm text-blue-950 font-semibold mt-8">
                    © {{ date('Y') }} IuranTransparan. Kelola Kas RT dengan Transparan.
                </p>

            </section>


            <!-- BAGIAN KANAN: LOGIN -->
            <section class="flex items-center justify-center">

                <div class="w-full max-w-md bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl shadow-blue-950/20 border border-white p-7 sm:p-9">

                    <!-- ICON -->
                    <div class="flex justify-center mb-5">
                        <div class="w-16 h-16 rounded-2xl bg-blue-100 flex items-center justify-center">
                            <svg class="w-9 h-9 text-blue-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" d="M15 7a3 3 0 11-6 0 3 3 0 016 0zM5 20a7 7 0 0114 0"/>
                            </svg>
                        </div>
                    </div>

                    <!-- JUDUL LOGIN -->
                    <div class="text-center mb-7">
                        <h2 class="text-3xl font-extrabold text-blue-950">
                            Selamat Datang!
                        </h2>
                        <p class="text-slate-500 mt-3 text-sm sm:text-base">
                            Silakan masuk menggunakan akun Anda untuk melanjutkan.
                        </p>
                    </div>

                    <!-- PESAN STATUS -->
                    @if (session('status'))
                        <div class="mb-5 p-4 rounded-xl bg-green-50 text-green-700 text-sm">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- FORM -->
                    <form method="POST" action="{{ route('login') }}" class="space-y-5">
                        @csrf

                        <!-- EMAIL -->
                        <div>
                            <label for="email" class="block text-sm font-bold text-blue-950 mb-2">
                                Alamat Email
                            </label>

                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="nama@email.com"
                                class="w-full px-4 py-3.5 border border-blue-100 rounded-xl bg-slate-50 focus:bg-white text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                            >

                            @error('email')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- PASSWORD -->
                        <div>
                            <label for="password" class="block text-sm font-bold text-blue-950 mb-2">
                                Password
                            </label>

                            <input
                                id="password"
                                type="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Masukkan password"
                                class="w-full px-4 py-3.5 border border-blue-100 rounded-xl bg-slate-50 focus:bg-white text-slate-800 placeholder-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none transition"
                            >

                            @error('password')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- INGAT SAYA -->
                        <div class="flex items-center">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 rounded border-blue-300 text-blue-600 focus:ring-blue-500"
                            >
                            <label for="remember_me" class="ml-3 text-sm text-slate-600">
                                Ingat saya
                            </label>
                        </div>

                        <!-- TOMBOL LOGIN -->
                        <button
                            type="submit"
                            class="w-full flex items-center justify-center gap-3 bg-gradient-to-r from-blue-700 to-blue-600 hover:from-blue-800 hover:to-blue-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-blue-600/25 transition duration-200 hover:-translate-y-0.5"
                        >
                            Masuk ke Dashboard

                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-width="2" stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </button>

                    </form>

                    <!-- LINK DAFTAR -->
                    <p class="mt-5 text-center text-sm text-slate-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-bold text-blue-700 hover:text-blue-900 hover:underline">Daftar di sini</a>
                    </p>

                    <!-- FOOTER LOGIN -->
                    <div class="mt-7 pt-5 border-t border-blue-100 text-center">
                        <p class="text-xs text-slate-500 leading-relaxed">
                            Akses sistem hanya untuk Bendahara dan Warga
                            yang telah terdaftar.
                        </p>

                        <p class="text-xs text-blue-700 font-bold mt-3">
                            IuranTransparan — Bersama Membangun Lingkungan.
                        </p>
                    </div>

                </div>

            </section>

        </div>
    </div>
</x-guest-layout>