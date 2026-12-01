<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <h1 class="text-2xl font-bold text-gray-900 leading-tight">
                Daftar Frasa Cepat
            </h1>
            <a href="{{ route('admin.frasa.create') }}"
               class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800 focus:outline-none focus:ring-4 focus:ring-gray-400">
                + Tambah Frasa Cepat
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

            @if ($phrases->isEmpty())
                <div class="bg-white border-2 border-gray-900 rounded-lg p-6 text-center space-y-4">
                    <p class="text-xl font-semibold text-gray-900">
                        Belum ada frasa cepat.
                    </p>
                    <div>
                        <a href="{{ route('admin.frasa.create') }}"
                           class="inline-flex items-center justify-center min-h-[48px] px-6 py-3 bg-gray-900 text-white text-lg font-bold rounded-lg hover:bg-gray-800">
                            + Tambah Frasa Pertama
                        </a>
                    </div>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($phrases as $phrase)
                        <div class="bg-white border-2 border-gray-900 rounded-lg p-5 shadow-sm space-y-4">
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-block px-3 py-1 bg-gray-900 text-white text-sm font-bold rounded">
                                        {{ \App\Models\PhraseTemplate::CATEGORIES[$phrase->category] ?? ucfirst($phrase->category) }}
                                    </span>
                                    <span class="inline-block px-3 py-1 border-2 border-gray-900 text-sm font-bold rounded {{ $phrase->is_active ? 'bg-emerald-50 text-emerald-950' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $phrase->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                                <p class="text-xl font-bold text-gray-900">
                                    {{ $phrase->text }}
                                </p>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                                <a href="{{ route('admin.frasa.edit', $phrase) }}"
                                   class="inline-flex items-center justify-center min-h-[48px] px-5 py-3 bg-gray-900 text-white text-base font-bold rounded-lg hover:bg-gray-800">
                                    Ubah Frasa
                                </a>
                                <form method="POST" action="{{ route('admin.frasa.destroy', $phrase) }}"
                                      onsubmit="return confirm('Yakin ingin menghapus frasa cepat ini?');">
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
