<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                Detail Kunjungan
            </h1>
            <a href="{{ route('pasien.kunjungan.index') }}"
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
                $profile = $visit->patient->communicationProfile;
                $disabilities = collect($profile?->disability_types ?? [])
                    ->map(fn ($item) => \App\Models\CommunicationProfile::DISABILITY_TYPES[$item] ?? $item);
                $methods = collect($profile?->preferred_methods ?? [])
                    ->map(fn ($item) => \App\Models\CommunicationProfile::PREFERRED_METHODS[$item] ?? $item);
            @endphp

            <!-- Informasi Kunjungan -->
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-700">Rumah Sakit</p>
                        <h2 class="mt-1 text-2xl font-bold text-gray-900">
                            {{ $visit->hospital->name }} ({{ $visit->hospital->city }})
                        </h2>
                    </div>
                    <span class="inline-flex items-center self-start px-4 py-2 rounded-md border-2 border-gray-900 text-base font-bold text-gray-900 bg-gray-100">
                        Status: {{ $visit->statusLabel() }}
                    </span>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Poli / Layanan</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ $visit->department ?: '-' }}</p>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Jadwal Kunjungan</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">
                        {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                    </p>
                </div>

                @if ($visit->notes)
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-700">Catatan Kunjungan</p>
                        <p class="mt-1 text-lg text-gray-900 whitespace-pre-line">{{ $visit->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Profil Komunikasi (Hanya Baca) -->
            <div class="bg-amber-50 border-2 border-gray-900 rounded-lg p-6 space-y-4">
                <h2 class="text-xl font-bold text-gray-900">
                    Profil Komunikasi Saya
                </h2>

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

                    @if ($profile->notes)
                        <div>
                            <p class="text-sm font-bold uppercase text-gray-700">Catatan Komunikasi</p>
                            <p class="mt-1 text-lg text-gray-900 whitespace-pre-line">{{ $profile->notes }}</p>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Permintaan Layanan (Hanya Baca) -->
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-4">
                <h2 class="text-xl font-bold text-gray-900">
                    Permintaan Layanan Pendukung
                </h2>

                @if ($visit->serviceRequests->isEmpty())
                    <p class="text-lg text-gray-800">
                        Belum ada permintaan layanan untuk kunjungan ini.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($visit->serviceRequests as $serviceRequest)
                            <div class="border-2 border-gray-400 rounded-lg p-4 space-y-2">
                                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                                    <p class="text-lg font-bold text-gray-900">
                                        {{ $serviceRequest->typeLabel() }}
                                    </p>
                                    <span class="inline-flex items-center self-start px-3 py-1 rounded border-2 border-gray-800 text-sm font-bold text-gray-900 bg-gray-100">
                                        Status: {{ $serviceRequest->statusLabel() }}
                                    </span>
                                </div>
                                @if ($serviceRequest->notes)
                                    <p class="text-base text-gray-900 whitespace-pre-line">
                                        Catatan: {{ $serviceRequest->notes }}
                                    </p>
                                @endif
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
                        Belum ada pesan. Pilih frasa cepat atau tulis pesan di bawah.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($visit->messages as $message)
                            <div class="border-2 border-gray-800 rounded-lg p-4 bg-gray-50 space-y-1">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-sm font-bold text-gray-900">
                                    <span>
                                        {{ $message->senderLabelFor(Auth::user()) }}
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

                @if ($visit->status === \App\Models\Visit::STATUS_TERJADWAL)
                    <form method="POST" action="{{ route('pasien.kunjungan.pesan.store', $visit) }}" class="space-y-5">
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
                                            class="text-left min-h-[56px] px-4 py-3 bg-white border-2 border-gray-900 rounded-lg text-lg font-bold text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-400"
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
                                placeholder="Tulis pesan singkat untuk petugas atau pendamping..."
                            >{{ old('body') }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2 text-base font-semibold" />
                        </div>

                        <x-primary-button class="w-full sm:w-auto justify-center min-h-[56px] px-6 py-3 text-lg font-bold normal-case tracking-normal bg-gray-900 hover:bg-gray-800">
                            Kirim Pesan
                        </x-primary-button>
                    </form>
                @else
                    <div class="border-2 border-gray-400 bg-gray-100 rounded-lg p-4">
                        <p class="text-base font-bold text-gray-900">
                            Pesan tidak dapat dikirim karena kunjungan sudah selesai atau dibatalkan.
                        </p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
