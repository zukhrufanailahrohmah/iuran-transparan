{{-- Tautan bergaya tombol utama (sama dengan <x-primary-button>, tetapi berupa <a>). --}}
<a {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white shadow-sm hover:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2']) }}>
    {{ $slot }}
</a>
