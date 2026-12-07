<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>IuranTransparan — Sistem Informasi Kas RT</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-slate-50 text-slate-800">

<div class="relative min-h-screen overflow-hidden bg-gradient-to-br from-sky-100 via-white to-blue-100">

    <div class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-blue-200/50 blur-3xl"></div>
    <div class="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-sky-300/30 blur-3xl"></div>

    <div class="relative mx-auto flex min-h-screen max-w-6xl flex-col px-6">

        {{-- Navigasi --}}
        <header class="flex items-center justify-between py-6">
            <span class="text-xl font-extrabold tracking-tight text-blue-950">
                Iuran<span class="text-blue-600">Transparan</span>
            </span>

            <nav class="flex items-center gap-2">
                @auth
                    <a href="{{ url('/dashboard') }}"
                       class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                        Masuk
                    </a>
                @endauth
            </nav>
        </header>

        {{-- Hero --}}
        <main class="flex flex-1 flex-col items-center justify-center py-12 text-center">
            <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-blue-900 shadow-sm ring-1 ring-blue-100">
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                Pengelolaan Kas RT Digital
            </span>

            <h1 class="mt-6 max-w-3xl text-4xl font-extrabold leading-tight tracking-tight text-blue-950 sm:text-5xl lg:text-6xl">
                Kelola Iuran Warga,
                <span class="block text-blue-600">Lebih Mudah dan Transparan.</span>
            </h1>

            <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-600 sm:text-lg">
                Satu platform untuk mengelola kas RT, pembayaran iuran, pengeluaran,
                dan kegiatan arisan warga secara terorganisir.
            </p>

            <div class="mt-9 flex flex-col items-center gap-3 sm:flex-row">
                <a href="{{ auth()->check() ? url('/dashboard') : route('login') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-7 py-3.5 font-semibold text-white shadow-lg shadow-blue-600/25 hover:-translate-y-0.5 hover:bg-blue-700">
                    {{ auth()->check() ? 'Buka Dashboard' : 'Masuk ke Sistem' }}
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>

            {{-- Fitur --}}
            <div class="mt-16 grid w-full max-w-4xl gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-white bg-white/80 p-6 text-left shadow-sm backdrop-blur">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/></svg>
                    </div>
                    <h3 class="mt-4 font-bold text-blue-950">Pembayaran Iuran</h3>
                    <p class="mt-1 text-sm text-slate-600">Tunai, transfer, dan online — lengkap dengan kuitansi.</p>
                </div>

                <div class="rounded-2xl border border-white bg-white/80 p-6 text-left shadow-sm backdrop-blur">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/></svg>
                    </div>
                    <h3 class="mt-4 font-bold text-blue-950">Laporan Transparan</h3>
                    <p class="mt-1 text-sm text-slate-600">Pemasukan dan pengeluaran kas tercatat dan bisa dilaporkan.</p>
                </div>

                <div class="rounded-2xl border border-white bg-white/80 p-6 text-left shadow-sm backdrop-blur">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-blue-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                    </div>
                    <h3 class="mt-4 font-bold text-blue-950">Arisan Warga</h3>
                    <p class="mt-1 text-sm text-slate-600">Periode, pendaftaran, dan putaran arisan dalam satu tempat.</p>
                </div>
            </div>
        </main>

        <footer class="py-6 text-center text-xs text-slate-500">
            © {{ date('Y') }} IuranTransparan — Bersama Membangun Lingkungan.
        </footer>
    </div>
</div>

</body>
</html>
