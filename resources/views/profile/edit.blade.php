<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-base font-bold text-slate-900">Profil</h1>
            <p class="text-[11px] text-slate-500">Kelola informasi akun dan keamanan.</p>
        </div>
    </x-slot>

    <div class="grid gap-4 xl:grid-cols-[280px_minmax(0,1fr)]">
        {{-- Profile card --}}
        <div class="panel flex flex-col items-center text-center py-5">
            <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-blue-700 text-xl font-bold text-white shadow-lg shadow-blue-600/25">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>
            <h3 class="mt-3 text-sm font-bold text-slate-900">{{ $user->name }}</h3>
            <p class="mt-0.5 text-[11px] text-slate-400 font-mono">{{ $user->nim }}</p>
            <div class="mt-2 flex flex-wrap justify-center gap-1">
                @foreach ($user->availableRoleCodes() as $code)
                    <span class="rounded-md bg-blue-100 px-2 py-0.5 text-[9px] font-bold uppercase text-blue-700">{{ $code }}</span>
                @endforeach
            </div>
            <div class="mt-3 w-full border-t border-slate-100 pt-3">
                <dl class="space-y-1.5 text-left text-xs">
                    <div class="flex justify-between gap-2 px-1">
                        <dt class="text-slate-400">ID Akun</dt>
                        <dd class="font-mono font-medium text-slate-700">{{ $user->email }}</dd>
                    </div>
                    <div class="flex justify-between gap-2 px-1">
                        <dt class="text-slate-400">Status</dt>
                        <dd>
                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold {{ $user->is_active ? 'text-emerald-600' : 'text-slate-400' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $user->is_active ? 'bg-emerald-500' : 'bg-slate-300' }}"></span>
                                {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        {{-- Forms --}}
        <div class="space-y-4">
            <div class="panel">
                @include('profile.partials.update-profile-information-form')
            </div>

            <div class="panel">
                @include('profile.partials.update-password-form')
            </div>

            <div class="panel border-rose-100">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
