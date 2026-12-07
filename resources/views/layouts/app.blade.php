@php
    $user = auth()->user();
    $isBendahara = $user->peran === 'bendahara';

    // Ikon (Heroicons outline, 24x24)
    $ikon = [
        'dashboard' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z',
        'warga'     => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'iuran'     => 'M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z',
        'bayar'     => 'M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z',
        'verifikasi'=> 'M9 12.75L11.25 15 15 9.75M21 12c0 1.268-.63 2.39-1.593 3.068a3.745 3.745 0 01-1.043 3.296 3.745 3.745 0 01-3.296 1.043A3.745 3.745 0 0112 21c-1.268 0-2.39-.63-3.068-1.593a3.746 3.746 0 01-3.296-1.043 3.745 3.745 0 01-1.043-3.296A3.745 3.745 0 013 12c0-1.268.63-2.39 1.593-3.068a3.745 3.745 0 011.043-3.296 3.746 3.746 0 013.296-1.043A3.746 3.746 0 0112 3c1.268 0 2.39.63 3.068 1.593a3.746 3.746 0 013.296 1.043 3.746 3.746 0 011.043 3.296A3.745 3.745 0 0121 12z',
        'keluar'    => 'M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6h-.75m0 0v-.375c0-.621.504-1.125 1.125-1.125H20.25M2.25 6v9m18-10.5v.75c0 .414.336.75.75.75h.75m-1.5-1.5h.375c.621 0 1.125.504 1.125 1.125v9.75c0 .621-.504 1.125-1.125 1.125h-.375m1.5-1.5H21a.75.75 0 00-.75.75v.75m0 0H3.75m0 0h-.375a1.125 1.125 0 01-1.125-1.125V15m1.5 1.5v-.75A.75.75 0 003 15h-.75M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm3 0h.008v.008H18V10.5zm-12 0h.008v.008H6V10.5z',
        'jadwal'    => 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5',
        'laporan'   => 'M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z',
        'pengeluaran'=> 'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'arisan'    => 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z',
    ];

    // Jumlah jadwal bayar cash yang menunggu persetujuan (lencana di menu bendahara).
    $jadwalMenunggu = $isBendahara
        ? (int) rescue(fn () => \App\Models\CashAppointment::where('status', 'menunggu')->count(), 0, false)
        : 0;

    // Struktur menu: [label grup, [[rute, pola aktif, label, ikon], ...]]
    $menu = $isBendahara
        ? [
            [null, [
                ['bendahara.dashboard', ['bendahara.dashboard'], 'Dashboard', 'dashboard'],
            ]],
            ['Pengelolaan', [
                ['residents.index', ['residents.*'], 'Data Warga', 'warga'],
                ['iuran.index', ['iuran.*'], 'Jenis Iuran', 'iuran'],
                ['pembayaran.index', ['pembayaran.index', 'pembayaran.show'], 'Pembayaran', 'bayar'],
                ['pembayaran.verifikasi', ['pembayaran.verifikasi'], 'Verifikasi Pembayaran', 'verifikasi'],
                ['jadwal-tunai.index', ['jadwal-tunai.*'], 'Jadwal Bayar Cash', 'jadwal', $jadwalMenunggu],
                ['pengeluaran.index', ['pengeluaran.*'], 'Pengeluaran', 'pengeluaran'],
                ['laporan.bulanan', ['laporan.*'], 'Laporan', 'laporan'],
            ]],
            ['Menu Lainnya', [
                ['arisan.index', ['arisan.*'], 'Arisan', 'arisan'],
            ]],
        ]
        : [
            [null, [
                ['warga.dashboard', ['warga.dashboard'], 'Dashboard', 'dashboard'],
            ]],
            ['Layanan Warga', [
                ['pembayaran.saya', ['pembayaran.saya', 'jadwal-tunai.*'], 'Tagihan Iuran', 'iuran'],
                ['pembayaran.riwayat', ['pembayaran.riwayat'], 'Riwayat Pembayaran', 'bayar'],
                ['arisan.saya', ['arisan.*'], 'Arisan Saya', 'arisan'],
            ]],
        ];

    $inisial = mb_strtoupper(mb_substr($user->name, 0, 1));
    $tanggal = now()->locale('id')->translatedFormat('l, j F Y');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'IuranTransparan') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100 text-slate-800">

