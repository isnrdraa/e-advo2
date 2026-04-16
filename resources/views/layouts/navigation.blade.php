@php
    $user = auth()->user();
    $isChair = $user->isChair();
    $unreadNotifications = $user->notificationsFeed()->where('is_read', false)->count();
@endphp

<nav x-data="{ open: false }" class="border-r border-slate-200 bg-slate-950 text-slate-100">
    <div class="flex items-center justify-between px-6 py-5 lg:block">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-500/20 text-lg font-semibold text-emerald-300">
                EA
            </div>
            <div>
                <div class="text-base font-semibold">E-Advokasi</div>
                <div class="text-xs text-slate-400">BPM Fakultas</div>
            </div>
        </a>

        <button @click="open = ! open" class="rounded-lg border border-slate-800 px-3 py-2 text-sm text-slate-300 lg:hidden">
            Menu
        </button>
    </div>

    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden px-4 pb-6 lg:block lg:px-5">
        <div class="mb-6 rounded-2xl border border-slate-800 bg-slate-900/70 px-4 py-4">
            <div class="text-sm font-medium">{{ $user->name }}</div>
            <div class="mt-1 text-xs text-slate-400">{{ $user->email }}</div>
            <div class="mt-3 inline-flex rounded-full bg-slate-800 px-3 py-1 text-xs text-slate-300">
                {{ $user->availableRoleCodes()->map(fn ($code) => strtoupper($code))->implode(' / ') }}
            </div>
        </div>

        <div class="space-y-2">
            <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'nav-item-active' : '' }}">Dashboard</a>
            <a href="{{ route('reports.index') }}" class="nav-item {{ request()->routeIs('reports.*') ? 'nav-item-active' : '' }}">Laporan</a>
            @if ($isChair)
                <a href="{{ route('committee-members.index') }}" class="nav-item {{ request()->routeIs('committee-members.*') ? 'nav-item-active' : '' }}">Pengurus Komisi</a>
            @endif
            <a href="{{ route('notifications.index') }}" class="nav-item {{ request()->routeIs('notifications.*') ? 'nav-item-active' : '' }}">
                Notifikasi
                @if ($unreadNotifications > 0)
                    <span class="rounded-full bg-rose-500 px-2 py-0.5 text-[11px] font-semibold text-white">{{ $unreadNotifications }}</span>
                @endif
            </a>
            <a href="{{ route('profile.edit') }}" class="nav-item {{ request()->routeIs('profile.*') ? 'nav-item-active' : '' }}">Profil</a>
        </div>

        <div class="mt-8 border-t border-slate-800 pt-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-item w-full justify-center border border-slate-800 bg-slate-900/80 text-slate-200">
                    Log Out
                </button>
            </form>
        </div>
    </div>
</nav>
