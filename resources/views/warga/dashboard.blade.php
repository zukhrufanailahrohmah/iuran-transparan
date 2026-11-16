<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Warga
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    Selamat Datang, Warga!
                </h3>
                <p class="text-gray-500 mt-1">
                    Pantau informasi iuran dan pembayaran kas RT melalui IuranTransparan.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-xl shadow-sm border">
                    <p class="text-sm text-gray-500">Tagihan Iuran</p>
                    <h3 class="text-2xl font-bold text-blue-700 mt-2">Rp0</h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border">
                    <p class="text-sm text-gray-500">Pembayaran Lunas</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">0</h3>
                </div>

                <div class="bg-white p-6 rounded-xl shadow-sm border">
                    <p class="text-sm text-gray-500">Pembayaran Tertunda</p>
                    <h3 class="text-2xl font-bold text-yellow-600 mt-2">0</h3>
                </div>

            </div>

            <div class="bg-white rounded-xl shadow-sm border p-6 mt-6">
                <h3 class="font-semibold text-lg text-gray-800 mb-2">
                    Informasi Pembayaran
                </h3>

                <p class="text-gray-500 text-sm">
                    Informasi tagihan, pembayaran, dan riwayat transaksi akan ditampilkan di sini.
                </p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-5">

                    <div class="p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-semibold text-blue-800">Tagihan Iuran</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Melihat tagihan kas RT yang perlu dibayarkan.
                        </p>
                    </div>

                    <div class="p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-semibold text-blue-800">Riwayat Pembayaran</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Melihat riwayat pembayaran iuran.
                        </p>
                    </div>

                    <div class="p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-semibold text-blue-800">Informasi Arisan</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Melihat informasi periode dan pembayaran arisan.
                        </p>
                    </div>

                    <div class="p-4 bg-blue-50 rounded-lg">
                        <h4 class="font-semibold text-blue-800">Laporan Kas</h4>
                        <p class="text-sm text-gray-600 mt-1">
                            Melihat informasi transparansi keuangan RT.
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
