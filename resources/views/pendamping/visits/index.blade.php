<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                Kunjungan Saya
            </h1>
            <a href="{{ route('pendamping.kunjungan.create') }}"
               class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400">
                + Buat Kunjungan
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

            @if ($visits->isEmpty())
                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 text-center space-y-4">
                    <p class="text-xl font-semibold text-gray-900">
                        Belum ada jadwal kunjungan.
                    </p>
                    <p class="text-lg text-gray-800">
                        Buat jadwal kunjungan rumah sakit untuk pasien yang Anda dampingi.
                    </p>
                    <div>
                        <a href="{{ route('pendamping.kunjungan.create') }}"
                           class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800">
                            + Buat Kunjungan Baru
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($visits as $visit)
                        <div class="bg-white border-2 border-gray-900 rounded-lg p-5 shadow-sm space-y-4">
                            <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">
                                        {{ $visit->patient->name }}
                                    </h2>
                                    <p class="mt-1 text-lg font-semibold text-gray-800">
                                        {{ $visit->hospital->name }} — {{ $visit->department }}
                                    </p>
                                    <p class="mt-1 text-base text-gray-900">
                                        Jadwal: {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                                    </p>
                                </div>
                                <span class="inline-flex items-center self-start px-3 py-1 rounded-md border-2 border-gray-900 text-base font-bold text-gray-900 bg-gray-100">
                                    {{ $visit->statusLabel() }}
                                </span>
                            </div>

                            <p class="text-base text-gray-800">
                                Permintaan layanan: {{ $visit->serviceRequests->count() }}
                            </p>

                            <div class="flex flex-col sm:flex-row gap-3 pt-1">
                                <a href="{{ route('pendamping.kunjungan.show', $visit) }}"
                                   class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800">
                                    Lihat Detail
                                </a>
                                @if ($visit->canBeModifiedByCaregiver())
                                    <a href="{{ route('pendamping.kunjungan.edit', $visit) }}"
                                       class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-gray-900 text-gray-900 text-base font-bold rounded-lg hover:bg-gray-100">
                                        Ubah Jadwal
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
