@php
    $user = auth()->user();
    $isChair = $user->isChair();
    $isSuperadmin = $user->isSuperadmin();
    $unreadNotifications = $user->notificationsFeed()->where('is_read', false)->count();
@endphp

<nav x-data="{ open: false }" class="bg-blue-950 text-white lg:sticky lg:top-0 lg:h-screen lg:flex lg:flex-col">
    {{-- Mobile header --}}
    <div class="flex items-center justify-between px-4 py-3 lg:px-4 lg:py-4">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-500 text-[10px] font-bold text-white shadow-md shadow-blue-900/40">EA</div>
            <div>
                <div class="text-sm font-bold text-white leading-none">e-Advokasi</div>
                <div class="text-[9px] text-blue-400 mt-0.5">Divisi Advokasi</div>
            </div>
        </a>
        <button @click="open = ! open" class="rounded-md border border-blue-800 p-1.5 text-blue-300 lg:hidden">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-4 w-4">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>
    </div>

    {{-- Sidebar content --}}
    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden flex-1 flex flex-col px-3 pb-3 lg:flex lg:px-3 lg:overflow-y-auto">
        <div class="space-y-0.5 flex-1">
            <div class="mb-1.5 mt-1 px-2 text-[9px] font-bold uppercase tracking-[0.2em] text-blue-500">Menu</div>

            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'nav-item-active' : '' }}">
                <div class="flex items-center gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 opacity-60">
                        <path fill-rule="evenodd" d="M9.293 2.293a1 1 0 0 1 1.414 0l7 7A1 1 0 0 1 17 11h-1v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-3a1 1 0 0 0-1-1H9a1 1 0 0 0-1 1v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-6H3a1 1 0 0 1-.707-1.707l7-7Z" clip-rule="evenodd" />
                    </svg>
                    Dashboard
                </div>
            </a>

            <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'nav-item-active' : '' }}">
                <div class="flex items-center gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 opacity-60">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 0 1 2-2h4.586A2 2 0 0 1 12 2.586L15.414 6A2 2 0 0 1 16 7.414V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4Zm2 6a.75.75 0 0 1 .75-.75h6.5a.75.75 0 0 1 0 1.5h-6.5A.75.75 0 0 1 6 10Zm.75 2.75a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5h-6.5Z" clip-rule="evenodd" />
                    </svg>
                    Laporan
                </div>
            </a>

            @if ($isChair)
                <a href="{{ route('committee-members.index') }}" class="nav-item {{ request()->routeIs('committee-members.*') ? 'nav-item-active' : '' }}">
                    <div class="flex items-center gap-2.5">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 opacity-60">
                            <path d="M7 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM14.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM14.5 16h-.106c.07-.297.088-.611.048-.933a7.47 7.47 0 0 0-1.588-3.755 4.502 4.502 0 0 1 5.874 2.636.818.818 0 0 1-.36.98A7.465 7.465 0 0 1 14.5 16Z" />
                        </svg>
                        Pengurus
                    </div>
                </a>
            @endif

            @if ($isSuperadmin)
                <a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'nav-item-active' : '' }}">
                    <div class="flex items-center gap-2.5">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 opacity-60">
                            <path d="M10 2a1.75 1.75 0 0 0-1.75 1.75v.443a6.98 6.98 0 0 0-1.89.783l-.314-.314a1.75 1.75 0 0 0-2.475 2.475l.314.314a6.98 6.98 0 0 0-.783 1.89H2.75a1.75 1.75 0 0 0 0 3.5h.443a6.98 6.98 0 0 0 .783 1.89l-.314.314a1.75 1.75 0 1 0 2.475 2.475l.314-.314a6.98 6.98 0 0 0 1.89.783v.443a1.75 1.75 0 0 0 3.5 0v-.443a6.98 6.98 0 0 0 1.89-.783l.314.314a1.75 1.75 0 0 0 2.475-2.475l-.314-.314a6.98 6.98 0 0 0 .783-1.89h.443a1.75 1.75 0 0 0 0-3.5h-.443a6.98 6.98 0 0 0-.783-1.89l.314-.314a1.75 1.75 0 0 0-2.475-2.475l-.314.314a6.98 6.98 0 0 0-1.89-.783V3.75A1.75 1.75 0 0 0 10 2Zm0 5.25a2.75 2.75 0 1 1 0 5.5 2.75 2.75 0 0 1 0-5.5Z" />
                        </svg>
                        Kelola User
                    </div>
                </a>
            @endif

            <a href="{{ route('notifications.index') }}" class="nav-item {{ request()->routeIs('notifications.*') ? 'nav-item-active' : '' }}">
                <div class="flex items-center gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 opacity-60">
                        <path fill-rule="evenodd" d="M10 2a6 6 0 0 0-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 0 0 .515 1.076 32.091 32.091 0 0 0 3.256.508 3.5 3.5 0 0 0 6.972 0 32.085 32.085 0 0 0 3.256-.508.75.75 0 0 0 .515-1.076A11.448 11.448 0 0 1 16 8a6 6 0 0 0-6-6ZM8.05 14.943a33.54 33.54 0 0 0 3.9 0 2 2 0 0 1-3.9 0Z" clip-rule="evenodd" />
                    </svg>
                    Notifikasi
                </div>
                @if ($unreadNotifications > 0)
                    <span class="rounded-full bg-rose-500 px-1.5 py-0.5 text-[10px] font-bold text-white leading-none">{{ $unreadNotifications }}</span>
                @endif
            </a>

            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'nav-item-active' : '' }}">
                <div class="flex items-center gap-2.5">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5 opacity-60">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-5.5-2.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0ZM10 12a5.99 5.99 0 0 0-4.793 2.39A6.483 6.483 0 0 0 10 16.5a6.483 6.483 0 0 0 4.793-2.11A5.99 5.99 0 0 0 10 12Z" clip-rule="evenodd" />
                    </svg>
                    Profil
                </div>
            </a>
        </div>

        {{-- Footer: user card + logout (always visible karena sticky) --}}
        <div class="mt-3 border-t border-blue-800/50 pt-3 space-y-2">
            <div class="flex items-center gap-2.5 rounded-lg bg-blue-900/40 px-3 py-2.5">
                <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 text-[10px] font-bold text-white shadow-sm">
                    {{ strtoupper(substr($user->name, 0, 2)) }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="text-xs font-semibold text-white truncate">{{ $user->name }}</div>
                    <div class="flex flex-wrap gap-1 mt-0.5">
                        @foreach ($user->availableRoleCodes() as $code)
                            <span class="rounded bg-blue-500/20 px-1 py-px text-[8px] font-bold uppercase text-blue-300">{{ $code }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-blue-800/50 bg-blue-900/30 px-3 py-2 text-[11px] font-medium text-blue-300 transition hover:bg-rose-500/15 hover:text-rose-300 hover:border-rose-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                        <path fill-rule="evenodd" d="M3 4.25A2.25 2.25 0 0 1 5.25 2h5.5A2.25 2.25 0 0 1 13 4.25v2a.75.75 0 0 1-1.5 0v-2a.75.75 0 0 0-.75-.75h-5.5a.75.75 0 0 0-.75.75v11.5c0 .414.336.75.75.75h5.5a.75.75 0 0 0 .75-.75v-2a.75.75 0 0 1 1.5 0v2A2.25 2.25 0 0 1 10.75 18h-5.5A2.25 2.25 0 0 1 3 15.75V4.25Z" clip-rule="evenodd" />
                        <path fill-rule="evenodd" d="M19 10a.75.75 0 0 0-.75-.75H8.704l1.048-.943a.75.75 0 1 0-1.004-1.114l-2.5 2.25a.75.75 0 0 0 0 1.114l2.5 2.25a.75.75 0 1 0 1.004-1.114l-1.048-.943h9.546A.75.75 0 0 0 19 10Z" clip-rule="evenodd" />
                    </svg>
                    Keluar
                </button>
            </form>
        </div>
    </div>
</nav>
