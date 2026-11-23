<x-app-layout>
    <div class="max-w-xl mx-auto p-6">
        <h1 class="text-xl font-semibold mb-4">Pembayaran Online</h1>

        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-green-100 text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 p-3 rounded bg-red-100 text-red-800">{{ session('error') }}</div>
        @endif

        <dl class="grid grid-cols-3 gap-y-2 text-sm">
            <dt class="text-gray-500">Iuran</dt>
            <dd class="col-span-2">{{ $payment->contributionType->nama }}</dd>

            <dt class="text-gray-500">Periode</dt>
            <dd class="col-span-2">{{ $payment->periode }}</dd>

            <dt class="text-gray-500">Jumlah</dt>
            <dd class="col-span-2">Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</dd>

            <dt class="text-gray-500">Metode</dt>
            <dd class="col-span-2">{{ config('payment.metode')[$payment->metode] ?? $payment->metode }}</dd>

            <dt class="text-gray-500">Order ID</dt>
            <dd class="col-span-2">{{ $payment->order_id }}</dd>

            <dt class="text-gray-500">Status</dt>
            <dd class="col-span-2">@include('pembayaran._status', ['payment' => $payment])</dd>
        </dl>

        @if ($payment->status === 'pending')
            @if ($simulasi)
                <div class="mt-6 p-4 rounded border border-dashed">
                    <p class="text-sm mb-3">Mode simulasi: pilih hasil pembayaran.</p>
                    <div class="flex gap-3">
                        <form method="POST" action="{{ route('pembayaran.online.simulasi', $payment) }}">
                            @csrf
                            <input type="hidden" name="hasil" value="berhasil">
                            <button type="submit" class="px-4 py-2 rounded bg-green-600 text-white">Berhasil</button>
                        </form>
                        <form method="POST" action="{{ route('pembayaran.online.simulasi', $payment) }}">
                            @csrf
                            <input type="hidden" name="hasil" value="gagal">
                            <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white">Gagal</button>
                        </form>
                    </div>
                </div>
                </div>
            @else
                @if ($error)
                    <div class="mt-6 p-3 rounded bg-red-100 text-red-800">{{ $error }}</div>
                @elseif ($snapToken)
                    <button type="button" id="bayar-midtrans" class="mt-6 px-4 py-2 rounded bg-indigo-600 text-white">Bayar sekarang</button>
                    <script src="{{ $snapJs }}" data-client-key="{{ $clientKey }}"></script>
                    <script>
                        document.getElementById('bayar-midtrans').addEventListener('click', function () {
                            window.snap.pay(@js($snapToken), {
                                onSuccess: function () { window.location.reload(); },
                                onPending: function () { window.location.reload(); },
                                onError:   function () { window.location.reload(); }
                            });
                        });
                    </script>
                @endif
            @endif

            <form method="POST" action="{{ route('pembayaran.online.cek', $payment) }}" class="mt-4">

            <form method="POST" action="{{ route('pembayaran.online.cek', $payment) }}" class="mt-4">
                @csrf
                <button type="submit" class="px-4 py-2 rounded border">Cek status pembayaran</button>
            </form>
        @elseif ($payment->status === 'menunggu_verifikasi')
            <p class="mt-6 text-sm text-gray-600">Pembayaran diterima. Menunggu verifikasi bendahara.</p>
        @endif

        <a href="{{ route('pembayaran.saya') }}" class="inline-block mt-6 text-indigo-600 underline">Kembali ke Iuran Saya</a>
    </div>
</x-app-layout>