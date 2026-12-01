@php
    $initialFacilities = old('facilities');

    if ($initialFacilities === null) {
        $initialFacilities = $hospital
            ? $hospital->facilities->map(fn ($facility) => [
                'name' => $facility->name,
                'is_available' => (bool) $facility->is_available,
            ])->values()->all()
            : [];
    } else {
        $initialFacilities = collect($initialFacilities)->map(fn ($facility) => [
            'name' => (string) ($facility['name'] ?? ''),
            'is_available' => (bool) ($facility['is_available'] ?? false),
        ])->values()->all();
    }

    if ($initialFacilities === []) {
        $initialFacilities = [['name' => '', 'is_available' => true]];
    }
@endphp

<div class="space-y-6">
    <div>
        <x-input-label for="name" value="Nama Rumah Sakit" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('name', $hospital?->name)"
            required
            autofocus
            placeholder="Contoh: RS Contoh Harapan"
        />
        <x-input-error :messages="$errors->get('name')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="address" value="Alamat" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="address"
            name="address"
            type="text"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('address', $hospital?->address)"
            required
            placeholder="Contoh: Jl. Contoh No. 10"
        />
        <x-input-error :messages="$errors->get('address')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="city" value="Kota / Kabupaten" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="city"
            name="city"
            type="text"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('city', $hospital?->city)"
            required
            placeholder="Contoh: Surakarta"
        />
        <x-input-error :messages="$errors->get('city')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="phone" value="Nomor Telepon (Opsional)" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="phone"
            name="phone"
            type="text"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('phone', $hospital?->phone)"
            placeholder="Contoh: 0271-000001"
        />
        <x-input-error :messages="$errors->get('phone')" class="mt-2 text-base font-semibold" />
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <x-input-label for="latitude" value="Latitude (Opsional)" class="text-lg font-bold text-gray-900" />
            <x-text-input
                id="latitude"
                name="latitude"
                type="text"
                class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
                :value="old('latitude', $hospital?->latitude)"
                placeholder="Contoh: -7.5755000"
            />
            <x-input-error :messages="$errors->get('latitude')" class="mt-2 text-base font-semibold" />
        </div>

        <div>
            <x-input-label for="longitude" value="Longitude (Opsional)" class="text-lg font-bold text-gray-900" />
            <x-text-input
                id="longitude"
                name="longitude"
                type="text"
                class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
                :value="old('longitude', $hospital?->longitude)"
                placeholder="Contoh: 110.8243000"
            />
            <x-input-error :messages="$errors->get('longitude')" class="mt-2 text-base font-semibold" />
        </div>
    </div>

    <fieldset
        x-data="{
            facilities: @js($initialFacilities),
            addRow() {
                this.facilities.push({ name: '', is_available: true });
            },
            removeRow(index) {
                this.facilities.splice(index, 1);
                if (this.facilities.length === 0) {
                    this.facilities.push({ name: '', is_available: true });
                }
            }
        }"
        class="border-2 border-gray-800 rounded-lg p-4 space-y-4"
    >
        <legend class="px-2 text-lg font-bold text-gray-900">Fasilitas Ramah Disabilitas</legend>
        <p class="text-base text-gray-800">
            Isi nama fasilitas yang tersedia di rumah sakit. Biarkan kosong jika tidak ada.
        </p>

        <div class="space-y-3">
            <template x-for="(facility, index) in facilities" :key="index">
                <div class="p-3 border-2 border-gray-400 rounded-lg bg-white space-y-3">
                    <div>
                        <label :for="'facility-name-' + index" class="block text-base font-bold text-gray-900">
                            Nama Fasilitas
                        </label>
                        <input
                            :id="'facility-name-' + index"
                            type="text"
                            :name="'facilities[' + index + '][name]'"
                            x-model="facility.name"
                            placeholder="Contoh: Jalur landai (ramp)"
                            class="mt-1 block w-full text-lg py-3 px-4 border-2 border-gray-800 rounded-md text-gray-900"
                        >
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <label class="inline-flex items-center gap-3 min-h-[48px] cursor-pointer">
                            <input type="hidden" :name="'facilities[' + index + '][is_available]'" value="0">
                            <input
                                type="checkbox"
                                :name="'facilities[' + index + '][is_available]'"
                                value="1"
                                x-model="facility.is_available"
                                class="h-6 w-6 rounded border-2 border-gray-800 text-gray-900 focus:ring-gray-900"
                            >
                            <span class="text-lg font-medium text-gray-900">Tersedia saat ini</span>
                        </label>

                        <button
                            type="button"
                            @click="removeRow(index)"
                            class="inline-flex items-center justify-center min-h-[48px] px-4 py-2 bg-white border-2 border-red-800 text-red-900 text-base font-bold rounded-lg hover:bg-red-50"
                        >
                            Hapus Baris
                        </button>
                    </div>
                </div>
            </template>
        </div>

        <x-input-error :messages="$errors->get('facilities')" class="mt-2 text-base font-semibold" />
        <x-input-error :messages="$errors->get('facilities.*.name')" class="mt-2 text-base font-semibold" />
        <x-input-error :messages="$errors->get('facilities.*.is_available')" class="mt-2 text-base font-semibold" />

        <div>
            <button
                type="button"
                @click="addRow()"
                class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-gray-900 text-gray-900 text-base font-bold rounded-lg hover:bg-gray-100"
            >
                + Tambah Fasilitas
            </button>
        </div>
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
