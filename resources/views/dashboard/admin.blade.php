<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">

            <h2 class="text-3xl font-bold mb-6">
                Selamat Datang, {{ auth()->user()->name }}
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                <a href="{{ route('kategori.index') }}"
                    class="bg-blue-500 text-white rounded-lg p-6 shadow hover:bg-blue-600 transition duration-200">

                    <h3 class="text-xl font-bold">Kategori</h3>
                    <p>Kelola Data Kategori</p>

                </a>

                <a href="{{ route('barang.index') }}"
                    class="bg-green-500 text-white rounded-lg p-6 shadow hover:bg-green-600 transition duration-200">

                    <h3 class="text-xl font-bold">Barang</h3>
                    <p>Kelola Data Barang</p>

                </a>

                <a href="#"
                    class="bg-yellow-500 text-white rounded-lg p-6 shadow hover:bg-yellow-600 transition duration-200">

                    <h3 class="text-xl font-bold">Barang Masuk</h3>
                    <p>Segera dibuat</p>

                </a>

                <a href="#"
                    class="bg-red-500 text-white rounded-lg p-6 shadow hover:bg-red-600 transition duration-200">

                    <h3 class="text-xl font-bold">Barang Keluar</h3>
                    <p>Segera dibuat</p>

                </a>

            </div>

        </div>
    </div>

</x-app-layout>