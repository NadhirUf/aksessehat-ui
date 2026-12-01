<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Tambah Akun Petugas Baru
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                @if ($hospitals->isEmpty())
                    <div class="space-y-4">
                        <p class="text-lg font-bold text-red-900">
                            Belum ada rumah sakit. Tambah rumah sakit dulu sebelum membuat akun petugas.
                        </p>
                        <a href="{{ route('admin.rumah-sakit.create') }}"
                           class="inline-flex items-center justify-center min-h-[52px] px-6 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800">
                            + Tambah Rumah Sakit
                        </a>
                    </div>
                @else
                    <form method="POST" action="{{ route('admin.petugas.store') }}">
                        @csrf

                        @include('admin.staff._form', [
                            'staff' => null,
                            'hospitals' => $hospitals,
                            'submitLabel' => 'Simpan Akun Petugas',
                            'cancelUrl' => route('admin.petugas.index'),
                        ])
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
