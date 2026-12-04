<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">
            {{ __('Tambah jenis iuran') }}
        </h2>
    </x-slot>

    <div class="w-full">
        <div class="max-w-xl w-full">
            <div class="content-card text-slate-800">
                <form method="POST" action="{{ route('iuran.store') }}">
                    @csrf

                    @include('iuran._form', ['jenis' => null])

                    <div class="mt-8 flex items-center gap-4">
                        <x-primary-button>Simpan jenis iuran</x-primary-button>
                        <a href="{{ route('iuran.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
