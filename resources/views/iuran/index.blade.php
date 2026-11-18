<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Jenis iuran') }}
            </h2>
            <a href="{{ route('iuran.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">Tambah jenis iuran</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('sukses'))
    <div class="mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800" role="status">
        {{ session('sukses') }}
    </div>
@endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                {{-- Filter status --}}
                <form method="GET" action="{{ route('iuran.index') }}" class="mb-6 flex items-end gap-3">
                    <div>
                        <x-input-label for="status" value="Status" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                            <option value="">Semua</option>
                            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
                            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
                        </select>
                    </div>
                    <x-primary-button>Terapkan</x-primary-button>
                    <a href="{{ route('iuran.index') }}" class="pb-2 text-sm text-gray-600 underline hover:text-gray-900">Atur ulang</a>
                </form>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Nama iuran</th>
                                <th class="px-4 py-3 text-right font-medium text-gray-600">Nominal</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Periode</th>
                                <th class="px-4 py-3 text-left font-medium text-gray-600">Status</th>
                                <th class="px-4 py-3 text-right font-medium text-gray-600">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($jenisIuran as $jenis)
                                @php
                                    $pesanKonfirmasi = ($jenis->isAktif() ? 'Nonaktifkan ' : 'Aktifkan ') . $jenis->nama . '?';
                                @endphp
                                <tr>
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $jenis->nama }}</td>
                                    <td class="px-4 py-3 text-right">{{ $jenis->nominal_rupiah }}</td>
                                    <td class="px-4 py-3 capitalize">{{ $jenis->periode }}</td>
                                    <td class="px-4 py-3"><span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium {{ $jenis->isAktif() ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
    {{ $jenis->isAktif() ? 'Aktif' : 'Nonaktif' }}
</span></td>
                                    <td class="px-4 py-3">
                                        <div class="flex items-center justify-end gap-4">
                                            <a href="{{ route('iuran.edit', $jenis) }}" class="text-indigo-600 hover:text-indigo-800">Ubah</a>

                                            <form method="POST" action="{{ route('iuran.status', $jenis) }}"
                                                onsubmit="return confirm({{ Js::from($pesanKonfirmasi) }})">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="{{ $jenis->isAktif() ? 'text-red-600 hover:text-red-800' : 'text-green-700 hover:text-green-900' }}">
                                                    {{ $jenis->isAktif() ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-10 text-center text-gray-500">
                                        Belum ada jenis iuran. Tambahkan jenis iuran pertama, misalnya Iuran Kebersihan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-6">
                    {{ $jenisIuran->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
