<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Ubah Akun Petugas
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                <form method="POST" action="{{ route('admin.petugas.update', $staff) }}">
                    @csrf
                    @method('PUT')

                    @include('admin.staff._form', [
                        'staff' => $staff,
                        'hospitals' => $hospitals,
                        'submitLabel' => 'Simpan Perubahan',
                        'cancelUrl' => route('admin.petugas.index'),
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
