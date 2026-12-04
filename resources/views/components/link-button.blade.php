{{-- Tautan bergaya tombol utama Breeze (sama dengan <x-primary-button>, tetapi berupa <a>). --}}
<a {{ $attributes->merge(['class' => 'inline-flex items-center px-4 py-2.5 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-blue-700 focus:bg-blue-700 active:bg-blue-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</a>
