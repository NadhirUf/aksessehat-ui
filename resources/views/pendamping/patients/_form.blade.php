@php
    $profile = $patient?->communicationProfile;
    $selectedDisabilities = old('disability_types', $profile?->disability_types ?? []);
    $selectedMethods = old('preferred_methods', $profile?->preferred_methods ?? []);
    $needsInterpreter = old('needs_interpreter', $profile ? ($profile->needs_interpreter ? '1' : '0') : '0');
    $needsCompanion = old('needs_companion', $profile ? ($profile->needs_companion ? '1' : '0') : '0');
@endphp

<div class="space-y-6">
    <div>
        <x-input-label for="name" value="Nama Lengkap Pasien" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('name', $patient?->name)"
            required
            autofocus
            placeholder="Contoh: Budi Santoso"
        />
        <x-input-error :messages="$errors->get('name')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="birth_date" value="Tanggal Lahir (Opsional)" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="birth_date"
            name="birth_date"
            type="date"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('birth_date', $patient?->birth_date?->format('Y-m-d'))"
        />
        <x-input-error :messages="$errors->get('birth_date')" class="mt-2 text-base font-semibold" />
    </div>

    <fieldset class="border-2 border-gray-800 rounded-lg p-4">
        <legend class="px-2 text-lg font-bold text-gray-900">Jenis Disabilitas (Pilih satu atau lebih)</legend>
        <div class="mt-2 grid grid-cols-1 gap-3">
            @foreach (\App\Models\CommunicationProfile::DISABILITY_TYPES as $value => $label)
                <label class="flex items-center gap-3 min-h-[48px] p-3 border-2 border-gray-400 rounded-lg bg-white hover:bg-gray-50 cursor-pointer">
                    <input
                        type="checkbox"
                        name="disability_types[]"
                        value="{{ $value }}"
                        @checked(in_array($value, $selectedDisabilities, true))
                        class="h-6 w-6 rounded border-2 border-gray-800 text-gray-900 focus:ring-gray-900"
                    >
                    <span class="text-lg font-medium text-gray-900">{{ $label }}</span>
                </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('disability_types')" class="mt-2 text-base font-semibold" />
        <x-input-error :messages="$errors->get('disability_types.*')" class="mt-2 text-base font-semibold" />
    </fieldset>

    <fieldset class="border-2 border-gray-800 rounded-lg p-4">
        <legend class="px-2 text-lg font-bold text-gray-900">Cara Komunikasi (Pilih satu atau lebih)</legend>
        <div class="mt-2 grid grid-cols-1 gap-3">
            @foreach (\App\Models\CommunicationProfile::PREFERRED_METHODS as $value => $label)
                <label class="flex items-center gap-3 min-h-[48px] p-3 border-2 border-gray-400 rounded-lg bg-white hover:bg-gray-50 cursor-pointer">
                    <input
                        type="checkbox"
                        name="preferred_methods[]"
                        value="{{ $value }}"
                        @checked(in_array($value, $selectedMethods, true))
                        class="h-6 w-6 rounded border-2 border-gray-800 text-gray-900 focus:ring-gray-900"
                    >
                    <span class="text-lg font-medium text-gray-900">{{ $label }}</span>
                </label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('preferred_methods')" class="mt-2 text-base font-semibold" />
        <x-input-error :messages="$errors->get('preferred_methods.*')" class="mt-2 text-base font-semibold" />
    </fieldset>

    <fieldset class="border-2 border-gray-800 rounded-lg p-4">
        <legend class="px-2 text-lg font-bold text-gray-900">Perlu Juru Bahasa Isyarat?</legend>
        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="flex items-center gap-3 min-h-[48px] p-3 border-2 border-gray-400 rounded-lg bg-white hover:bg-gray-50 cursor-pointer">
                <input
                    type="radio"
                    name="needs_interpreter"
                    value="1"
                    @checked((string) $needsInterpreter === '1')
                    class="h-6 w-6 border-2 border-gray-800 text-gray-900 focus:ring-gray-900"
                >
                <span class="text-lg font-medium text-gray-900">Ya, perlu juru bahasa</span>
            </label>
            <label class="flex items-center gap-3 min-h-[48px] p-3 border-2 border-gray-400 rounded-lg bg-white hover:bg-gray-50 cursor-pointer">
                <input
                    type="radio"
                    name="needs_interpreter"
                    value="0"
                    @checked((string) $needsInterpreter === '0')
                    class="h-6 w-6 border-2 border-gray-800 text-gray-900 focus:ring-gray-900"
                >
                <span class="text-lg font-medium text-gray-900">Tidak perlu</span>
            </label>
        </div>
        <x-input-error :messages="$errors->get('needs_interpreter')" class="mt-2 text-base font-semibold" />
    </fieldset>

    <fieldset class="border-2 border-gray-800 rounded-lg p-4">
        <legend class="px-2 text-lg font-bold text-gray-900">Perlu Pendamping Saat Layanan?</legend>
        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="flex items-center gap-3 min-h-[48px] p-3 border-2 border-gray-400 rounded-lg bg-white hover:bg-gray-50 cursor-pointer">
                <input
                    type="radio"
                    name="needs_companion"
                    value="1"
                    @checked((string) $needsCompanion === '1')
                    class="h-6 w-6 border-2 border-gray-800 text-gray-900 focus:ring-gray-900"
                >
                <span class="text-lg font-medium text-gray-900">Ya, perlu pendamping</span>
            </label>
            <label class="flex items-center gap-3 min-h-[48px] p-3 border-2 border-gray-400 rounded-lg bg-white hover:bg-gray-50 cursor-pointer">
                <input
                    type="radio"
                    name="needs_companion"
                    value="0"
                    @checked((string) $needsCompanion === '0')
                    class="h-6 w-6 border-2 border-gray-800 text-gray-900 focus:ring-gray-900"
                >
                <span class="text-lg font-medium text-gray-900">Tidak perlu</span>
            </label>
        </div>
        <x-input-error :messages="$errors->get('needs_companion')" class="mt-2 text-base font-semibold" />
    </fieldset>

    <div>
        <x-input-label for="notes" value="Catatan Komunikasi (Opsional)" class="text-lg font-bold text-gray-900" />
        <textarea
            id="notes"
            name="notes"
            rows="4"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 rounded-md shadow-sm text-gray-900 focus:border-gray-900 focus:ring-gray-900"
            placeholder="Contoh: Pasien lebih nyaman membaca tulisan singkat."
        >{{ old('notes', $profile?->notes) }}</textarea>
        <x-input-error :messages="$errors->get('notes')" class="mt-2 text-base font-semibold" />
    </div>

    <div class="flex flex-col sm:flex-row gap-4 pt-2">
        <x-primary-button class="justify-center min-h-[52px] px-6 py-3 text-base font-bold normal-case tracking-normal bg-gray-900 hover:bg-gray-800">
            {{ $submitLabel }}
        </x-primary-button>
        <a href="{{ $cancelUrl }}"
           class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-white border-2 border-gray-900 text-gray-900 text-base font-bold rounded-md hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-400">
            Batal
        </a>
    </div>
</div>
