<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                Detail Pasien
            </h1>
            <a href="{{ route('pendamping.pasien.index') }}"
               class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-gray-900 text-gray-900 text-base font-bold rounded-lg hover:bg-gray-100">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="bg-emerald-50 border-2 border-emerald-800 text-emerald-950 rounded-lg p-4 text-lg font-semibold">
                    {{ session('status') }}
                </div>
            @endif

            @php
                $profile = $patient->communicationProfile;
                $disabilities = collect($profile?->disability_types ?? [])
                    ->map(fn ($item) => \App\Models\CommunicationProfile::DISABILITY_TYPES[$item] ?? $item);
                $methods = collect($profile?->preferred_methods ?? [])
                    ->map(fn ($item) => \App\Models\CommunicationProfile::PREFERRED_METHODS[$item] ?? $item);
            @endphp

            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-5">
                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Nama Pasien</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">{{ $patient->name }}</p>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Tanggal Lahir</p>
                    <p class="mt-1 text-lg text-gray-900">
                        {{ $patient->birth_date ? $patient->birth_date->format('d-m-Y') : 'Tidak diisi' }}
                    </p>
                </div>

                <hr class="border-gray-300">

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Jenis Disabilitas</p>
                    <p class="mt-1 text-lg font-medium text-gray-900">
                        {{ $disabilities->isNotEmpty() ? $disabilities->implode(', ') : 'Belum dipilih' }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Cara Komunikasi Utama</p>
                    <p class="mt-1 text-lg font-medium text-gray-900">
                        {{ $methods->isNotEmpty() ? $methods->implode(', ') : 'Belum dipilih' }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="p-4 border-2 border-gray-300 rounded-lg">
                        <p class="text-sm font-bold uppercase text-gray-700">Perlu Juru Bahasa</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">
                            {{ $profile?->needs_interpreter ? 'Ya' : 'Tidak' }}
                        </p>
                    </div>
                    <div class="p-4 border-2 border-gray-300 rounded-lg">
                        <p class="text-sm font-bold uppercase text-gray-700">Perlu Pendamping</p>
                        <p class="mt-1 text-lg font-bold text-gray-900">
                            {{ $profile?->needs_companion ? 'Ya' : 'Tidak' }}
                        </p>
                    </div>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Catatan Tambahan</p>
                    <p class="mt-1 text-lg text-gray-900 whitespace-pre-line">
                        {{ $profile?->notes ?: 'Tidak ada catatan.' }}
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <a href="{{ route('pendamping.pasien.edit', $patient) }}"
                       class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800">
                        Ubah Data
                    </a>

                    <form method="POST" action="{{ route('pendamping.pasien.destroy', $patient) }}"
                          onsubmit="return confirm('Hapus data pasien ini?');">
                        @csrf
                        @method('DELETE')
                        <x-danger-button class="w-full sm:w-auto justify-center min-h-[52px] px-6 py-3 text-base font-bold normal-case tracking-normal">
                            Hapus Pasien
                        </x-danger-button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
