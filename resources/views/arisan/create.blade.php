<x-app-layout>
    <div class="max-w-xl mx-auto p-6 space-y-4">
        <h1 class="text-xl font-semibold">Buat Putaran Arisan</h1>
        <p class="text-sm text-gray-600">{{ $periode->nama }}</p>

        <form method="POST" action="{{ route('arisan.store') }}" class="space-y-4 rounded-lg bg-white p-6 shadow-sm">
            @csrf

            <div>
                <label for="nomor" class="block text-sm font-medium">Nomor putaran</label>
                <input id="nomor" type="number" name="nomor" min="1" value="{{ old('nomor', $nomorBerikutnya) }}" class="w-full rounded border-gray-300">
                @error('nomor') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="tanggal" class="block text-sm font-medium">Tanggal putaran</label>
                <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal') }}" class="w-full rounded border-gray-300">
                @error('tanggal') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="nominal" class="block text-sm font-medium">Nominal setoran per peserta (Rp)</label>
                <input id="nominal" type="number" name="nominal" min="1" value="{{ old('nominal') }}" class="w-full rounded border-gray-300">
                @error('nominal') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex gap-3">
                <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Simpan putaran</button>
                <a href="{{ route('arisan.index') }}" class="px-4 py-2 rounded border">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
