{{-- Menampilkan pesan sukses dari ->with('sukses', '...') pada redirect. --}}
@if (session('sukses'))
    <div {{ $attributes->merge(['class' => 'mb-4 rounded-md bg-green-50 p-4 text-sm text-green-800']) }} role="status">
        {{ session('sukses') }}
    </div>
@endif
