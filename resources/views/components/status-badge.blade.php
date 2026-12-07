{{-- Modul Acara III–IV: komponen Blade dengan props dan attributes. --}}
{{-- Pemakaian: <x-status-badge :status="$resident->status" /> --}}
@props(['status'])

@php
    $aktif = $status === 'aktif';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-0.5 text-xs font-medium ' . ($aktif ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-600')]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $aktif ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
    {{ $aktif ? 'Aktif' : 'Nonaktif' }}
</span>
