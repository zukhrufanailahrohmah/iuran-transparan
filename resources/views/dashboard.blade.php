
<x-app-layout>

    <div class="space-y-8">

        <!-- HEADER DASHBOARD -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-blue-600">
                    Portal Warga / Dashboard
                </p>

                <h1 class="text-3xl font-bold text-slate-800 mt-1">
                    Dashboard Warga
                </h1>

                <p class="text-sm text-slate-500 mt-2">
                    Selamat datang, {{ Auth::user()->name }}! Pantau informasi iuran dan kegiatan warga di sini.
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl px-5 py-3 shadow-sm">
                <p class="text-xs text-slate-500">Status akun</p>
                <p class="font-semibold text-emerald-600 mt-1">
                    ● Warga Aktif
                </p>
            </div>
        </div>

        <!-- RINGKASAN TAGIHAN -->
        <div class="bg-gradient-to-r from-blue-950 via-blue-800 to-blue-600 rounded-2xl p-8 text-white shadow-lg">
            <div class="flex justify-between items-center gap-5">

                <div>
                    <p class="text-sm text-blue-100 font-medium">
                        Total Tagihan Iuran
                    </p>

                    <h2 class="text-4xl font-bold mt-3">
                        Rp0
                    </h2>

                    <p class="text-sm text-blue-100 mt-3">
                        Total tagihan yang perlu dibayarkan
                    </p>
                </div>

                <div class="bg-white/15 rounded-2xl p-5">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M12 8c-1.657 0-3 1.12-3 2.5S10.343 13 12 13s3 1.12 3 2.5S13.657 18 12 18m0-10V6m0 2v10m0 0v2m9-8a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>

            </div>
        </div>

        <!-- STATISTIK PEMBAYARAN -->
        <div>
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-800">
                    Ringkasan Pembayaran
                </h2>
                <p class="text-sm text-slate-500">
                    Informasi status pembayaran iuran Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                <!-- Lunas -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">
                                Pembayaran Lunas
                            </p>
                            <h3 class="text-2xl font-bold text-slate-800 mt-2">
                                0
                            </h3>
                        </div>

                        <div class="bg-emerald-100 text-emerald-600 p-3 rounded-xl">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Jumlah pembayaran yang telah lunas
                    </p>
                </div>

                <!-- Menunggu -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">
                                Menunggu Verifikasi
                            </p>
                            <h3 class="text-2xl font-bold text-slate-800 mt-2">
                                0
                            </h3>
                        </div>

                        <div class="bg-amber-100 text-amber-600 p-3 rounded-xl">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Pembayaran yang sedang diperiksa
                    </p>
                </div>

                <!-- Belum Bayar -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">
                                Belum Dibayar
                            </p>
                            <h3 class="text-2xl font-bold text-slate-800 mt-2">
                                0
                            </h3>
                        </div>

                        <div class="bg-red-100 text-red-600 p-3 rounded-xl">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Jumlah tagihan yang belum dibayar
                    </p>
                </div>

            </div>
        </div>

        <!-- MENU LAYANAN -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-800">
                    Menu Layanan Warga
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Akses informasi pembayaran dan kegiatan warga.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                <!-- Tagihan -->
                <div class="border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:bg-blue-50 transition">
                    <div class="bg-blue-100 text-blue-700 rounded-xl w-11 h-11 flex items-center justify-center mb-4 text-xl">
                        ▤
                    </div>

                    <h3 class="font-bold text-slate-800">
                        Tagihan Iuran
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Melihat daftar tagihan iuran yang harus dibayarkan.
                    </p>
                </div>

                <!-- Riwayat -->
                <div class="border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:bg-blue-50 transition">
                    <div class="bg-emerald-100 text-emerald-700 rounded-xl w-11 h-11 flex items-center justify-center mb-4 text-xl">
                        ↗
                    </div>

                    <h3 class="font-bold text-slate-800">
                        Riwayat Pembayaran
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Melihat riwayat transaksi pembayaran iuran.
                    </p>
                </div>

                <!-- Arisan -->
                <div class="border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:bg-blue-50 transition">
                    <div class="bg-purple-100 text-purple-700 rounded-xl w-11 h-11 flex items-center justify-center mb-4 text-xl">
                        ♧
                    </div>

                    <h3 class="font-bold text-slate-800">
                        Informasi Arisan
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Melihat informasi periode dan kegiatan arisan.
                    </p>
                </div>

            </div>
        </div>

        <!-- RIWAYAT PEMBAYARAN -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

            <h2 class="text-lg font-bold text-slate-800">
                Riwayat Pembayaran Terbaru
            </h2>

            <p class="text-sm text-slate-500 mt-1">
                Informasi transaksi pembayaran iuran Anda.
            </p>

            <div class="text-center py-10">
                <div class="bg-slate-100 rounded-full w-14 h-14 flex items-center justify-center mx-auto mb-3">
                    <span class="text-2xl text-slate-400">▤</span>
                </div>

                <p class="font-medium text-slate-600">
                    Belum ada riwayat pembayaran
                </p>

                <p class="text-sm text-slate-400 mt-1">
                    Riwayat transaksi akan muncul setelah Anda melakukan pembayaran.
                </p>
            </div>

        </div>

        <!-- INFORMASI ARISAN -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

            <div class="flex items-center gap-3 mb-3">
                <div class="bg-purple-100 text-purple-700 rounded-xl w-11 h-11 flex items-center justify-center text-xl">
                    ♧
                </div>

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Informasi Arisan
                    </h2>

                    <p class="text-sm text-slate-500">
                        Informasi kegiatan arisan warga.
                    </p>
                </div>
            </div>

            <div class="bg-slate-50 rounded-xl p-5 text-center mt-5">
                <p class="font-medium text-slate-600">
                    Belum ada informasi arisan
                </p>

                <p class="text-sm text-slate-400 mt-1">
                    Informasi periode dan jadwal arisan akan ditampilkan di sini.
                </p>
            </div>

        </div>

    </div>

</x-app-layout>
