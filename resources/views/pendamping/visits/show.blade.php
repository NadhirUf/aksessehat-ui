<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                Detail Kunjungan
            </h1>
            <a href="{{ route('pendamping.kunjungan.index') }}"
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

            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-sm font-bold uppercase text-gray-700">Pasien</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900">{{ $visit->patient->name }}</p>
                    </div>
                    <span class="inline-flex items-center self-start px-4 py-2 rounded-md border-2 border-gray-900 text-base font-bold text-gray-900 bg-gray-100">
                        Status: {{ $visit->statusLabel() }}
                    </span>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Rumah Sakit</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">
                        {{ $visit->hospital->name }} ({{ $visit->hospital->city }})
                    </p>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Poli / Layanan</p>
                    <p class="mt-1 text-lg text-gray-900">{{ $visit->department ?: '-' }}</p>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Jadwal Kunjungan</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">
                        {{ $visit->scheduled_at->format('d-m-Y H:i') }}
                    </p>
                </div>

                <div>
                    <p class="text-sm font-bold uppercase text-gray-700">Catatan Singkat</p>
                    <p class="mt-1 text-lg text-gray-900 whitespace-pre-line">
                        {{ $visit->notes ?: 'Tidak ada catatan.' }}
                    </p>
                </div>

                @if ($visit->canBeModifiedByCaregiver())
                    <div class="flex flex-col sm:flex-row gap-4 pt-3">
                        <a href="{{ route('pendamping.kunjungan.edit', $visit) }}"
                           class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800">
                            Ubah Kunjungan
                        </a>

                        <form method="POST" action="{{ route('pendamping.kunjungan.cancel', $visit) }}"
                              onsubmit="return confirm('Batalkan kunjungan ini?');">
                            @csrf
                            @method('PATCH')
                            <x-danger-button class="w-full sm:w-auto justify-center min-h-[52px] px-6 py-3 text-base font-bold normal-case tracking-normal">
                                Batalkan Kunjungan
                            </x-danger-button>
                        </form>
                    </div>
                @endif
            </div>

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
                            <div class="border-2 border-gray-400 rounded-lg p-4 space-y-3">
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

                                @if ($serviceRequest->canBeCancelledByCaregiver())
                                    <form method="POST" action="{{ route('pendamping.layanan.cancel', $serviceRequest) }}"
                                          onsubmit="return confirm('Batalkan permintaan layanan ini?');">
                                        @csrf
                                        @method('PATCH')
                                        <x-danger-button class="min-h-[48px] px-5 py-2 text-base font-bold normal-case tracking-normal">
                                            Batalkan Permintaan
                                        </x-danger-button>
                                    </form>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($visit->canBeModifiedByCaregiver())
                    <hr class="border-gray-300">

                    <form method="POST" action="{{ route('pendamping.kunjungan.layanan.store', $visit) }}" class="space-y-4">
                        @csrf

                        <h3 class="text-lg font-bold text-gray-900">
                            Ajukan Permintaan Layanan Baru
                        </h3>

                        <div>
                            <x-input-label for="type" value="Jenis Layanan yang Dibutuhkan" class="text-base font-bold text-gray-900" />
                            <select
                                id="type"
                                name="type"
                                required
                                class="mt-2 block w-full min-h-[48px] text-lg py-3 px-4 border-2 border-gray-800 rounded-md shadow-sm text-gray-900 bg-white focus:border-gray-900 focus:ring-gray-900"
                            >
                                <option value="">-- Pilih layanan --</option>
                                @foreach (\App\Models\ServiceRequest::TYPES as $value => $label)
                                    <option value="{{ $value }}" @selected(old('type') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('type')" class="mt-2 text-base font-semibold" />
                        </div>

                        <div>
                            <x-input-label for="service_notes" value="Catatan Permintaan (Opsional)" class="text-base font-bold text-gray-900" />
                            <textarea
                                id="service_notes"
                                name="notes"
                                rows="3"
                                class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 rounded-md shadow-sm text-gray-900 focus:border-gray-900 focus:ring-gray-900"
                                placeholder="Contoh: Mohon pendampingan mulai dari loket pendaftaran."
                            >{{ old('notes') }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2 text-base font-semibold" />
                        </div>

                        <x-primary-button class="w-full sm:w-auto justify-center min-h-[52px] px-6 py-3 text-base font-bold normal-case tracking-normal bg-gray-900 hover:bg-gray-800">
                            Ajukan Permintaan Layanan
                        </x-primary-button>
                    </form>
                @endif
            </div>

            <!-- Percakapan & Frasa Cepat -->
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-6">
                <h2 class="text-xl font-bold text-gray-900">
                    Percakapan dengan Petugas
                </h2>

                @if ($visit->messages->isEmpty())
                    <p class="text-lg text-gray-800">
                        Belum ada pesan untuk kunjungan ini.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach ($visit->messages as $message)
                            @php
                                $senderLabel = match (true) {
                                    $message->user_id === Auth::id() => 'Anda',
                                    $message->user->role === 'petugas' => 'Petugas',
                                    default => ucfirst($message->user->role),
                                };
                            @endphp
                            <div class="border-2 border-gray-800 rounded-lg p-4 bg-gray-50 space-y-1">
                                <div class="flex flex-wrap items-center justify-between gap-2 text-sm font-bold text-gray-900">
                                    <span>
                                        {{ $senderLabel }} — {{ $message->user->name }}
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

                @if ($visit->canBeModifiedByCaregiver())
                    <form method="POST" action="{{ route('pendamping.kunjungan.pesan.store', $visit) }}" class="space-y-5">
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
                                placeholder="Tulis pesan singkat dan jelas untuk petugas rumah sakit..."
                            >{{ old('body') }}</textarea>
                            <x-input-error :messages="$errors->get('body')" class="mt-2 text-base font-semibold" />
                        </div>

                        <x-primary-button class="w-full sm:w-auto justify-center min-h-[52px] px-6 py-3 text-base font-bold normal-case tracking-normal bg-gray-900 hover:bg-gray-800">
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
