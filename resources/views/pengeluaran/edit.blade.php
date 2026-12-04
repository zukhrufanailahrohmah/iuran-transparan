<x-app-layout>
    <div class="max-w-xl space-y-6">
        <div>
            <h1 class="page-title">Ubah Pengeluaran #{{ $expense->id }}</h1>
            <p class="text-sm text-slate-500 mt-1">Pengeluaran yang sudah dibatalkan tidak dapat diubah.</p>
        </div>

        <form method="POST" action="{{ route('pengeluaran.update', $expense) }}" enctype="multipart/form-data"
              class="form-card">
            @csrf
            @method('PUT')

            @include('pengeluaran._form', ['expense' => $expense])

            <div class="flex items-center gap-3">
                <x-primary-button>Simpan Perubahan</x-primary-button>
                <a href="{{ route('pengeluaran.show', $expense) }}" class="text-sm text-gray-600 underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
