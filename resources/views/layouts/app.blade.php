
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>IuranTransparan</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-100 text-slate-800">

    <div class="min-h-screen flex w-full">

        <!-- SIDEBAR -->
        <aside class="shrink-0 bg-slate-900 text-white flex flex-col min-h-screen"
               style="width: 256px; min-width: 256px;">

            <div class="px-6 py-7 border-b border-slate-700">
                <h1 class="text-2xl font-bold tracking-wide">
                    Iuran<span class="text-blue-400">Transparan</span>
                </h1>
                <p class="text-xs text-slate-400 mt-2">
                    Sistem Informasi Kas RT
                </p>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-2">

                <p class="text-xs uppercase tracking-wider text-slate-400 px-3 mb-3">
                    Menu Utama
                </p>

                @if(auth()->user()->peran === 'bendahara')

                    <a href="{{ route('bendahara.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-600 text-white">
                        <span>▦</span>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <div class="mt-6 px-3 text-xs uppercase tracking-wider text-slate-400">
                        Pengelolaan
                    </div>

                    <div class="px-4 py-3 text-slate-400 text-sm">Data Warga</div>
                    <div class="px-4 py-3 text-slate-400 text-sm">Jenis Iuran</div>
                    <div class="px-4 py-3 text-slate-400 text-sm">Pembayaran</div>
                    <div class="px-4 py-3 text-slate-400 text-sm">Pengeluaran</div>
                    <div class="px-4 py-3 text-slate-400 text-sm">Laporan</div>
                    <div class="px-4 py-3 text-slate-400 text-sm">Arisan</div>

                @else

                    <a href="{{ route('warga.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-lg bg-blue-600 text-white">
                        <span>▦</span>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    <div class="mt-6 px-3 text-xs uppercase tracking-wider text-slate-400">
                        Layanan Warga
                    </div>

                    <div class="px-4 py-3 text-slate-400 text-sm">Tagihan Iuran</div>
                    <div class="px-4 py-3 text-slate-400 text-sm">Riwayat Pembayaran</div>
                    <div class="px-4 py-3 text-slate-400 text-sm">Informasi Arisan</div>

                @endif

            </nav>

            <div class="px-6 py-5 border-t border-slate-700">
                <p class="text-sm font-medium">
                    {{ auth()->user()->name }}
                </p>
                <p class="text-xs text-slate-400 mt-1">
                    {{ auth()->user()->peran === 'bendahara' ? 'Bendahara' : 'Warga' }}
                </p>
            </div>

        </aside>

        <!-- KONTEN UTAMA -->
        <div class="flex-1 min-w-0 flex flex-col">

            <!-- HEADER -->
            <header class="bg-white border-b border-slate-200 px-8 py-5">

                <div class="flex justify-between items-center w-full gap-4">

                    <div class="flex flex-col justify-center">
                        <h2 class="text-lg font-semibold text-slate-800 leading-6">
                            Sistem Informasi Iuran RT
                        </h2>
                        <p class="text-sm text-slate-500 mt-1">
                            Selamat datang di IuranTransparan
                        </p>
                    </div>

                    <!-- PROFIL DAN KELUAR -->
                    <div class="flex items-center gap-4 shrink-0">

                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center justify-center h-10 px-4 text-sm font-medium text-slate-600 hover:text-blue-600 rounded-lg hover:bg-slate-50">
                            Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit"
                                    class="flex items-center justify-center h-10 px-5 rounded-lg bg-red-50 text-red-600 text-sm font-medium hover:bg-red-100">
                                Keluar
                            </button>
                        </form>

                    </div>

                </div>

            </header>

            <!-- PAGE HEADING -->
            @isset($header)
                <div class="px-6 md:px-8 pt-7">
                    {{ $header }}
                </div>
            @endisset

            <!-- ISI HALAMAN -->
            <main class="flex-1 p-6 md:p-8">
                {{ $slot }}
            </main>

        </div>

    </div>

</body>
</html>
