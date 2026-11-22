<x-app-layout>

    <div class="space-y-8">

        <!-- Header Dashboard -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm font-medium text-blue-600">
                    Ringkasan Keuangan RT
                </p>

                <h1 class="text-3xl font-bold text-slate-800 mt-1">
                    Dashboard Bendahara
                </h1>

                <p class="text-sm text-slate-500 mt-2">
                    Selamat datang, {{ Auth::user()->name }}!
                    Kelola keuangan RT dengan mudah.
                </p>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl px-5 py-3 shadow-sm">
                <p class="text-xs text-slate-500">Status akun</p>
                <p class="font-semibold text-emerald-600 mt-1">
                    ● Bendahara Aktif
                </p>
            </div>
        </div>

        <!-- Saldo Utama -->
        <div class="relative overflow-hidden bg-gradient-to-r from-blue-950 via-blue-800 to-blue-600 rounded-2xl p-8 text-white shadow-lg">
            <div class="relative z-10 flex justify-between items-center gap-5">
                <div>
                    <p class="text-blue-100 text-sm font-medium">
                        Total Saldo Kas RT
                    </p>

                    <h2 class="text-4xl font-bold mt-3">
                        Rp{{ number_format($saldoKas, 0, ',', '.') }}
                    </h2>

                    <p class="text-sm text-blue-100 mt-3">
                        Saldo dihitung dari total pemasukan dikurangi total pengeluaran.
                    </p>
                </div>

                <div class="bg-white/15 rounded-2xl p-5">
                    <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.5"
                              d="M3 7h18M5 7V5a2 2 0 012-2h10a2 2 0 012 2v2M5 7v12a2 2 0 002 2h10a2 2 0 002-2V7M9 12h6m-6 4h4"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Statistik Keuangan -->
        <div>
            <div class="mb-4">
                <h2 class="text-lg font-bold text-slate-800">
                    Statistik Keuangan
                </h2>

                <p class="text-sm text-slate-500">
                    Informasi ringkas keuangan dan data warga.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                <!-- Total Pemasukan -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">
                                Total Pemasukan
                            </p>

                            <h3 class="text-2xl font-bold text-slate-800 mt-2">
                                Rp{{ number_format($totalPemasukan, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="bg-emerald-100 text-emerald-600 p-3 rounded-xl">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 19V5m-7 7l7-7 7 7"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Akumulasi pembayaran berstatus lunas
                    </p>
                </div>

                <!-- Total Pengeluaran -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">
                                Total Pengeluaran
                            </p>

                            <h3 class="text-2xl font-bold text-slate-800 mt-2">
                                Rp{{ number_format($totalPengeluaran, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="bg-red-100 text-red-600 p-3 rounded-xl">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 5v14m-7-7l7 7 7-7"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Akumulasi pengeluaran berstatus aktif
                    </p>
                </div>

                <!-- Total Warga -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">
                                Total Warga Aktif
                            </p>

                            <h3 class="text-2xl font-bold text-slate-800 mt-2">
                                {{ number_format($totalWarga, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="bg-blue-100 text-blue-600 p-3 rounded-xl">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 100-8 4 4 0 000 8zM12 7a4 4 0 11-8 0 4 4 0 018 0m8 7a4 4 0 014 4v3"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Jumlah warga dengan status aktif
                    </p>
                </div>

                <!-- Menunggu Verifikasi -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm hover:shadow-md transition">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm text-slate-500">
                                Menunggu Verifikasi
                            </p>

                            <h3 class="text-2xl font-bold text-slate-800 mt-2">
                                {{ number_format($menungguVerifikasi, 0, ',', '.') }}
                            </h3>
                        </div>

                        <div class="bg-amber-100 text-amber-600 p-3 rounded-xl">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-4">
                        Pembayaran yang perlu diperiksa
                    </p>
                </div>

            </div>
        </div>

        <!-- Menu Pengelolaan -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

            <div class="mb-6">
                <h2 class="text-lg font-bold text-slate-800">
                    Menu Pengelolaan
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Pilih menu untuk mengelola data keuangan dan kegiatan warga.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

                <!-- Data Warga -->
                <a href="{{ route('residents.index') }}"
                   class="block border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:bg-blue-50 transition">

                    <div class="bg-blue-100 text-blue-700 rounded-xl w-11 h-11 flex items-center justify-center mb-4 text-xl">
                        ♙
                    </div>

                    <h3 class="font-bold text-slate-800">Data Warga</h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Mengelola informasi dan data warga RT.
                    </p>
                </a>

                <!-- Jenis Iuran -->
                <a href="{{ route('iuran.index') }}"
                   class="block border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:bg-blue-50 transition">

                    <div class="bg-indigo-100 text-indigo-700 rounded-xl w-11 h-11 flex items-center justify-center mb-4 text-xl">
                        ▤
                    </div>

                    <h3 class="font-bold text-slate-800">Jenis Iuran</h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Mengatur jenis dan nominal iuran warga.
                    </p>
                </a>

                <!-- Pembayaran -->
                <a href="{{ route('pembayaran.index') }}"
                   class="block border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:bg-blue-50 transition">

                    <div class="bg-emerald-100 text-emerald-700 rounded-xl w-11 h-11 flex items-center justify-center mb-4 text-xl">
                        ↗
                    </div>

                    <h3 class="font-bold text-slate-800">Pembayaran</h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Memeriksa dan mengelola pembayaran iuran.
                    </p>
                </a>

                <!-- Pengeluaran -->
                <a href="{{ route('pengeluaran.index') }}"
                   class="block border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:bg-blue-50 transition">

                    <div class="bg-red-100 text-red-700 rounded-xl w-11 h-11 flex items-center justify-center mb-4 text-xl">
                        ↘
                    </div>

                    <h3 class="font-bold text-slate-800">Pengeluaran</h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Mencatat pengeluaran keuangan kas RT.
                    </p>
                </a>

                <!-- Laporan Keuangan -->
                <a href="{{ route('laporan.bulanan') }}"
                   class="block border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:bg-blue-50 transition">

                    <div class="bg-amber-100 text-amber-700 rounded-xl w-11 h-11 flex items-center justify-center mb-4 text-xl">
                        ▥
                    </div>

                    <h3 class="font-bold text-slate-800">Laporan Keuangan</h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Melihat laporan pemasukan dan pengeluaran.
                    </p>
                </a>

                <!-- Arisan -->
                <div class="border border-slate-200 rounded-xl p-5 hover:border-blue-400 hover:bg-blue-50 transition">
                    <div class="bg-purple-100 text-purple-700 rounded-xl w-11 h-11 flex items-center justify-center mb-4 text-xl">
                        ♧
                    </div>

                    <h3 class="font-bold text-slate-800">Arisan</h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Mengelola periode dan pembayaran arisan.
                    </p>
                </div>

            </div>
        </div>

        <!-- Aktivitas Terbaru -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

            <h2 class="text-lg font-bold text-slate-800">
                Aktivitas Terbaru
            </h2>

            <p class="text-sm text-slate-500 mt-1 mb-5">
                Lima aktivitas pembayaran terbaru.
            </p>

            @forelse ($aktivitasTerbaru as $aktivitas)

                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 py-4 border-b border-slate-100 last:border-0">

                    <div>
                        <p class="font-semibold text-slate-800">
                            {{ $aktivitas->resident->nama ?? 'Warga tidak ditemukan' }}
                        </p>

                        <p class="text-sm text-slate-500 mt-1">
                            {{ $aktivitas->contributionType->nama ?? 'Jenis iuran tidak ditemukan' }}
                            · Periode {{ $aktivitas->periode }}
                        </p>

                        <p class="text-xs text-slate-400 mt-1">
                            {{ $aktivitas->created_at->format('d/m/Y H:i') }}
                        </p>
                    </div>

                    <div class="sm:text-right">
                        <p class="font-bold text-slate-800">
                            Rp{{ number_format($aktivitas->jumlah, 0, ',', '.') }}
                        </p>

                        @if ($aktivitas->status === 'lunas')
                            <span class="inline-block mt-1 px-3 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">
                                Lunas
                            </span>

                        @elseif ($aktivitas->status === 'menunggu_verifikasi')
                            <span class="inline-block mt-1 px-3 py-1 text-xs font-medium rounded-full bg-amber-100 text-amber-700">
                                Menunggu Verifikasi
                            </span>

                        @elseif ($aktivitas->status === 'ditolak')
                            <span class="inline-block mt-1 px-3 py-1 text-xs font-medium rounded-full bg-red-100 text-red-700">
                                Ditolak
                            </span>

                        @elseif ($aktivitas->status === 'dibatalkan')
                            <span class="inline-block mt-1 px-3 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-600">
                                Dibatalkan
                            </span>

                        @else
                            <span class="inline-block mt-1 px-3 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-600">
                                {{ $aktivitas->status }}
                            </span>
                        @endif
                    </div>

                </div>

            @empty

                <div class="text-center py-10">
                    <div class="bg-slate-100 rounded-full w-14 h-14 flex items-center justify-center mx-auto mb-3">
                        <span class="text-2xl text-slate-400">▤</span>
                    </div>

                    <p class="font-medium text-slate-600">
                        Belum ada aktivitas
                    </p>

                    <p class="text-sm text-slate-400 mt-1">
                        Aktivitas pembayaran akan muncul setelah transaksi tercatat.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

</x-app-layout>
