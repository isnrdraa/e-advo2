<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'e-Advokasi') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">
    @php
        $headerUser = auth()->user();
        $headerUnreadNotifications = $headerUser->notificationsFeed()->where('is_read', false)->count();
        $headerRecentNotifications = $headerUser->notificationsFeed()->latest()->limit(5)->get();
    @endphp
    <div class="min-h-screen lg:grid lg:grid-cols-[230px_minmax(0,1fr)]">
        @include('layouts.navigation')

        <div class="flex min-w-0 flex-col min-h-screen">
            <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/90 backdrop-blur-md">
                <div class="flex items-center justify-between px-4 py-2 lg:px-5">
                    <div class="min-w-0">
                        @isset($header)
                            {{ $header }}
                        @else
                            <h1 class="text-base font-bold text-slate-900">e-Advokasi</h1>
                        @endisset
                    </div>

                    <div class="flex items-center gap-2">
                        <div x-data="{ open: false }" class="relative">
                            <button type="button" @click="open = ! open" class="notification-bell">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                    <path fill-rule="evenodd" d="M10 2a6 6 0 0 0-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 0 0 .515 1.076 32.091 32.091 0 0 0 3.256.508 3.5 3.5 0 0 0 6.972 0 32.085 32.085 0 0 0 3.256-.508.75.75 0 0 0 .515-1.076A11.448 11.448 0 0 1 16 8a6 6 0 0 0-6-6ZM8.05 14.943a33.54 33.54 0 0 0 3.9 0 2 2 0 0 1-3.9 0Z" clip-rule="evenodd" />
                                </svg>
                                @if ($headerUnreadNotifications > 0)
                                    <span class="notification-count">{{ $headerUnreadNotifications }}</span>
                                @endif
                            </button>

                            <div x-cloak x-show="open" @click.outside="open = false"
                                x-transition:enter="transition ease-out duration-150"
                                x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-100"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="notification-dropdown">
                                <div class="flex items-center justify-between border-b border-slate-100 bg-blue-50/80 px-3.5 py-2.5">
                                    <span class="text-xs font-bold text-blue-900">Notifikasi</span>
                                    <a href="{{ route('notifications.index') }}" class="text-[10px] font-semibold text-blue-600 hover:text-blue-800">Lihat semua &rarr;</a>
                                </div>
                                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                                    @forelse ($headerRecentNotifications as $notification)
                                        <a href="{{ isset($notification->data_json['report_id']) ? route('reports.show', $notification->data_json['report_id']) : route('notifications.index') }}" class="block px-3.5 py-2.5 transition hover:bg-blue-50/60">
                                            <div class="text-xs font-semibold text-slate-800">{{ $notification->title }}</div>
                                            <div class="mt-0.5 text-[11px] text-slate-500 line-clamp-2">{{ $notification->body }}</div>
                                            <div class="mt-1 text-[10px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</div>
                                        </a>
                                    @empty
                                        <div class="px-3.5 py-6 text-center text-xs text-slate-400">Belum ada notifikasi.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 px-4 py-4 lg:px-5 lg:py-5">
                @if (session('status'))
                    <div class="mb-3 flex items-center gap-2.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs text-blue-800">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 text-blue-500 shrink-0">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                        </svg>
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-3 flex items-start gap-2.5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2 text-xs text-rose-700">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 text-rose-500 shrink-0 mt-0.5">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-8-5a.75.75 0 0 1 .75.75v4.5a.75.75 0 0 1-1.5 0v-4.5A.75.75 0 0 1 10 5Zm0 10a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" clip-rule="evenodd" />
                        </svg>
                        <ul class="space-y-0.5">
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
