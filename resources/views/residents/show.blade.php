<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Detail Warga
            </h2>

            <div class="flex gap-2">
                <a href="{{ route('residents.index') }}"
                    class="rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                    Kembali
                </a>

                <a href="{{ route('residents.edit', $resident) }}"
                    class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700">
                    Ubah Warga
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Informasi Warga --}}
            <div class="mb-6 overflow-hidden bg-white shadow-sm sm:rounded-lg">
                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Informasi Warga
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Data identitas dan informasi tempat tinggal warga.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">

                    <div>
                        <p class="text-sm text-gray-500">Nama Lengkap</p>
                        <p class="mt-1 font-semibold text-gray-800">
                            {{ $resident->nama }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Nomor HP</p>
                        <p class="mt-1 font-semibold text-gray-800">
                            {{ $resident->no_hp }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Alamat / Blok</p>
                        <p class="mt-1 font-semibold text-gray-800">
                            {{ $resident->alamat }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Tanggal Mulai Tinggal</p>
                        <p class="mt-1 font-semibold text-gray-800">
                            {{ $resident->tanggal_mulai_tinggal->format('d/m/Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Status Warga</p>
                        <div class="mt-1">
                            <x-status-badge :status="$resident->status" />
                        </div>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Keikutsertaan Arisan</p>
                        <p class="mt-1 font-semibold text-gray-800">
                            {{ $resident->ikut_arisan ? 'Ikut Arisan' : 'Tidak Ikut Arisan' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Akun Login</p>
                        <p class="mt-1 font-semibold text-gray-800">
                            {{ $resident->user?->name ?? 'Belum terhubung' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">Email Akun</p>
                        <p class="mt-1 font-semibold text-gray-800">
                            {{ $resident->user?->email ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Riwayat Pembayaran --}}
            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">

                <div class="border-b border-gray-200 px-6 py-5">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Riwayat Pembayaran
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Daftar pembayaran iuran yang tercatat untuk warga ini.
                    </p>
                </div>

                @if ($resident->payments->isEmpty())

                    <div class="px-6 py-12 text-center">
                        <p class="font-semibold text-gray-700">
                            Belum ada riwayat pembayaran
                        </p>
                        <p class="mt-1 text-sm text-gray-500">
                            Riwayat pembayaran warga akan muncul di sini.
                        </p>
                    </div>

                @else

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">

                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left font-medium text-gray-600">
                                        Jenis Iuran
                                    </th>
                                    <th class="px-6 py-3 text-left font-medium text-gray-600">
                                        Periode
                                    </th>
                                    <th class="px-6 py-3 text-left font-medium text-gray-600">
                                        Jumlah
                                    </th>
                                    <th class="px-6 py-3 text-left font-medium text-gray-600">
                                        Metode
                                    </th>
                                    <th class="px-6 py-3 text-left font-medium text-gray-600">
                                        Tanggal Bayar
                                    </th>
                                    <th class="px-6 py-3 text-left font-medium text-gray-600">
                                        Status
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-100">
                                @foreach ($resident->payments as $payment)
                                    <tr>
                                        <td class="px-6 py-4 font-medium text-gray-800">
                                            {{ $payment->contributionType?->nama ?? '-' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $payment->periode }}
                                        </td>

                                        <td class="px-6 py-4 font-semibold">
                                            Rp {{ number_format($payment->jumlah, 0, ',', '.') }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ ucfirst($payment->metode) }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $payment->dibayar_pada
                                                ? $payment->dibayar_pada->format('d/m/Y')
                                                : '-' }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ ucfirst($payment->status) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                @endif
            </div>

        </div>
    </div>
</x-app-layout>
