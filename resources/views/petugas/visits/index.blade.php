<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Daftar Kunjungan Rumah Sakit
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (! $hasHospital)
                <div class="bg-amber-50 border-2 border-amber-800 text-amber-950 rounded-lg p-6">
                    <p class="text-xl font-bold">
                        Akun Anda belum terhubung ke rumah sakit.
                    </p>
                    <p class="mt-2 text-lg">
                        Daftar kunjungan tidak dapat ditampilkan sebelum admin menetapkan rumah sakit untuk akun Anda.
                    </p>
                </div>
            @else
                <div class="flex flex-wrap gap-3">
                    @php
                        $filters = [
                            null => 'Semua',
                            \App\Models\Visit::STATUS_TERJADWAL => 'Terjadwal',
                            \App\Models\Visit::STATUS_SELESAI => 'Selesai',
                            \App\Models\Visit::STATUS_DIBATALKAN => 'Dibatalkan',
                        ];
                    @endphp
                    @foreach ($filters as $value => $label)
                        @php $isActive = $statusFilter === $value; @endphp
                        <a href="{{ route('petugas.kunjungan.index', $value ? ['status' => $value] : []) }}"
                           class="inline-flex items-center justify-center min-h-[48px] px-5 py-2 rounded-lg border-2 border-gray-900 text-base font-bold {{ $isActive ? 'bg-gray-900 text-white' : 'bg-white text-gray-900 hover:bg-gray-100' }}">
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                @if ($visits->isEmpty())
                    <div class="bg-white border-2 border-gray-900 rounded-lg p-6 text-center">
                        <p class="text-xl font-semibold text-gray-900">
                            Belum ada kunjungan untuk filter ini.
                        </p>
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
                                            Poli / Layanan: {{ $visit->department ?: '-' }}
                                        </p>
                                        <p class="mt-1 text-base text-gray-900">
                                            Jadwal: {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center self-start px-3 py-1 rounded-md border-2 border-gray-900 text-base font-bold text-gray-900 bg-gray-100">
                                        {{ $visit->statusLabel() }}
                                    </span>
                                </div>

                                <p class="text-base font-semibold text-gray-900">
                                    Permintaan layanan menunggu: {{ $visit->pending_service_requests_count }}
                                </p>

                                <div>
                                    <a href="{{ route('petugas.kunjungan.show', $visit) }}"
                                       class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </div>
</x-app-layout>
