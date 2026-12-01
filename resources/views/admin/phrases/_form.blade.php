@php
    $isActive = old('is_active', $phrase ? ($phrase->is_active ? '1' : '0') : '1');
@endphp

<div class="space-y-6">
    <div>
        <x-input-label for="category" value="Kategori" class="text-lg font-bold text-gray-900" />
        <select
            id="category"
            name="category"
            required
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 rounded-md shadow-sm text-gray-900 bg-white focus:border-gray-900 focus:ring-gray-900"
        >
            <option value="">-- Pilih Kategori --</option>
            @foreach (\App\Models\PhraseTemplate::CATEGORIES as $value => $label)
                <option value="{{ $value }}" @selected(old('category', $phrase?->category) === $value)>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('category')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="text" value="Teks Frasa Cepat" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="text"
            name="text"
            type="text"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('text', $phrase?->text)"
            required
            placeholder="Contoh: Tolong bicara lebih pelan."
        />
        <x-input-error :messages="$errors->get('text')" class="mt-2 text-base font-semibold" />
    </div>

    <fieldset class="border-2 border-gray-800 rounded-lg p-4">
        <legend class="px-2 text-lg font-bold text-gray-900">Status Frasa</legend>
        <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-3">
            <label class="flex items-center gap-3 min-h-[48px] p-3 border-2 border-gray-400 rounded-lg bg-white hover:bg-gray-50 cursor-pointer">
                <input
                    type="radio"
                    name="is_active"
                    value="1"
                    @checked((string) $isActive === '1')
                    class="h-6 w-6 border-2 border-gray-800 text-gray-900 focus:ring-gray-900"
                >
                <span class="text-lg font-medium text-gray-900">Aktif (ditampilkan)</span>
            </label>
            <label class="flex items-center gap-3 min-h-[48px] p-3 border-2 border-gray-400 rounded-lg bg-white hover:bg-gray-50 cursor-pointer">
                <input
                    type="radio"
                    name="is_active"
                    value="0"
                    @checked((string) $isActive === '0')
                    class="h-6 w-6 border-2 border-gray-800 text-gray-900 focus:ring-gray-900"
                >
                <span class="text-lg font-medium text-gray-900">Nonaktif</span>
            </label>
        </div>
        <x-input-error :messages="$errors->get('is_active')" class="mt-2 text-base font-semibold" />
    </fieldset>

    <div class="flex flex-col sm:flex-row gap-4 pt-2">
        <button
            type="submit"
            class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400"
        >
            {{ $submitLabel }}
        </button>
        <a
            href="{{ $cancelUrl }}"
            class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-white border-2 border-gray-900 text-gray-900 text-lg font-bold rounded-lg hover:bg-gray-100"
        >
            Batal
        </a>
    </div>
</div>
