<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-gray-900 leading-tight">
            Dashboard Petugas Rumah Sakit
        </h1>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white border-2 border-gray-900 rounded-lg p-6 shadow-sm">
                <p class="text-xl font-semibold text-gray-900">
                    Halo, {{ Auth::user()->name }}
                </p>
                <p class="mt-2 text-lg text-gray-800">
                    Anda masuk sebagai Petugas Rumah Sakit.
                </p>
                @if (Auth::user()->hospital)
                    <p class="mt-2 text-lg text-gray-800">
                        Rumah sakit: {{ Auth::user()->hospital->name }}
                    </p>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
