<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Dashboard Petugas Rumah Sakit
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-4">
                <p class="text-xl font-semibold text-gray-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-lg text-gray-800">
                    Anda masuk sebagai Petugas Rumah Sakit.
                </p>
                @if (Auth::user()->hospital)
                    <p class="text-lg font-semibold text-gray-900">
                        Rumah sakit: {{ Auth::user()->hospital->name }}
                    </p>
                @endif
            </div>

            @if (! $hasHospital)
                <div class="bg-amber-50 border-2 border-amber-800 text-amber-950 rounded-lg p-6">
                    <p class="text-lg font-bold">
                        Akun Anda belum terhubung ke rumah sakit. Hubungi admin untuk mengatur rumah sakit Anda.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                        <p class="text-base font-bold text-gray-700">
                            Kunjungan Terjadwal Hari Ini
                        </p>
                        <p class="mt-2 text-4xl font-bold text-gray-900">
                            {{ $todayScheduledCount }}
                        </p>
                    </div>
                    <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                        <p class="text-base font-bold text-gray-700">
                            Permintaan Layanan Menunggu
                        </p>
                        <p class="mt-2 text-4xl font-bold text-gray-900">
                            {{ $pendingServiceRequestCount }}
                        </p>
                    </div>
                </div>
            @endif

            <div>
                <a href="{{ route('petugas.kunjungan.index') }}"
                   class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400">
                    Lihat Daftar Kunjungan
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
