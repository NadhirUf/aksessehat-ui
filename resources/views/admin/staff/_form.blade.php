<div class="space-y-6">
    <div>
        <x-input-label for="name" value="Nama Petugas" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('name', $staff?->name)"
            required
            autofocus
            placeholder="Contoh: Siti Aminah"
        />
        <x-input-error :messages="$errors->get('name')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="email" value="Email" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="email"
            name="email"
            type="email"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('email', $staff?->email)"
            required
            placeholder="Contoh: petugas1@aksessehat.test"
        />
        <x-input-error :messages="$errors->get('email')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="hospital_id" value="Rumah Sakit" class="text-lg font-bold text-gray-900" />
        <select
            id="hospital_id"
            name="hospital_id"
            required
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 rounded-md shadow-sm text-gray-900 bg-white focus:border-gray-900 focus:ring-gray-900"
        >
            <option value="">-- Pilih Rumah Sakit --</option>
            @foreach ($hospitals as $hospital)
                <option value="{{ $hospital->id }}" @selected((string) old('hospital_id', $staff?->hospital_id) === (string) $hospital->id)>
                    {{ $hospital->name }} ({{ $hospital->city }})
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('hospital_id')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label
            for="password"
            :value="$staff ? 'Kata Sandi Baru (Kosongkan jika tidak diubah)' : 'Kata Sandi (Minimal 8 karakter)'"
            class="text-lg font-bold text-gray-900"
        />
        <x-text-input
            id="password"
            name="password"
            type="password"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :required="$staff === null"
            autocomplete="new-password"
        />
        <x-input-error :messages="$errors->get('password')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="password_confirmation" value="Ulangi Kata Sandi" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="password_confirmation"
            name="password_confirmation"
            type="password"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :required="$staff === null"
            autocomplete="new-password"
        />
    </div>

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
