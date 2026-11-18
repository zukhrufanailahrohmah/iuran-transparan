<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h1 class="text-xl font-semibold mb-4">Bayar Iuran (Transfer Manual)</h1>

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('pembayaran.store-transfer') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="contribution_type_id" class="block text-sm font-medium">Jenis iuran</label>
                <select id="contribution_type_id" name="contribution_type_id" class="w-full rounded border-gray-300">
                    <option value="">Pilih iuran</option>
                    @foreach ($jenisIuran as $j)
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

            <div>
                <label for="bukti_transfer" class="block text-sm font-medium">Bukti transfer (JPG, PNG, PDF, maks 2 MB)</label>
                <input id="bukti_transfer" type="file" name="bukti_transfer" class="w-full">
                @error('bukti_transfer') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Kirim Bukti</button>
        </form>
    </div>
</x-app-layout>