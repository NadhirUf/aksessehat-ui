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

            @if (session('error'))
                <div class="bg-red-50 border-2 border-red-800 text-red-950 rounded-lg p-4 text-lg font-semibold">
                    {{ session('error') }}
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

            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm space-y-5">
                <h2 class="text-xl font-bold text-gray-900">
                    Akun Login Pasien
                </h2>

                @if ($patient->account)
                    <div class="space-y-2">
                        <p class="text-sm font-bold uppercase text-gray-700">Email Akun Pasien</p>
                        <p class="text-lg font-bold text-gray-900">{{ $patient->account->email }}</p>
                        <p class="text-base text-gray-800">
                            Pasien dapat masuk menggunakan email ini untuk melihat kunjungan dan mengirim pesan.
                        </p>
                    </div>

                    <hr class="border-gray-300">

                    <form method="POST" action="{{ route('pendamping.pasien.akun.update-password', $patient) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <h3 class="text-lg font-bold text-gray-900">
                            Atur Ulang Password
                        </h3>

                        <div>
                            <x-input-label for="reset_password" value="Kata Sandi Baru (Minimal 8 karakter)" class="text-base font-bold text-gray-900" />
                            <x-text-input
                                id="reset_password"
                                name="password"
                                type="password"
                                class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
                                required
                                autocomplete="new-password"
                            />
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-base font-semibold" />
                        </div>

                        <div>
                            <x-input-label for="reset_password_confirmation" value="Ulangi Kata Sandi Baru" class="text-base font-bold text-gray-900" />
                            <x-text-input
                                id="reset_password_confirmation"
                                name="password_confirmation"
                                type="password"
                                class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
                                required
                                autocomplete="new-password"
                            />
                        </div>

                        <x-primary-button class="w-full sm:w-auto justify-center min-h-[52px] px-6 py-3 text-base font-bold normal-case tracking-normal bg-gray-900 hover:bg-gray-800">
                            Atur Ulang Password
                        </x-primary-button>
                    </form>
                @else
                    <p class="text-lg text-gray-800">
                        Pasien belum memiliki akun login. Buat akun agar pasien bisa membaca pesan dan mengirim frasa cepat sendiri.
                    </p>

                    <form method="POST" action="{{ route('pendamping.pasien.akun.store', $patient) }}" class="space-y-4">
                        @csrf

                        <h3 class="text-lg font-bold text-gray-900">
                            Buat Akun Pasien
                        </h3>

                        <div>
                            <x-input-label for="account_email" value="Email Akun Pasien" class="text-base font-bold text-gray-900" />
                            <x-text-input
                                id="account_email"
                                name="email"
                                type="email"
                                class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
                                :value="old('email')"
                                required
                                placeholder="Contoh: pasien1@aksessehat.test"
                            />
                            <x-input-error :messages="$errors->get('email')" class="mt-2 text-base font-semibold" />
                        </div>

                        <div>
                            <x-input-label for="account_password" value="Kata Sandi (Minimal 8 karakter)" class="text-base font-bold text-gray-900" />
                            <x-text-input
                                id="account_password"
                                name="password"
                                type="password"
                                class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
                                required
                                autocomplete="new-password"
                            />
                            <x-input-error :messages="$errors->get('password')" class="mt-2 text-base font-semibold" />
                        </div>

                        <div>
                            <x-input-label for="account_password_confirmation" value="Ulangi Kata Sandi" class="text-base font-bold text-gray-900" />
                            <x-text-input
                                id="account_password_confirmation"
                                name="password_confirmation"
                                type="password"
                                class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
                                required
                                autocomplete="new-password"
                            />
                        </div>

                        <x-primary-button class="w-full sm:w-auto justify-center min-h-[52px] px-6 py-3 text-base font-bold normal-case tracking-normal bg-gray-900 hover:bg-gray-800">
                            Buat Akun Pasien
                        </x-primary-button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
