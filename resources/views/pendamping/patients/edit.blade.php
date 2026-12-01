<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Ubah Data Pasien
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                <form method="POST" action="{{ route('pendamping.pasien.update', $patient) }}">
                    @csrf
                    @method('PUT')

                    @include('pendamping.patients._form', [
                        'patient' => $patient,
                        'submitLabel' => 'Simpan Perubahan',
                        'cancelUrl' => route('pendamping.pasien.show', $patient),
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
