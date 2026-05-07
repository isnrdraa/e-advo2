<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'e-Advokasi') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-50">
        <div class="flex min-h-screen items-center justify-center px-4 py-6">
            <div class="w-full max-w-[380px]">
                {{-- Logo --}}
                <div class="mb-5 flex items-center justify-center gap-2.5">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 text-xs font-bold text-white shadow-md shadow-blue-600/25">
                        EA
                    </div>
                    <div>
                        <div class="text-sm font-bold text-slate-900 leading-none">e-Advokasi</div>
                        <div class="text-[10px] text-slate-400 mt-0.5">Divisi Advokasi</div>
                    </div>
                </div>

                {{-- Card --}}
                <div class="rounded-2xl border border-slate-200/80 bg-white px-6 py-6 shadow-sm shadow-slate-200/50">
                    {{ $slot }}
                </div>

                <p class="mt-3 text-center text-[10px] text-slate-300">
                    &copy; {{ date('Y') }} BPMF FTI
                </p>
            </div>
        </div>
    </body>
</html>
