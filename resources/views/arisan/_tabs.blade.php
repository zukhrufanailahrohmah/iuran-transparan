{{-- Navigasi antar halaman arisan. Dipakai di semua halaman arisan. --}}
@php
    $adalahBendahara = auth()->user()->peran === 'bendahara';
    $menungguVerifikasi = $adalahBendahara
        ? \App\Models\ArisanRegistration::where('status', 'menunggu_verifikasi')->count()
        : 0;
    $aktifCls = 'bg-indigo-600 text-white';
    $biasaCls = 'bg-white text-gray-700 hover:bg-gray-100';
@endphp
<div class="flex flex-wrap gap-2">
    @if ($adalahBendahara)
        <a href="{{ route('arisan.index') }}"
           class="px-4 py-2 rounded-md text-sm font-medium shadow-sm {{ request()->routeIs('arisan.index', 'arisan.create', 'arisan.show') ? $aktifCls : $biasaCls }}">
            Putaran
        </a>
        <a href="{{ route('arisan.pendaftaran.index') }}"
           class="px-4 py-2 rounded-md text-sm font-medium shadow-sm {{ request()->routeIs('arisan.pendaftaran.*') ? $aktifCls : $biasaCls }}">
            Pendaftaran
            @if ($menungguVerifikasi > 0)
                <span class="ml-1 inline-block rounded-full bg-red-600 px-2 text-xs text-white">{{ $menungguVerifikasi }}</span>
            @endif
        </a>
    @else
        <a href="{{ route('arisan.saya') }}"
           class="px-4 py-2 rounded-md text-sm font-medium shadow-sm {{ request()->routeIs('arisan.saya', 'arisan.show') ? $aktifCls : $biasaCls }}">
            Arisan Saya
        </a>
    @endif
    <a href="{{ route('arisan.arsip.index') }}"
       class="px-4 py-2 rounded-md text-sm font-medium shadow-sm {{ request()->routeIs('arisan.arsip.*') ? $aktifCls : $biasaCls }}">
        Arsip
    </a>
</div>
