<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h1 class="text-xl font-semibold mb-4">Detail Pembayaran #{{ $payment->id }}</h1>

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif

        <dl class="grid grid-cols-3 gap-y-2 text-sm">
            <dt class="text-gray-500">Warga</dt>
            <dd class="col-span-2">{{ $payment->resident->nama }}</dd>

            <dt class="text-gray-500">Iuran</dt>
            <dd class="col-span-2">{{ $payment->contributionType->nama }}</dd>

            <dt class="text-gray-500">Periode</dt>
            <dd class="col-span-2">{{ $payment->periode }}</dd>

            <dt class="text-gray-500">Jumlah</dt>
            <dd class="col-span-2">Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</dd>

            <dt class="text-gray-500">Metode</dt>
            <dd class="col-span-2">{{ $payment->metode }}</dd>

            <dt class="text-gray-500">Status</dt>
            <dd class="col-span-2">@include('pembayaran._status', ['payment' => $payment])</dd>

            <dt class="text-gray-500">Bukti</dt>
            <dd class="col-span-2">
                @if ($payment->bukti_transfer)
                    <a href="{{ asset('storage/'.$payment->bukti_transfer) }}" target="_blank" class="text-indigo-600 underline">Lihat bukti</a>
                @else
                    -
                @endif
            </dd>

            @if ($payment->diverifikasi_pada)
                <dt class="text-gray-500">Diverifikasi</dt>
                <dd class="col-span-2">{{ $payment->diverifikasi_pada->format('d M Y H:i') }}</dd>
            @endif
        </dl>

        <div class="mt-6 flex gap-3">
            @if ($payment->status === 'lunas' && Route::has('pembayaran.kuitansi'))
                <a href="{{ route('pembayaran.kuitansi', $payment) }}" class="px-4 py-2 rounded bg-indigo-600 text-white">Unduh kuitansi</a>
            @endif

            @if (auth()->user()->peran === 'bendahara')
                <a href="{{ route('pembayaran.index') }}" class="px-4 py-2 rounded border">Kembali</a>
            @else
                <a href="{{ route('pembayaran.saya') }}" class="px-4 py-2 rounded border">Kembali</a>
            @endif
        </div>
    </div>
</x-app-layout>