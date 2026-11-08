<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah jenis iuran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <form method="POST" action="{{ route('contribution-types.store') }}">
                    @csrf

                    @include('contribution-types._form', ['jenis' => null])

                    <div class="mt-8 flex items-center gap-4">
                        <x-primary-button>Simpan jenis iuran</x-primary-button>
                        <a href="{{ route('contribution-types.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
