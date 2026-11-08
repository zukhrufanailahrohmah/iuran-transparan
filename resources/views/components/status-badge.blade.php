{{-- Modul Acara III–IV: komponen Blade dengan props dan attributes. --}}
{{-- Pemakaian: <x-status-badge :status="$resident->status" /> --}}
@props(['status'])

@php
    $aktif = $status === 'aktif';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ' . ($aktif ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600')]) }}>
    {{ $aktif ? 'Aktif' : 'Nonaktif' }}
</span>
