<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h1 class="text-xl font-semibold mb-4">Input Pembayaran Tunai</h1>

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('pembayaran.store-tunai') }}" class="space-y-4">
            @csrf

            <div>
                <label for="resident_id" class="block text-sm font-medium">Warga</label>
                <select id="resident_id" name="resident_id" class="w-full rounded border-gray-300">
                    <option value="">Pilih warga</option>
                    @foreach ($residents as $r)
                        <option value="{{ $r->id }}" @selected(old('resident_id') == $r->id)>{{ $r->nama }}</option>
                    @endforeach
                </select>
                @error('resident_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="contribution_type_id" class="block text-sm font-medium">Jenis iuran</label>
                <select id="contribution_type_id" name="contribution_type_id" class="w-full rounded border-gray-300">
                    <option value="">Pilih iuran</option>
                    @foreach ($ContributionType as $j)
                        <option value="{{ $j->id }}" @selected(old('contribution_type_id') == $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
                @error('contribution_type_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="periode" class="block text-sm font-medium">Periode</label>
                <input id="periode" type="month" name="periode" value="{{ old('periode') }}" class="w-full rounded border-gray-300">
                @error('periode') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="jumlah" class="block text-sm font-medium">Jumlah (Rp)</label>
                <input id="jumlah" type="number" name="jumlah" value="{{ old('jumlah') }}" class="w-full rounded border-gray-300">
                @error('jumlah') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Simpan</button>
        </form>
    </div>
</x-app-layout>