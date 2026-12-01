<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                Daftar Akun Petugas
            </h1>
            <a href="{{ route('admin.petugas.create') }}"
               class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400">
                + Tambah Petugas
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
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

            @if ($staffList->isEmpty())
                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 text-center space-y-4">
                    <p class="text-xl font-semibold text-gray-900">
                        Belum ada akun petugas rumah sakit.
                    </p>
                    <div>
                        <a href="{{ route('admin.petugas.create') }}"
                           class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800">
                            + Tambah Petugas Pertama
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($staffList as $staff)
                        <div class="bg-white border-2 border-gray-900 rounded-lg p-5 shadow-sm space-y-4">
                            <div>
                                <h2 class="text-xl font-bold text-gray-900">
                                    {{ $staff->name }}
                                </h2>
                                <p class="mt-1 text-base text-gray-900">
                                    <span class="font-bold">Email:</span> {{ $staff->email }}
                                </p>
                                <p class="mt-1 text-base text-gray-900">
                                    <span class="font-bold">Rumah Sakit:</span>
                                    {{ $staff->hospital?->name ?? 'Belum dipilih' }}
                                </p>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                                <a href="{{ route('admin.petugas.edit', $staff) }}"
                                   class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800">
                                    Ubah Data
                                </a>
                                <form method="POST" action="{{ route('admin.petugas.destroy', $staff) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus akun petugas ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full sm:w-auto inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-white border-2 border-red-800 text-red-900 text-base font-bold rounded-lg hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
