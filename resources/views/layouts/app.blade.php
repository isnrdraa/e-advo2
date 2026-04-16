<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'E-Advokasi') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-900 antialiased">
    <div class="min-h-screen lg:grid lg:grid-cols-[280px_minmax(0,1fr)]">
        @include('layouts.navigation')

        <div class="min-w-0">
            <header class="border-b border-slate-200 bg-white/95 backdrop-blur">
                <div class="flex flex-wrap items-center justify-between gap-4 px-6 py-4 lg:px-10">
                    <div>
                        @isset($header)
                            {{ $header }}
                        @else
                            <h1 class="text-xl font-semibold text-slate-900">E-Advokasi</h1>
                        @endisset
                    </div>

                    <div class="text-right text-sm text-slate-500">
                        <div>{{ auth()->user()->name }}</div>
                        <div>{{ auth()->user()->nim }}</div>
                    </div>
                </div>
            </header>

            <main class="px-6 py-6 lg:px-10">
                @if (session('status'))
                    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        <ul class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
