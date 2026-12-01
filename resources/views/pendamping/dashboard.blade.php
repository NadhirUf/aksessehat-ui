<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Dashboard Pendamping
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                <p class="text-xl font-semibold text-gray-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="mt-2 text-lg text-gray-800">
                    Anda masuk sebagai Pendamping Pasien.
                </p>

                <div class="mt-6 flex flex-col sm:flex-row flex-wrap gap-4">
                    <a href="{{ route('pendamping.pasien.index') }}"
                       class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-gray-900 text-white text-lg font-semibold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400">
                        Lihat Daftar Pasien
                    </a>
                    <a href="{{ route('pendamping.kunjungan.index') }}"
                       class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-gray-900 text-white text-lg font-semibold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400">
                        Kunjungan Saya
                    </a>
                    <a href="{{ route('pendamping.pasien.create') }}"
                       class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-white border-2 border-gray-900 text-gray-900 text-lg font-semibold rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-400">
                        + Tambah Pasien
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
