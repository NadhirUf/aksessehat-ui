@php
    $selectedPatientId = (string) old('patient_id', $visit?->patient_id ?? '');
    $selectedHospitalId = (string) old('hospital_id', $visit?->hospital_id ?? '');
    $scheduledValue = old('scheduled_at', $visit?->scheduled_at?->format('Y-m-d\TH:i') ?? '');
@endphp

<div class="space-y-6">
    @if ($patients->isEmpty())
        <div class="bg-amber-50 border-2 border-amber-800 text-amber-950 rounded-lg p-4 space-y-3">
            <p class="text-lg font-semibold">
                Anda belum memiliki data pasien. Tambahkan pasien dulu sebelum membuat kunjungan.
            </p>
            <a href="{{ route('pendamping.pasien.create') }}"
               class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800">
                + Tambah Pasien
            </a>
        </div>
    @endif

    <div>
        <x-input-label for="patient_id" value="Pilih Pasien" class="text-lg font-bold text-gray-900" />
        <select
            id="patient_id"
            name="patient_id"
            required
            class="mt-2 block w-full min-h-[48px] text-lg py-3 px-4 border-2 border-gray-800 rounded-md shadow-sm text-gray-900 bg-white focus:border-gray-900 focus:ring-gray-900"
        >
            <option value="">-- Pilih pasien --</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" @selected($selectedPatientId === (string) $patient->id)>
                    {{ $patient->name }}
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('patient_id')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="hospital_id" value="Pilih Rumah Sakit" class="text-lg font-bold text-gray-900" />
        <select
            id="hospital_id"
            name="hospital_id"
            required
            class="mt-2 block w-full min-h-[48px] text-lg py-3 px-4 border-2 border-gray-800 rounded-md shadow-sm text-gray-900 bg-white focus:border-gray-900 focus:ring-gray-900"
        >
            <option value="">-- Pilih rumah sakit --</option>
            @foreach ($hospitals as $hospital)
                <option value="{{ $hospital->id }}" @selected($selectedHospitalId === (string) $hospital->id)>
                    {{ $hospital->name }} ({{ $hospital->city }})
                </option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('hospital_id')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="department" value="Poli / Layanan Tujuan" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="department"
            name="department"
            type="text"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="old('department', $visit?->department)"
            required
            placeholder="Contoh: Poli Umum, Poli THT, Laboratorium"
        />
        <x-input-error :messages="$errors->get('department')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="scheduled_at" value="Jadwal Kunjungan" class="text-lg font-bold text-gray-900" />
        <x-text-input
            id="scheduled_at"
            name="scheduled_at"
            type="datetime-local"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 text-gray-900"
            :value="$scheduledValue"
            required
        />
        <x-input-error :messages="$errors->get('scheduled_at')" class="mt-2 text-base font-semibold" />
    </div>

    <div>
        <x-input-label for="notes" value="Catatan Singkat (Opsional)" class="text-lg font-bold text-gray-900" />
        <textarea
            id="notes"
            name="notes"
            rows="3"
            class="mt-2 block w-full text-lg py-3 px-4 border-2 border-gray-800 rounded-md shadow-sm text-gray-900 focus:border-gray-900 focus:ring-gray-900"
            placeholder="Contoh: Pasien datang untuk kontrol rutin."
        >{{ old('notes', $visit?->notes) }}</textarea>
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
