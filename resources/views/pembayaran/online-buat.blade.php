<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h1 class="text-xl font-semibold mb-1">Bayar Iuran Online</h1>
        <p class="text-sm text-gray-500 mb-4">Mode: {{ config('payment.driver') }} (tanpa uang sungguhan).</p>

        <form method="POST" action="{{ route('pembayaran.online.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="contribution_type_id" class="block text-sm font-medium">Jenis iuran</label>
                <select id="contribution_type_id" name="contribution_type_id" class="w-full rounded border-gray-300">
                    <option value="">Pilih iuran</option>
                    @foreach ($jenisIuran as $j)
                        <option value="{{ $j->id }}" @selected(old('contribution_type_id') == $j->id)>
                            {{ $j->nama }} (Rp {{ number_format($j->nominal, 0, ',', '.') }})
                        </option>
                    @endforeach
                </select>
                @error('contribution_type_id') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="periode" class="block text-sm font-medium">Periode</label>
                <input id="periode" type="month" name="periode" value="{{ old('periode', now()->format('Y-m')) }}" class="w-full rounded border-gray-300">
                @error('periode') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <span class="block text-sm font-medium mb-1">Metode pembayaran</span>
                @foreach ($metode as $kode => $label)
                    <label class="flex items-center gap-2 mb-1">
                        <input type="radio" name="metode" value="{{ $kode }}" @checked(old('metode') === $kode)>
                        <span>{{ $label }}</span>
                    </label>
                @endforeach
                @error('metode') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="px-4 py-2 rounded bg-indigo-600 text-white">Lanjut bayar</button>
        </form>
    </div>
</x-app-layout>