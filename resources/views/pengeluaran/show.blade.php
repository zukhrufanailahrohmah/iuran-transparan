<x-app-layout>
    @php $bendahara = auth()->user()->peran === 'bendahara'; @endphp

    <div class="max-w-2xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Detail Pengeluaran #{{ $expense->id }}</h1>
        </div>

        <x-flash-sukses />
        @if (session('error'))
            <div class="rounded-md bg-red-50 p-4 text-sm text-red-800" role="alert">{{ session('error') }}</div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <dl class="grid grid-cols-3 gap-y-3 text-sm">
                <dt class="text-gray-500">Tanggal</dt>
                <dd class="col-span-2">{{ $expense->tanggal->format('d/m/Y') }}</dd>

                <dt class="text-gray-500">Kategori</dt>
                <dd class="col-span-2">{{ $expense->kategori }}</dd>

                <dt class="text-gray-500">Keterangan</dt>
                <dd class="col-span-2">{{ $expense->keterangan }}</dd>

                <dt class="text-gray-500">Jumlah</dt>
                <dd class="col-span-2 font-semibold">{{ $expense->jumlah_rupiah }}</dd>

                <dt class="text-gray-500">Status</dt>
                <dd class="col-span-2">@include('pengeluaran._status', ['expense' => $expense])</dd>

                <dt class="text-gray-500">Nota</dt>
                <dd class="col-span-2">
                    @if ($expense->nota)
                        <a href="{{ asset('storage/'.$expense->nota) }}" target="_blank" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Lihat nota</a>
                    @else
                        Tidak ada nota
                    @endif
                </dd>

                <dt class="text-gray-500">Dicatat oleh</dt>
                <dd class="col-span-2">{{ $expense->pencatat?->name ?? '-' }}</dd>

                @if ($expense->isDibatalkan())
                    <dt class="text-gray-500">Alasan batal</dt>
                    <dd class="col-span-2">{{ $expense->catatan_pembatalan }}</dd>

                    <dt class="text-gray-500">Dibatalkan oleh</dt>
                    <dd class="col-span-2">
                        {{ $expense->pembatal?->name ?? '-' }}
                        @if ($expense->dibatalkan_pada)
                            ({{ $expense->dibatalkan_pada->format('d/m/Y H:i') }})
                        @endif
                    </dd>
                @endif
            </dl>
        </div>

        @if ($bendahara && $expense->isAktif())
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-3">
                <h2 class="font-semibold text-slate-800">Batalkan pengeluaran</h2>
                <p class="text-sm text-slate-500">Data tidak dihapus. Pengeluaran yang dibatalkan tidak dihitung ke saldo dan laporan.</p>

                <form method="POST" action="{{ route('pengeluaran.batalkan', $expense) }}" class="space-y-3">
                    @csrf
                    <div>
                        <x-input-label for="alasan" value="Alasan pembatalan" />
                        <textarea id="alasan" name="alasan" rows="2"
                                  class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm"
                                  placeholder="Minimal 5 karakter">{{ old('alasan') }}</textarea>
                        <x-input-error :messages="$errors->get('alasan')" class="mt-1" />
                    </div>
                    <x-danger-button onclick="return confirm('Batalkan pengeluaran ini?')">Batalkan</x-danger-button>
                </form>
            </div>
        @endif

        <div class="flex flex-wrap gap-3">
            @if ($bendahara && $expense->isAktif())
                <x-link-button :href="route('pengeluaran.edit', $expense)">Ubah</x-link-button>
            @endif
            <a href="{{ $bendahara ? route('pengeluaran.index') : route('pengeluaran.kas-rt') }}"
               class="inline-flex items-center px-4 py-2 rounded-md border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">Kembali</a>
        </div>
    </div>
</x-app-layout>
