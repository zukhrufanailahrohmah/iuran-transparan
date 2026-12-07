{{-- Kolom form pengeluaran. Variabel opsional: $expense (saat mengubah data). --}}
@php $e = $expense ?? null; @endphp

<div>
    <x-input-label for="tanggal" value="Tanggal" />
    <x-text-input id="tanggal" type="date" name="tanggal" class="mt-1 block w-full"
                  :value="old('tanggal', $e?->tanggal?->format('Y-m-d'))" max="{{ now()->toDateString() }}" />
    <x-input-error :messages="$errors->get('tanggal')" class="mt-1" />
</div>

<div>
    <x-input-label for="kategori" value="Kategori" />
    <select id="kategori" name="kategori" class="mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
        <option value="">Pilih kategori</option>
        @foreach (\App\Models\Expense::KATEGORI as $k)
            <option value="{{ $k }}" @selected(old('kategori', $e?->kategori) === $k)>{{ $k }}</option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('kategori')" class="mt-1" />
</div>

<div>
    <x-input-label for="keterangan" value="Keterangan" />
    <x-text-input id="keterangan" type="text" name="keterangan" class="mt-1 block w-full"
                  :value="old('keterangan', $e?->keterangan)" placeholder="Contoh: Honor petugas kebersihan" />
    <x-input-error :messages="$errors->get('keterangan')" class="mt-1" />
</div>

<div>
    <x-input-label for="jumlah" value="Jumlah (Rp)" />
    <x-text-input id="jumlah" type="number" name="jumlah" min="1" step="1" class="mt-1 block w-full"
                  :value="old('jumlah', $e?->jumlah)" placeholder="Contoh: 150000" />
    <x-input-error :messages="$errors->get('jumlah')" class="mt-1" />
</div>

<div>
    <x-input-label for="nota" value="Nota (JPG, PNG, atau PDF, maksimal 2 MB)" />
    <input id="nota" type="file" name="nota" class="mt-1 block w-full text-sm text-gray-700">
    @if ($e?->nota)
        <p class="mt-1 text-xs text-gray-500">
            Nota saat ini:
            <a href="{{ asset('storage/'.$e->nota) }}" target="_blank" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">lihat nota</a>.
            Kosongkan jika tidak ingin menggantinya.
        </p>
    @endif
    <x-input-error :messages="$errors->get('nota')" class="mt-1" />
</div>
