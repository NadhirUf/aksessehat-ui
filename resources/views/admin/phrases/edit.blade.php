<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Ubah Frasa Cepat
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.frasa.update', $phrase) }}">
                    @csrf
                    @method('PUT')

                    @include('admin.phrases._form', [
                        'phrase' => $phrase,
                        'submitLabel' => 'Simpan Perubahan',
                        'cancelUrl' => route('admin.frasa.index'),
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
