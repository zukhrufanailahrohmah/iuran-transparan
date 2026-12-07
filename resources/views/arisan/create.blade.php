<x-app-layout>
    <div class="max-w-xl mx-auto space-y-4">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800">Buat Putaran Arisan</h1>
        <p class="text-sm text-gray-600">{{ $periode->nama }}</p>

        <form method="POST" action="{{ route('arisan.store') }}" class="space-y-4 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="nomor" class="block text-sm font-medium">Nomor putaran</label>
                <input id="nomor" type="number" name="nomor" min="1" value="{{ old('nomor', $nomorBerikutnya) }}" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                @error('nomor') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="tanggal" class="block text-sm font-medium">Tanggal putaran</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal') }}" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                @error('tanggal') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="nominal" class="block text-sm font-medium">Nominal setoran per peserta (Rp)</label>
                <input id="nominal" type="number" name="nominal" min="1" value="{{ old('nominal') }}" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                @error('nominal') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Simpan putaran</button>
                <a href="{{ route('arisan.index') }}" class="px-4 py-2 rounded-lg border border-slate-300 bg-white text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
