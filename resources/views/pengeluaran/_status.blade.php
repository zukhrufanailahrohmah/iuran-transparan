{{-- Badge status pengeluaran. Pemakaian: @include('pengeluaran._status', ['expense' => $expense]) --}}
@if ($expense->isAktif())
    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-green-100 text-green-800">Aktif</span>
@else
    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-red-100 text-red-800">Dibatalkan</span>
@endif
