@php
    $user = auth()->user();
    $isChair = $user->isChair();
    $isSuperadmin = $user->isSuperadmin();
    $unreadNotifications = $user->notificationsFeed()->where('is_read', false)->count();
@endphp

<nav x-data="{ open: false }" class="bg-blue-950 text-white flex flex-col">
    <div class="flex items-center justify-between px-5 py-5 lg:block">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500 text-sm font-bold text-white shadow-lg shadow-blue-900/50">
                EA
            </div>
            <div class="min-w-0">
                <div class="text-base font-bold text-white leading-tight">e-Advokasi</div>
                <div class="text-[11px] text-blue-300 leading-tight mt-0.5 truncate">Divisi Advokasi</div>
            </div>
        </a>

        <button @click="open = ! open" class="rounded-lg border border-blue-800 bg-blue-900/60 px-3 py-2 text-sm text-blue-200 lg:hidden">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-5 w-5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
    </div>

    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden flex-1 flex flex-col px-4 pb-5 lg:flex lg:px-4">
        <div class="mb-1 rounded-xl border border-blue-800/60 bg-blue-900/40 px-4 py-3">
            <div class="flex items-center gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <div class="text-sm font-semibold text-white truncate">{{ $user->name }}</div>
                    <div class="mt-0.5 text-xs text-blue-300 truncate">{{ $user->email }}</div>
                </div>
            </div>
            <div class="mt-3 flex flex-wrap gap-1">
                @foreach ($user->availableRoleCodes() as $code)
                    <span class="inline-flex rounded-full bg-blue-500/20 border border-blue-500/30 px-2.5 py-0.5 text-[11px] font-semibold text-blue-200">
                        {{ strtoupper($code) }}
                    </span>
                @endforeach
            </div>
        </div>

        <div class="mt-4 space-y-1 flex-1">
            <div class="mb-2 px-2 text-[10px] font-bold uppercase tracking-[0.2em] text-blue-500">Menu</div>

            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'nav-item-active' : '' }}">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 opacity-70">
                        <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 0 1 1.414 0l7 7A1 1 0 0 1 17 11h-1v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-6H3a1 1 0 0 1-.707-1.707l7-7Z" clip-rule="evenodd" />
                    </svg>
                    Dashboard
                </div>
            </a>

            <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'nav-item-active' : '' }}">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 opacity-70">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 0 1 2-2h4.586A2 2 0 0 1 12 2.586L15.414 6A2 2 0 0 1 16 7.414V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4Zm2 6a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 6 10Zm.75 2.75a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5h-6.5Z" clip-rule="evenodd" />
                    </svg>
                    Laporan
                </div>
            </a>

            @if ($isChair)
                <a href="{{ route('committee-members.index') }}" class="nav-item {{ request()->routeIs('committee-members.*') ? 'nav-item-active' : '' }}">
                    <div class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 opacity-70">
                            <path d="M7 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM14.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM14.5 16h-.106c.07-.297.088-.611.048-.933a7.47 7.47 0 0 0-1.588-3.755 4.502 4.502 0 0 1 5.874 2.636.818.818 0 0 1-.36.98A7.465 7.465 0 0 1 14.5 16Z" />
                        </svg>
                        Pengurus Komisi
                    </div>
                </a>
            @endif

            @if ($isSuperadmin)
                <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'nav-item-active' : '' }}">
                    <div class="flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 opacity-70">
                            <path d="M10 2a1.75 1.75 0 0 0-1.75 1.75v.443a6.98 6.98 0 0 0-1.89.783l-.314-.314a1.75 1.75 0 0 0-2.475 2.475l.314.314a6.98 6.98 0 0 0-.783 1.89H2.75a1.75 1.75 0 0 0 0 3.5h.443a6.98 6.98 0 0 0 .783 1.89l-.314.314a1.75 1.75 0 1 0 2.475 2.475l.314-.314a6.98 6.98 0 0 0 1.89.783v.443a1.75 1.75 0 0 0 3.5 0v-.443a6.98 6.98 0 0 0 1.89-.783l.314.314a1.75 1.75 0 0 0 2.475-2.475l-.314-.314a6.98 6.98 0 0 0 .783-1.89h.443a1.75 1.75 0 0 0 0-3.5h-.443a6.98 6.98 0 0 0-.783-1.89l.314-.314a1.75 1.75 0 0 0-2.475-2.475l-.314.314a6.98 6.98 0 0 0-1.89-.783V3.75A1.75 1.75 0 0 0 10 2Zm0 5.25a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5Z" />
                        </svg>
                        CRUD User
                    </div>
                </a>
            @endif

            <a href="{{ route('notifications.index') }}" class="nav-item {{ request()->routeIs('notifications.*') ? 'nav-item-active' : '' }}">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 opacity-70">
                        <path fill-rule="evenodd" d="M10 2a6 6 0 0 0-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 0 0 .515 1.076 32.091 32.091 0 0 0 3.256.508 3.5 3.5 0 0 0 6.972 0 32.085 32.085 0 0 0 3.256-.508.75.75 0 0 0 .515-1.076A11.448 11.448 0 0 1 16 8a6 6 0 0 0-6-6ZM8.05 14.943a33.54 33.54 0 0 0 3.9 0 2 2 0 0 1-3.9 0Z" clip-rule="evenodd" />
                    </svg>
                    Notifikasi
                </div>
                @if ($unreadNotifications > 0)
                    <span class="rounded-full bg-rose-500 px-2 py-0.5 text-[11px] font-bold text-white">{{ $unreadNotifications }}</span>
                @endif
            </a>

            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'nav-item-active' : '' }}">
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 opacity-70">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-5.5-2.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0ZM10 12a5.99 5.99 0 0 0-4.793 2.39A6.483 6.483 0 0 0 10 16.5a6.483 6.483 0 0 0 4.793-2.11A5.99 5.99 0 0 0 10 12Z" clip-rule="evenodd" />
                    </svg>
                    Profil
                </div>
            </a>
        </div>

        <div class="mt-6 border-t border-blue-800/60 pt-4">
            <div class="mb-3 px-2 text-[10px] font-bold uppercase tracking-[0.2em] text-blue-600">Institusi</div>
            <div class="rounded-xl border border-blue-800/40 bg-blue-900/30 px-3 py-3">
                <div class="text-[11px] font-bold text-blue-200 leading-snug">Badan Perwakilan Mahasiswa Fakultas Teknologi Informasi</div>
                <div class="mt-1 text-[10px] text-blue-400">Divisi Advokasi</div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="nav-item w-full justify-center border border-blue-800/60 bg-blue-900/30 text-blue-200 hover:bg-rose-600/20 hover:text-rose-200 hover:border-rose-600/30">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 mr-2 opacity-70">
                        <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 0 1 5.25 2h5.5A2.25 2.25 0 0 1 13 4.25v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 0 0 .75-.75v-2a.75.75 0 0 1 1.5 0v2A2.25 2.25 0 0 1 10.75 18h-5.5A2.25 2.25 0 0 1 3 15.75V4.25Z" clip-rule="evenodd" />
                        <path fill-rule="evenodd" d="M19 10a.75.75 0 0 0-.75-.75H8.704l1.048-.943a.75.75 0 1 0-1.004-1.114l-2.5 2.25a.75.75 0 0 0 0 1.114l2.5 2.25a.75.75 0 1 0 1.004-1.114l-1.048-.943h9.546A.75.75 0 0 0 19 10Z" clip-rule="evenodd" />
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>
