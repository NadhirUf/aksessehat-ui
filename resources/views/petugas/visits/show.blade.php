<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                Detail Kunjungan Pasien
            </h1>
            <a href="{{ route('petugas.kunjungan.index') }}"
               class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-gray-900 text-gray-900 text-base font-bold rounded-lg hover:bg-gray-100">
                Kembali ke Daftar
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

            @php
                $profile = $visit->patient->communicationProfile;
                $disabilities = collect($profile?->disability_types ?? [])
                    ->map(fn ($item) => \App\Models\CommunicationProfile::DISABILITY_TYPES[$item] ?? $item);
                $methods = collect($profile?->preferred_methods ?? [])
                    ->map(fn ($item) => \App\Models\CommunicationProfile::PREFERRED_METHODS[$item] ?? $item);
            @endphp

            <!-- Bagian Atas: Data Pasien & Profil Komunikasi -->
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-700">Nama Pasien</p>
                        <h2 class="mt-1 text-2xl font-bold text-gray-900">{{ $visit->patient->name }}</h2>
                        @if ($visit->patient->birth_date)
                            <p class="mt-1 text-base text-gray-800">
                                Tanggal lahir: {{ $visit->patient->birth_date->format('d-m-Y') }}
                            </p>
                        @endif
                    </div>
                    <span class="inline-flex items-center self-start px-4 py-2 rounded-md border-2 border-gray-900 text-base font-bold text-gray-900 bg-gray-100">
                        Status Kunjungan: {{ $visit->statusLabel() }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-700">Poli / Layanan</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $visit->department ?: '-' }}</p>
                    </div>
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-700">Jadwal Kunjungan</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">{{ $visit->scheduled_at->format('d-m-Y H:i') }}</p>
                    </div>
                </div>

                @if ($visit->notes)
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-700">Catatan Kunjungan</p>
                        <p class="mt-1 text-lg text-gray-900 whitespace-pre-line">{{ $visit->notes }}</p>
                    </div>
                @endif

                <hr class="border-gray-300">

                <div class="bg-amber-50 border-2 border-gray-900 rounded-lg p-5 space-y-4">
                    <h3 class="text-xl font-bold text-gray-900">
                        Profil Komunikasi Pasien
                    </h3>

                    @if (! $profile)
                        <p class="text-lg text-gray-900">
                            Profil komunikasi belum diisi oleh pendamping.
                        </p>
                    @else
                        <div>
                            <p class="text-sm font-bold uppercase text-gray-700">Jenis Disabilitas</p>
                            <p class="mt-1 text-lg font-semibold text-gray-900">
                                {{ $disabilities->isNotEmpty() ? $disabilities->implode(', ') : '-' }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm font-bold uppercase text-gray-700">Cara Komunikasi Utama</p>
                            <p class="mt-1 text-lg font-semibold text-gray-900">
                                {{ $methods->isNotEmpty() ? $methods->implode(', ') : '-' }}
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-white border-2 border-gray-800 rounded-lg p-3">
                                <p class="text-sm font-bold uppercase text-gray-700">Perlu Juru Bahasa</p>
                                <p class="mt-1 text-lg font-bold text-gray-900">
                                    {{ $profile->needs_interpreter ? 'Ya' : 'Tidak' }}
                                </p>
                            </div>
                            <div class="bg-white border-2 border-gray-800 rounded-lg p-3">
                                <p class="text-sm font-bold uppercase text-gray-700">Perlu Pendamping</p>
                                <p class="mt-1 text-lg font-bold text-gray-900">
                                    {{ $profile->needs_companion ? 'Ya' : 'Tidak' }}
                                </p>
                            </div>
                        </div>

                        <div>
                            <p class="text-sm font-bold uppercase text-gray-700">Catatan Komunikasi</p>
                            <p class="mt-1 text-lg text-gray-900 whitespace-pre-line">
                                {{ $profile->notes ?: 'Tidak ada catatan khusus.' }}
                            </p>
                        </div>
                    @endif
                </div>

                @can('petugas.visit.complete', $visit)
                    <form method="POST" action="{{ route('petugas.kunjungan.complete', $visit) }}"
                          onsubmit="return confirm('Tandai kunjungan ini sudah selesai?');">
                        @csrf
                        @method('PATCH')
                        <x-primary-button class="w-full sm:w-auto justify-center min-h-[52px] px-6 py-3 text-base font-bold normal-case tracking-normal bg-gray-900 hover:bg-gray-800">
                            Tandai Kunjungan Selesai
                        </x-primary-button>
                    </form>
                @endcan
            </div>

            <!-- Permintaan Layanan -->
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-5">
                <h2 class="text-xl font-bold text-gray-900">
                    Permintaan Layanan Pendukung
                </h2>

                @if ($visit->serviceRequests->isEmpty())
                    <p class="text-lg text-gray-800">
                        Belum ada permintaan layanan untuk kunjungan ini.
                    </p>
                @else
                    <div class="space-y-4">
                        @foreach ($visit->serviceRequests as $serviceRequest)
                            <div class="border-2 border-gray-700 rounded-lg p-4 space-y-3">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <p class="text-lg font-bold text-gray-900">
                                        {{ $serviceRequest->typeLabel() }}
                                    </p>
                                    <span class="inline-flex items-center self-start px-3 py-1 rounded border-2 border-gray-900 text-sm font-bold text-gray-900 bg-gray-100">
                                        Status: {{ $serviceRequest->statusLabel() }}
                                    </span>
                                </div>

                                @if ($serviceRequest->notes)
                                    <p class="text-base text-gray-900 whitespace-pre-line">
                                        Catatan: {{ $serviceRequest->notes }}
                                    </p>
                                @endif

                                @if ($serviceRequest->handler)
                                    <p class="text-base text-gray-800">
                                        Ditangani oleh: {{ $serviceRequest->handler->name }}
                                    </p>
                                @endif

                                @can('petugas.service-request.transition', [$serviceRequest, 'proses'])
                                    <form method="POST" action="{{ route('petugas.layanan.action', $serviceRequest) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="proses">
                                        <x-primary-button class="min-h-[48px] px-5 py-3 text-base font-bold normal-case tracking-normal bg-gray-900 hover:bg-gray-800">
                                            Proses Layanan
                                        </x-primary-button>
                                    </form>
                                @endcan

                                @can('petugas.service-request.transition', [$serviceRequest, 'selesaikan'])
                                    <form method="POST" action="{{ route('petugas.layanan.action', $serviceRequest) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="action" value="selesaikan">
                                        <x-primary-button class="min-h-[48px] px-5 py-3 text-base font-bold normal-case tracking-normal bg-emerald-800 hover:bg-emerald-700">
                                            Selesaikan Layanan
                                        </x-primary-button>
                                    </form>
                                @endcan
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Percakapan & Frasa Cepat -->
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-6">
                <h2 class="text-xl font-bold text-gray-900">
                    Percakapan Tertulis
                </h2>

                @if ($visit->messages->isEmpty())
                    <p class="text-lg text-gray-800">
                        Belum ada pesan. Kirim pesan teks atau pilih frasa cepat di bawah.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($visit->messages as $message)
                            <div class="border-2 border-gray-800 rounded-lg p-4 bg-gray-50 space-y-1">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-sm font-bold text-gray-700">
                                    <span>
                                        {{ $message->user->name }} ({{ ucfirst($message->user->role) }})
                                    </span>
                                    <span>
                                        {{ $message->created_at->format('d-m-Y H:i') }}
                                    </span>
                                </div>
                                <p class="text-xl font-semibold text-gray-900 whitespace-pre-line">
                                    {{ $message->body }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('petugas.kunjungan.pesan.store', $visit) }}" class="space-y-5">
                    @csrf

                    @if ($phraseTemplates->isNotEmpty())
                        <div class="space-y-3">
                            <p class="text-lg font-bold text-gray-900">
                                Pilih Frasa Cepat (Langsung Kirim)
                            </p>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach ($phraseTemplates as $phrase)
                                    <button
                                        type="submit"
                                        name="phrase_template_id"
                                        value="{{ $phrase->id }}"
                                        formnovalidate
                                        class="text-left min-h-[52px] px-4 py-3 bg-white border-2 border-gray-900 rounded-lg text-base font-bold text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-400"
                                    >
                                        {{ $phrase->text }}
                                    </button>
                                @endforeach
                            </div>
                            <x-input-error :messages="$errors->get('phrase_template_id')" class="mt-2 text-base font-semibold" />
                        </div>
                    @endif

                    <div>
                        <x-input-label for="body" value="Atau Tulis Pesan Sendiri" class="text-lg font-bold text-gray-900" />
                        <textarea
                            id="body"
                            name="body"
                            rows="3"
                            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 rounded-md shadow-sm text-gray-900 focus:border-gray-900 focus:ring-gray-900"
                            placeholder="Tulis pesan singkat dan jelas untuk pasien atau pendamping..."
                        >{{ old('body') }}</textarea>
                        <x-input-error :messages="$errors->get('body')" class="mt-2 text-base font-semibold" />
                    </div>

                    <x-primary-button class="w-full sm:w-auto justify-center min-h-[52px] px-6 py-3 text-base font-bold normal-case tracking-normal bg-gray-900 hover:bg-gray-800">
                        Kirim Pesan
                    </x-primary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
