{{-- Menampilkan pesan sukses dari ->with('sukses', '...') pada redirect. --}}
@if (session('sukses'))
    <div x-data="{ tampil: true }" x-show="tampil" x-transition
         {{ $attributes->merge(['class' => 'mb-4 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800']) }}
         role="status">
        <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        <p class="flex-1">{{ session('sukses') }}</p>
        <button type="button" @click="tampil = false" class="text-emerald-600 hover:text-emerald-800" aria-label="Tutup">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
@endif
