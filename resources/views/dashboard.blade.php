<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800">
            Dashboard Admin
        </h2>
    </x-slot>

    <div class="py-8">

        <div class="max-w-7xl mx-auto">

            <h2 class="text-3xl font-bold mb-8">
                Selamat Datang, {{ auth()->user()->name }} 👋
            </h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">

                <!-- Kategori -->
                <a href="{{ route('kategori.index') }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white rounded-xl p-6 shadow-lg transition duration-300">

                    <h3 class="text-xl font-bold">
                        Kategori
                    </h3>

                    <p class="text-4xl font-bold mt-4">
                        {{ $jumlahKategori }}
                    </p>

                    <p class="mt-2 opacity-90">
                        Kelola Data Kategori
                    </p>

                </a>

                <!-- Barang -->
                <a href="{{ route('barang.index') }}"
                    class="bg-green-500 hover:bg-green-600 text-white rounded-xl p-6 shadow-lg transition duration-300">

                    <h3 class="text-xl font-bold">
                        Barang
                    </h3>

                    <p class="text-4xl font-bold mt-4">
                        {{ $jumlahBarang }}
                    </p>

                    <p class="mt-2 opacity-90">
                        Kelola Data Barang
                    </p>

                </a>

                <!-- Barang Masuk -->
                <a href="{{ route('barang-masuk.index') }}"
                    class="bg-yellow-500 hover:bg-yellow-600 text-white rounded-xl p-6 shadow-lg transition duration-300">

                    <h3 class="text-xl font-bold">
                        Barang Masuk
                    </h3>

                    <p class="text-4xl font-bold mt-4">
                        {{ $jumlahMasuk }}
                    </p>

                    <p class="mt-2 opacity-90">
                        Kelola Barang Masuk
                    </p>

                </a>

                <!-- Barang Keluar -->
                <a href="{{ route('barang-keluar.index') }}"
                    class="bg-red-500 hover:bg-red-600 text-white rounded-xl p-6 shadow-lg transition duration-300">

                    <h3 class="text-xl font-bold">
                        Barang Keluar
                    </h3>

                    <p class="text-4xl font-bold mt-4">
                        {{ $jumlahKeluar }}
                    </p>

                    <p class="mt-2 opacity-90">
                        Kelola Barang Keluar
                    </p>

                </a>

                <!-- API Public -->
                <div
                    class="bg-indigo-500 text-white rounded-xl p-6 shadow-lg hover:bg-indigo-600 transition">

                    <h3 class="text-xl font-bold">
                        Kurs USD
                    </h3>

                    @if($kurs)

                        <p class="text-3xl font-bold mt-4">
                            Rp {{ number_format($kurs,0,',','.') }}
                        </p>

                        <p class="mt-2 opacity-90">
                            Data dari Public API
                        </p>

                    @else

                        <p class="text-xl mt-4">
                            API Error
                        </p>

                    @endif

                </div>

            </div>

            <!-- Ringkasan -->
            <div class="mt-10 bg-white rounded-xl shadow-lg p-6">

                <h3 class="text-2xl font-bold text-gray-700 mb-4">
                    Ringkasan Inventaris
                </h3>

                <table class="w-full border border-gray-300">

                    <thead class="bg-gray-100">

                        <tr>

                            <th class="border p-3 text-left">
                                Menu
                            </th>

                            <th class="border p-3 text-center w-40">
                                Total
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <tr>
                            <td class="border p-3">Kategori</td>
                            <td class="border p-3 text-center">{{ $jumlahKategori }}</td>
                        </tr>

                        <tr>
                            <td class="border p-3">Barang</td>
                            <td class="border p-3 text-center">{{ $jumlahBarang }}</td>
                        </tr>

                        <tr>
                            <td class="border p-3">Barang Masuk</td>
                            <td class="border p-3 text-center">{{ $jumlahMasuk }}</td>
                        </tr>

                        <tr>
                            <td class="border p-3">Barang Keluar</td>
                            <td class="border p-3 text-center">{{ $jumlahKeluar }}</td>
                        </tr>

                        <tr>
                            <td class="border p-3">
                                Kurs USD (Public API)
                            </td>

                            <td class="border p-3 text-center">

                                @if($kurs)
                                    Rp {{ number_format($kurs,0,',','.') }}
                                @else
                                    API Error
                                @endif

                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</x-app-layout>