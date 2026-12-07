<x-app-layout>
    <div class="max-w-xl mx-auto">
        <h1 class="text-2xl font-bold tracking-tight text-slate-800 mb-4">Bayar Iuran (Transfer Manual)</h1>

        @if (session('success'))
            <div class="mb-4 p-3 rounded-xl border border-emerald-200 bg-emerald-50 text-sm text-emerald-800">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('pembayaran.store-transfer') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="contribution_type_id" class="block text-sm font-medium">Jenis iuran</label>
                <select id="contribution_type_id" name="contribution_type_id" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Pilih iuran</option>
                    @foreach ($jenisIuran as $j)
                        <option value="{{ $j->id }}" @selected(old('contribution_type_id') == $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
                @error('contribution_type_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="periode" class="block text-sm font-medium">Periode</label>
                <input id="periode" type="month" name="periode" value="{{ old('periode') }}" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                @error('periode') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="jumlah" class="block text-sm font-medium">Jumlah (Rp)</label>
                <input id="jumlah" type="number" name="jumlah" value="{{ old('jumlah') }}" class="w-full rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500">
                @error('jumlah') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="bukti_transfer" class="block text-sm font-medium">Bukti transfer (JPG, PNG, PDF, maks 2 MB)</label>
                <input id="bukti_transfer" type="file" name="bukti_transfer" class="w-full">
                @error('bukti_transfer') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">Kirim Bukti</button>
        </form>
    </div>
</x-app-layout>