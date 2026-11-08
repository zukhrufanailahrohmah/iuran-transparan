{{-- Form bersama untuk tambah dan ubah jenis iuran. Variabel: $jenis (null saat tambah) --}}
@php
    $jenis = $jenis ?? null;
    $kelasSelect = 'mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
@endphp

<div class="space-y-6">
    <div>
        <x-input-label for="nama" value="Nama iuran" />
        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
            :value="old('nama', $jenis?->nama)" placeholder="Contoh: Iuran Kebersihan" required autofocus />
        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="nominal" value="Nominal per bulan (Rp)" />
        <x-text-input id="nominal" name="nominal" type="number" min="0" step="500" inputmode="numeric" class="mt-1 block w-full"
            :value="old('nominal', $jenis?->nominal)" placeholder="15000" required />
        <p class="mt-1 text-xs text-gray-500">Isi angka saja tanpa titik. Mengubah nominal tidak mengubah pembayaran yang sudah tercatat.</p>
        <x-input-error :messages="$errors->get('nominal')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="periode" value="Periode" />
        <select id="periode" name="periode" class="{{ $kelasSelect }}" required>
            <option value="bulanan" @selected(old('periode', $jenis?->periode ?? 'bulanan') === 'bulanan')>Bulanan</option>
        </select>
        <x-input-error :messages="$errors->get('periode')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="{{ $kelasSelect }}" required>
            @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('status', $jenis?->status ?? 'aktif') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>
</div>
