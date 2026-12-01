<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                Daftar Pasien Saya
            </h1>
            <a href="{{ route('pendamping.pasien.create') }}"
               class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400">
                + Tambah Pasien
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-emerald-50 border-2 border-emerald-800 text-emerald-950 rounded-lg p-4 text-lg font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            @if ($patients->isEmpty())
                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 text-center space-y-4">
                    <p class="text-xl font-semibold text-gray-900">
                        Belum ada data pasien.
                    </p>
                    <p class="text-lg text-gray-800">
                        Tambahkan pasien agar petugas rumah sakit tahu cara berkomunikasi yang sesuai.
                    </p>
                    <div>
                        <a href="{{ route('pendamping.pasien.create') }}"
                           class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800">
                            + Tambah Pasien Pertama
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($patients as $patient)
                        @php
                            $profile = $patient->communicationProfile;
                            $disabilities = collect($profile?->disability_types ?? [])
                                ->map(fn ($item) => \App\Models\CommunicationProfile::DISABILITY_TYPES[$item] ?? $item);
                            $methods = collect($profile?->preferred_methods ?? [])
                                ->map(fn ($item) => \App\Models\CommunicationProfile::PREFERRED_METHODS[$item] ?? $item);
                        @endphp
                        <div class="bg-white border-2 border-gray-900 rounded-lg p-5 shadow-sm space-y-4">
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">
                                    {{ $patient->name }}
                                </h2>
                                @if ($patient->birth_date)
                                    <p class="mt-1 text-base text-gray-800">
                                        Tanggal lahir: {{ $patient->birth_date->format('d-m-Y') }}
                                    </p>
                                @endif
                            </div>

                            @if ($profile)
                                <div class="space-y-2 text-base text-gray-900">
                                    <p>
                                        <span class="font-bold">Disabilitas:</span>
                                        {{ $disabilities->isNotEmpty() ? $disabilities->implode(', ') : '-' }}
                                    </p>
                                    <p>
                                        <span class="font-bold">Komunikasi:</span>
                                        {{ $methods->isNotEmpty() ? $methods->implode(', ') : '-' }}
                                    </p>
                                </div>
                            @endif

                            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                                <a href="{{ route('pendamping.pasien.show', $patient) }}"
                                   class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800">
                                    Lihat Detail
                                </a>
                                <a href="{{ route('pendamping.pasien.edit', $patient) }}"
                                   class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-gray-900 text-gray-900 text-base font-bold rounded-lg hover:bg-gray-100">
                                    Ubah Data
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
