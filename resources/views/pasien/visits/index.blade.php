<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Kunjungan Saya
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (! $hasPatientProfile)
                <div class="bg-amber-50 border-2 border-amber-800 text-amber-950 rounded-lg p-6">
                    <p class="text-lg font-bold">
                        Data profil pasien tidak ditemukan. Hubungi pendamping Anda.
                    </p>
                </div>
            @elseif ($visits->isEmpty())
                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 text-center space-y-3">
                    <p class="text-xl font-bold text-gray-900">
                        Belum ada jadwal kunjungan.
                    </p>
                    <p class="text-lg text-gray-800">
                        Pendamping Anda akan membuatkan jadwal kunjungan rumah sakit.
                    </p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($visits as $visit)
                        <div class="bg-white border-2 border-gray-900 rounded-lg p-5 shadow-sm space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">
                                        {{ $visit->hospital->name }}
                                    </h2>
                                    <p class="mt-1 text-lg font-semibold text-gray-800">
                                        Poli: {{ $visit->department ?: '-' }}
                                    </p>
                                    <p class="mt-1 text-lg text-gray-900">
                                        Jadwal: {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center self-start px-3 py-1 rounded-md border-2 border-gray-900 text-base font-bold text-gray-900 bg-gray-100">
                                    {{ $visit->statusLabel() }}
                                </span>
                            </div>

                            <div>
                                <a href="{{ route('pasien.kunjungan.show', $visit) }}"
                                   class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800">
                                    Buka Detail &amp; Pesan
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
