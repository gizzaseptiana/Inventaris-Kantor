<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Dashboard User
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto">

            <div class="bg-white rounded-lg shadow p-6">

                <h2 class="text-3xl font-bold">
                    Selamat Datang, {{ auth()->user()->name }}
                </h2>

                <p class="mt-4">
                    Anda login sebagai User.
                </p>

                <p class="text-gray-600 mt-2">
                    User hanya dapat melihat data inventaris.
                </p>

            </div>

        </div>
    </div>

</x-app-layout>