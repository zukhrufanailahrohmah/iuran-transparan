<x-app-layout>
    <div class="max-w-xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Catat Pengeluaran</h1>
            <p class="text-sm text-slate-500 mt-1">Isi data pengeluaran kas RT dan unggah nota bila ada.</p>
        </div>

        <form method="POST" action="{{ route('pengeluaran.store') }}" enctype="multipart/form-data"
              class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            @csrf

            @include('pengeluaran._form')

            <div class="flex items-center gap-3">
                <x-primary-button>Simpan</x-primary-button>
                <a href="{{ route('pengeluaran.index') }}" class="text-sm text-gray-600 underline">Batal</a>
            </div>
        </form>
    </div>
</x-app-layout>