<div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="min-h-screen lg:flex">

    {{-- Latar gelap saat sidebar terbuka di HP --}}
    <div x-cloak x-show="sidebarOpen" x-transition.opacity
         @click="sidebarOpen = false"
         class="fixed inset-0 z-40 bg-slate-900/60 lg:hidden"></div>

    {{-- SIDEBAR --}}
    <aside class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-slate-900 text-white
                  transform transition-transform duration-200 ease-out
                  lg:static lg:translate-x-0 lg:shrink-0"
           :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">

        {{-- Logo --}}
        <div class="flex items-center justify-between gap-3 border-b border-slate-800 px-6 py-6">
            <a href="{{ route('dashboard') }}" class="block">
                <span class="text-xl font-extrabold tracking-tight">
                    Iuran<span class="text-blue-400">Transparan</span>
                </span>
                <span class="mt-1 block text-xs text-slate-400">Sistem Informasi Kas RT</span>
            </a>

            <button type="button" @click="sidebarOpen = false"
                    class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white lg:hidden"
                    aria-label="Tutup menu">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        {{-- Menu --}}
        <nav class="sidebar-scroll flex-1 space-y-1 overflow-y-auto px-3 py-5" aria-label="Menu utama">
            @foreach ($menu as [$grup, $items])
                @if ($grup)
                    <p class="px-3 pb-2 pt-5 text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        {{ $grup }}
                    </p>
                @endif

                @foreach ($items as $item)
                    @php
                        [$rute, $pola, $label, $kunci] = $item;
                        $lencana = $item[4] ?? 0;
                        $aktif = request()->routeIs(...$pola);
                    @endphp
                    <a href="{{ route($rute) }}"
                       @if ($aktif) aria-current="page" @endif
                       class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium
                              {{ $aktif
                                    ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30'
                                    : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <svg class="h-5 w-5 shrink-0 {{ $aktif ? 'text-white' : 'text-slate-400 group-hover:text-white' }}"
                             fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $ikon[$kunci] }}"/>
                        </svg>
                        <span>{{ $label }}</span>
                        @if ($lencana > 0)
                            <span class="ml-auto rounded-full bg-amber-500 px-2 py-0.5 text-[11px] font-bold text-white">{{ $lencana }}</span>
                        @endif
                    </a>
                @endforeach
            @endforeach
        </nav>

        {{-- Info pengguna --}}
        <div class="border-t border-slate-800 p-4">
            <div class="flex items-center gap-3 rounded-xl bg-slate-800/60 px-3 py-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-600 text-sm font-bold">
                    {{ $inisial }}
                </div>
                <div class="min-w-0">
                    <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                    <p class="text-xs text-slate-400">{{ $isBendahara ? 'Bendahara' : 'Warga' }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- KONTEN UTAMA --}}
    <div class="flex min-h-screen min-w-0 flex-1 flex-col">

        {{-- TOPBAR --}}
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="flex items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">

                <div class="flex items-center gap-3">
                    <button type="button" @click="sidebarOpen = true"
                            class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                            aria-label="Buka menu">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <p class="hidden text-sm font-medium text-slate-500 sm:block">{{ $tanggal }}</p>
                    <p class="text-sm font-semibold text-slate-700 sm:hidden">IuranTransparan</p>
                </div>

                <div class="flex items-center gap-2 sm:gap-3">
                    <a href="{{ route('profile.edit') }}"
                       class="flex h-10 items-center gap-2 rounded-lg px-3 text-sm font-medium text-slate-600 hover:bg-slate-100 hover:text-blue-700
                              {{ request()->routeIs('profile.*') ? 'bg-slate-100 text-blue-700' : '' }}">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/></svg>
                        <span class="hidden sm:inline">Profil</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit"
                                class="flex h-10 items-center gap-2 rounded-lg bg-red-50 px-3 text-sm font-medium text-red-600 hover:bg-red-100 sm:px-4">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                            <span class="hidden sm:inline">Keluar</span>
                        </button>
                    </form>
                </div>
            </div>
        </header>

        {{-- JUDUL HALAMAN --}}
        @isset($header)
            <div class="px-4 pt-6 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        @endisset

        {{-- ISI HALAMAN --}}
        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            {{ $slot }}
        </main>

        <footer class="px-4 pb-6 text-center text-xs text-slate-400 sm:px-6 lg:px-8">
            © {{ date('Y') }} IuranTransparan — Kelola kas RT dengan transparan.
        </footer>
    </div>
</div>

</body>
</html>
