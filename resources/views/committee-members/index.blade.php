<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-base font-bold text-slate-900">Pengurus Komisi</h1>
            <p class="text-[11px] text-slate-500">Kelola anggota komisi advokasi. Hanya pengurus aktif yang bisa menerima penugasan.</p>
        </div>
    </x-slot>

    <div class="space-y-3">
        {{-- Tambah Pengurus dengan Search --}}
        <section class="panel"
            x-data="{
                query: '',
                results: [],
                selected: null,
                loading: false,
                open: false,
                debounceTimer: null,

                search() {
                    clearTimeout(this.debounceTimer);
                    if (this.query.length < 2) { this.results = []; this.open = false; return; }
                    this.debounceTimer = setTimeout(async () => {
                        this.loading = true;
                        try {
                            const res = await fetch(`{{ route('committee-members.search-user') }}?q=${encodeURIComponent(this.query)}`);
                            this.results = await res.json();
                            this.open = this.results.length > 0;
                        } catch (e) { this.results = []; }
                        this.loading = false;
                    }, 300);
                },

                pick(user) {
                    this.selected = user;
                    this.query = user.nim + ' — ' + user.name;
                    this.open = false;
                },

                clear() {
                    this.selected = null;
                    this.query = '';
                    this.results = [];
                }
            }"
        >
            <div class="panel-header mb-2">
                <div>
                    <h2 class="panel-title">Tambah Pengurus</h2>
                    <p class="panel-subtitle">Cari mahasiswa berdasarkan NIM atau nama untuk ditambahkan sebagai PIC.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('committee-members.store') }}" class="flex flex-wrap items-end gap-3">
                @csrf
                <input type="hidden" name="member_type" value="pic">
                <input type="hidden" name="user_id" :value="selected?.id ?? ''">

                <div class="relative flex-1 min-w-[240px]">
                    <label class="form-label">Cari Mahasiswa</label>
                    <div class="relative">
                        <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                <path fill-rule="evenodd" d="M9 3.5a5.5 5.5 0 1 0 0 11 5.5 5.5 0 0 0 0-11ZM2 9a7 7 0 1 1 12.452 4.391l3.328 3.329a.75.75 0 1 1-1.06 1.06l-3.329-3.328A7 7 0 0 1 2 9Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input
                            type="text"
                            class="form-input pl-9 pr-8"
                            placeholder="Ketik NIM atau nama..."
                            x-model="query"
                            @input="search()"
                            @focus="if (results.length) open = true"
                            @click.outside="open = false"
                            autocomplete="off"
                        >
                        <button
                            type="button"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600"
                            x-show="query.length > 0"
                            @click="clear()"
                            tabindex="-1"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                                <path d="M6.28 5.22a.75.75 0 0 0-1.06 1.06L8.94 10l-3.72 3.72a.75.75 0 1 0 1.06 1.06L10 11.06l3.72 3.72a.75.75 0 1 0 1.06-1.06L11.06 10l3.72-3.72a.75.75 0 0 0-1.06-1.06L10 8.94 6.28 5.22Z" />
                            </svg>
                        </button>
                    </div>

                    {{-- Dropdown results --}}
                    <div
                        x-show="open"
                        x-cloak
                        x-transition
                        class="absolute z-20 mt-1 w-full rounded-lg border border-slate-200 bg-white py-1 shadow-xl max-h-52 overflow-y-auto"
                    >
                        <template x-for="user in results" :key="user.id">
                            <button
                                type="button"
                                class="flex w-full items-center gap-3 px-3 py-2 text-left transition hover:bg-blue-50"
                                @click="pick(user)"
                            >
                                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-slate-100 text-[10px] font-bold text-slate-600" x-text="user.name.substring(0,2).toUpperCase()"></div>
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs font-semibold text-slate-800 truncate" x-text="user.name"></div>
                                    <div class="text-[10px] text-slate-400" x-text="user.nim + ' · ID: ' + user.email"></div>
                                </div>
                            </button>
                        </template>
                    </div>

                    {{-- Loading indicator --}}
                    <div x-show="loading" class="absolute z-20 mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-3 shadow-xl text-center">
                        <div class="text-xs text-slate-400">Mencari...</div>
                    </div>

                    {{-- No results --}}
                    <div x-show="!loading && query.length >= 2 && results.length === 0 && !selected" x-cloak class="absolute z-20 mt-1 w-full rounded-lg border border-slate-200 bg-white px-3 py-3 shadow-xl text-center">
                        <div class="text-xs text-slate-400">Tidak ditemukan mahasiswa dengan kata kunci tersebut.</div>
                    </div>
                </div>

                {{-- Selected user preview --}}
                <div x-show="selected" x-cloak class="flex items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2">
                    <div class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-blue-100 text-[9px] font-bold text-blue-700" x-text="selected?.name?.substring(0,2).toUpperCase()"></div>
                    <div class="text-xs font-medium text-blue-800 whitespace-nowrap" x-text="selected?.name"></div>
                    <span class="rounded bg-blue-100 px-1.5 py-0.5 text-[9px] font-bold text-blue-600">PIC</span>
                </div>

                <button
                    type="submit"
                    class="button button-primary"
                    :disabled="!selected"
                    :class="{ 'opacity-50 cursor-not-allowed': !selected }"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="mr-1.5 h-3.5 w-3.5">
                        <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                    </svg>
                    Tambahkan
                </button>
            </form>
        </section>

        {{-- Tabel pengurus --}}
        <section class="panel overflow-hidden !p-0">
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Laporan Aktif</th>
                            <th>Ditambahkan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $member)
                            @php
                                $activeCases = (int) ($activeCounts[$member->user_id] ?? 0);
                                $isSelf = $member->user_id === auth()->id();
                                $isChairSelf = $isSelf && $member->member_type === 'chair';
                                $canDeactivate = $member->is_active
                                    && !$isChairSelf
                                    && !($member->member_type === 'pic' && $activeCases > 0);
                            @endphp
                            <tr>
                                <td>
                                    <div class="flex items-center gap-2">
                                        <span class="font-semibold text-slate-800">{{ $member->user->name }}</span>
                                        @if ($isSelf)
                                            <span class="rounded bg-blue-50 px-1.5 py-0.5 text-[9px] font-bold text-blue-500">ANDA</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="font-mono text-[10px] text-slate-500">{{ $member->user->nim }}</td>
                                <td>
                                    <span class="inline-flex rounded px-2 py-0.5 text-[10px] font-bold {{ $member->member_type === 'chair' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ strtoupper($member->member_type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="inline-flex items-center gap-1 rounded px-2 py-0.5 text-[10px] font-semibold {{ $member->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        <span class="h-1 w-1 rounded-full {{ $member->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($activeCases > 0)
                                        <span class="inline-flex rounded bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700">{{ $activeCases }} kasus</span>
                                    @else
                                        <span class="text-slate-400">—</span>
                                    @endif
                                </td>
                                <td class="text-slate-400">{{ $member->created_at->format('d M Y') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('committee-members.update', $member) }}" class="flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_active" value="{{ $member->is_active ? 0 : 1 }}">

                                        @if ($member->is_active)
                                            <button
                                                type="submit"
                                                class="button button-secondary"
                                                @disabled(!$canDeactivate)
                                                @if (!$canDeactivate)
                                                    title="{{ $isChairSelf ? 'Anda tidak dapat menonaktifkan diri sendiri' : 'Masih menangani laporan aktif' }}"
                                                @endif
                                            >
                                                Nonaktifkan
                                            </button>
                                        @else
                                            <button type="submit" class="button button-primary">
                                                Aktifkan
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-cell">Belum ada pengurus komisi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($members->hasPages())
                <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-2.5">
                    {{ $members->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
