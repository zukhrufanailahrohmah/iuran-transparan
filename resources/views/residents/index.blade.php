<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Data warga') }}
            </h2>
            <x-link-button :href="route('residents.create')">Tambah warga</x-link-button>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <x-flash-sukses />

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">

                {{-- Pencarian dan filter status --}}
                <form method="GET" action="{{ route('residents.index') }}"
                    class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end">

                    <div class="flex-1">
                        <x-input-label for="q" value="Cari warga" />
                        <x-text-input id="q" name="q" type="search"
                            class="mt-1 block w-full"
                            :value="request('q')"
                            placeholder="Nama, alamat, atau nomor HP"/>
                    </div>

                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status"
                            class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Semua</option>
                            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-3">
                        <x-primary-button>Cari</x-primary-button>
                        <a href="{{ route('residents.index') }}"
                            class="text-sm text-gray-600 underline hover:text-gray-900">
                            Atur ulang
                        </a>
                    </div>
                </form>

                {{-- Tabel data warga --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Nama</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Alamat atau blok</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Nomor HP</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Mulai tinggal</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Akun login</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Arisan</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                                <th class="px-4 py-3 text-right font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($residents as $resident)
                                @php
                                    $pesanKonfirmasi = ($resident->isAktif() ? 'Nonaktifkan ' : 'Aktifkan ') . $resident->nama . '?';
                                @endphp

                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">
                                        {{ $resident->nama }}
                                    </td>

                                    <td class="px-4 py-3">{{ $resident->alamat }}</td>

                                    <td class="px-4 py-3">{{ $resident->no_hp }}</td>

                                    <td class="px-4 py-3">
                                        {{ $resident->tanggal_mulai_tinggal->format('d/m/Y') }}
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ $resident->user?->email ?? '-' }}
                                    </td>

                                    <td class="px-4 py-3">
                                        @if ($resident->ikut_arisan)
                                            <span class="inline-flex rounded-full bg-green-100 px-3 py-1 text-xs font-medium text-green-700">
                                                Ikut
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-gray-600">
                                                Tidak ikut
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-3">
                                        <x-status-badge :status="$resident->status" />
                                    </td>

                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-4 whitespace-nowrap">

                                            {{-- Detail warga --}}
                                            <a href="{{ route('residents.show', $resident) }}"
                                                class="font-medium text-blue-600 hover:text-blue-800">
                                                Detail
                                            </a>

                                            {{-- Ubah data warga --}}
                                            <a href="{{ route('residents.edit', $resident) }}"
                                                class="font-medium text-indigo-600 hover:text-indigo-800">
                                                Ubah
                                            </a>

                                            {{-- Aktifkan / nonaktifkan --}}
                                            <form method="POST"
                                                action="{{ route('residents.status', $resident) }}"
                                                onsubmit="return confirm({{ Js::from($pesanKonfirmasi) }})">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="font-medium {{ $resident->isAktif() ? 'text-red-600 hover:text-red-800' : 'text-green-700 hover:text-green-900' }}">
                                                    {{ $resident->isAktif() ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-10 text-center text-gray-500">
                                        Belum ada warga yang cocok. Ubah kata kunci pencarian atau tambahkan warga baru.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $residents->links() }}
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
