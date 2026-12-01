<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' — AksesSehat' : 'AksesSehat' }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-lg text-slate-900 bg-[#f6f7f5] antialiased">
        <main class="min-h-screen flex flex-col sm:justify-center items-center px-4 py-8">
            <div class="mb-6">
                <a href="/" class="inline-flex items-center gap-3 rounded-lg px-3 py-2 focus:outline-none focus-visible:ring-4 focus-visible:ring-teal-600">
                    <x-application-logo class="w-10 h-10 text-teal-700" />
                    <span class="text-2xl font-semibold text-slate-900">AksesSehat</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md px-6 py-6 bg-white border border-slate-300 rounded-xl shadow-sm">
                {{ $slot }}
            </div>
        </main>
    </body>
</html>
