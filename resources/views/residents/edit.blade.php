<x-app-layout>
    <x-slot name="header">
        <h2 class="page-title">
            {{ __('Ubah data warga') }}
        </h2>
    </x-slot>

    <div class="w-full">
        <div class="max-w-xl w-full">
            <div class="content-card text-slate-800">
                <form method="POST" action="{{ route('residents.update', $resident) }}">
                    @csrf
                    @method('PUT')

                    @include('residents._form')

                    <div class="mt-8 flex items-center gap-4">
                        <x-primary-button>Simpan perubahan</x-primary-button>
                        <a href="{{ route('residents.index') }}" class="text-sm text-gray-600 underline hover:text-gray-900">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
