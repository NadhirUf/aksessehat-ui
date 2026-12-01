<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Dashboard Admin
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                <p class="text-xl font-semibold text-gray-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="mt-2 text-lg text-gray-800">
                    Kelola rumah sakit, akun petugas, dan frasa cepat AksesSehat.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                    <p class="text-base font-bold text-gray-700">
                        Jumlah Rumah Sakit
                    </p>
                    <p class="mt-2 text-4xl font-bold text-gray-900">
                        {{ $hospitalCount }}
                    </p>
                </div>

                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                    <p class="text-base font-bold text-gray-700">
                        Jumlah Petugas Rumah Sakit
                    </p>
                    <p class="mt-2 text-4xl font-bold text-gray-900">
                        {{ $petugasCount }}
                    </p>
                </div>

                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                    <p class="text-base font-bold text-gray-700">
                        Jumlah Pendamping
                    </p>
                    <p class="mt-2 text-4xl font-bold text-gray-900">
                        {{ $pendampingCount }}
                    </p>
                </div>

                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                    <p class="text-base font-bold text-gray-700">
                        Jumlah Pasien (Akun)
                    </p>
                    <p class="mt-2 text-4xl font-bold text-gray-900">
                        {{ $pasienCount }}
                    </p>
                </div>

                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm sm:col-span-2">
                    <p class="text-base font-bold text-gray-700">
                        Jumlah Kunjungan
                    </p>
                    <p class="mt-2 text-4xl font-bold text-gray-900">
                        {{ $visitCount }}
                    </p>
                </div>
            </div>

            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-4">
                <h2 class="text-xl font-bold text-gray-900">
                    Menu Kelola
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <a href="{{ route('admin.rumah-sakit.index') }}"
                       class="inline-flex items-center justify-center min-h-[56px] px-5 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400 text-center">
                        Kelola Rumah Sakit
                    </a>
                    <a href="{{ route('admin.petugas.index') }}"
                       class="inline-flex items-center justify-center min-h-[56px] px-5 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400 text-center">
                        Kelola Petugas
                    </a>
                    <a href="{{ route('admin.frasa.index') }}"
                       class="inline-flex items-center justify-center min-h-[56px] px-5 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400 text-center">
                        Kelola Frasa Cepat ({{ $phraseCount }})
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
