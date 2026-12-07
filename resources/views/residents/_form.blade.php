
{{-- Form bersama untuk tambah dan ubah warga. Variabel: $resident (null saat tambah), $users --}}
@php
    $resident = $resident ?? null;
    $kelasSelect = 'mt-1 block w-full border-gray-300 focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm';
@endphp

<div class="space-y-6">
    <div>
        <x-input-label for="nama" value="Nama lengkap" />
        <x-text-input id="nama" name="nama" type="text" class="mt-1 block w-full"
            :value="old('nama', $resident?->nama)" required autofocus/>
        <x-input-error :messages="$errors->get('nama')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="alamat" value="Alamat atau blok" />
        <x-text-input id="alamat" name="alamat" type="text" class="mt-1 block w-full"
            :value="old('alamat', $resident?->alamat)" placeholder="Contoh: Blok A No. 12" required />
        <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="no_hp" value="Nomor HP" />
        <x-text-input id="no_hp" name="no_hp" type="tel" class="mt-1 block w-full"
            :value="old('no_hp', $resident?->no_hp)" placeholder="081234567890" required />
        <x-input-error :messages="$errors->get('no_hp')" class="mt-2"/>
    </div>

    <div>
        <x-input-label for="tanggal_mulai_tinggal" value="Tanggal mulai tinggal" />
        <x-text-input id="tanggal_mulai_tinggal" name="tanggal_mulai_tinggal" type="date" class="mt-1 block w-full"
            :value="old('tanggal_mulai_tinggal', $resident?->tanggal_mulai_tinggal?->format('Y-m-d'))"
            :max="now()->format('Y-m-d')" required />
        <p class="mt-1 text-xs text-gray-500">Iuran baru ditagih mulai bulan pada tanggal ini.</p>
        <x-input-error :messages="$errors->get('tanggal_mulai_tinggal')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="status" value="Status" />
        <select id="status" name="status" class="{{ $kelasSelect }}" required>
            @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif'] as $nilai => $label)
                <option value="{{ $nilai }}" @selected(old('status', $resident?->status ?? 'aktif') === $nilai)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('status')" class="mt-2" />
    </div>

    {{-- Keikutsertaan arisan --}}
    <div class="rounded-lg border border-gray-200 p-4">
        <label for="ikut_arisan" class="flex items-start gap-3 cursor-pointer">
            <input
                id="ikut_arisan"
                type="checkbox"
                name="ikut_arisan"
                value="1"
                class="mt-1 rounded-lg border-slate-300 focus:border-blue-500 focus:ring-blue-500 text-blue-600 shadow-sm focus:ring-blue-500"
                @checked((bool) old('ikut_arisan', $resident?->ikut_arisan ?? false))
            >

            <span>
                <span class="block text-sm font-medium text-gray-700">
                    Warga mengikuti arisan
                </span>
                <span class="block mt-1 text-xs text-gray-500">
                    Centang jika warga ini terdaftar sebagai peserta arisan RT.
                </span>
            </span>
        </label>

        <x-input-error :messages="$errors->get('ikut_arisan')" class="mt-2" />
    </div>

    <div>
        <x-input-label for="user_id" value="Akun login (opsional)" />
        <select id="user_id" name="user_id" class="{{ $kelasSelect }}">
            <option value="">Tidak terhubung dengan akun</option>
            @foreach ($users as $user)
                <option value="{{ $user->id }}" @selected((string) old('user_id', $resident?->user_id) === (string) $user->id)>
                    {{ $user->name }} ({{ $user->email }})
                </option>
            @endforeach
        </select>
        <p class="mt-1 text-xs text-gray-500">Hubungkan agar warga bisa melihat status iurannya sendiri.</p>
        <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
    </div>
</div>
