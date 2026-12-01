<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Dashboard Pasien
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-2">
                <p class="text-2xl font-bold text-gray-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="text-lg text-gray-800">
                    Anda masuk sebagai Pasien AksesSehat.
                </p>
            </div>

            @if (! $hasPatientProfile)
                <div class="bg-amber-50 border-2 border-amber-800 text-amber-950 rounded-lg p-6">
                    <p class="text-lg font-bold">
                        Data profil pasien belum terhubung ke akun ini. Hubungi pendamping Anda.
                    </p>
                </div>
            @else
                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                    <p class="text-lg font-bold text-gray-700">
                        Kunjungan Terjadwal Anda
                    </p>
                    <p class="mt-2 text-4xl font-bold text-gray-900">
                        {{ $scheduledCount }}
                    </p>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row gap-4">
                <a href="{{ route('pasien.kunjungan.index') }}"
                   class="inline-flex items-center justify-center min-h-[56px] px-6 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400">
                    Lihat Kunjungan Saya
                </a>
                <a href="{{ route('profile.edit') }}"
                   class="inline-flex items-center justify-center min-h-[56px] px-6 py-3 bg-white border-2 border-gray-900 text-gray-900 text-lg font-bold rounded-lg hover:bg-gray-100">
                    Profil dan Kata Sandi
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
