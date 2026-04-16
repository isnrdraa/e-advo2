<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Pengurus Komisi Advokasi</h1>
            <p class="mt-1 text-sm text-slate-500">Kelola anggota komisi. Hanya pengurus aktif bertipe PIC yang bisa menerima assignment laporan.</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Tambah Pengurus</h2>
                    <p class="panel-subtitle">Tambahkan mahasiswa ke komisi sebagai PIC aktif. Penunjukan ketua hanya lewat CRUD user oleh superadmin.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('committee-members.store') }}" class="grid gap-4 md:grid-cols-[minmax(0,1fr)_220px_auto]">
                @csrf
                <div>
                    <label class="form-label">Mahasiswa</label>
                    <select name="user_id" class="form-input" required>
                        <option value="">Pilih mahasiswa</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} — {{ $user->nim }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Tipe Pengurus</label>
                    <input type="hidden" name="member_type" value="pic">
                    <input type="text" value="PIC" class="form-input bg-slate-50" readonly>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="button button-primary w-full">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="mr-2 h-4 w-4">
                            <path d="M11 5a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM2.046 15.253c-.058.468.172.92.57 1.175A9.953 9.953 0 0 0 8 18c1.85 0 3.58-.507 5.044-1.386a.75.75 0 0 0 .47-.81l-.034-.22a2 2 0 0 0-1.96-1.684H7.64a2 2 0 0 0-1.961 1.684l-.034.22a.75.75 0 0 0 .398-.527ZM14.5 12a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Zm0 1.5a4.478 4.478 0 0 0-2.649.872.75.75 0 0 0 0 1.256A4.478 4.478 0 0 0 14.5 16.5a4.478 4.478 0 0 0 2.649-.872.75.75 0 0 0 0-1.256A4.478 4.478 0 0 0 14.5 13.5Z" />
                        </svg>
                        Tambahkan
                    </button>
                </div>
            </form>
        </section>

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
                            @php $activeCases = (int) ($activeCounts[$member->user_id] ?? 0); @endphp
                            <tr>
                                <td class="font-semibold text-slate-800">{{ $member->user->name }}</td>
                                <td class="font-mono text-xs text-slate-500">{{ $member->user->nim }}</td>
                                <td>
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $member->member_type === 'chair' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ strtoupper($member->member_type) }}
                                    </span>
                                </td>
                                <td>
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold {{ $member->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $member->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($activeCases > 0)
                                        <span class="inline-flex rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-semibold text-amber-700">{{ $activeCases }} kasus</span>
                                    @else
                                        <span class="text-slate-400 text-xs">—</span>
                                    @endif
                                </td>
                                <td class="text-xs text-slate-400">{{ $member->created_at->format('d M Y') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('committee-members.update', $member) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_active" value="{{ $member->is_active ? 0 : 1 }}">
                                        <button
                                            type="submit"
                                            class="button text-xs py-1.5 px-3 {{ $member->is_active ? 'button-secondary' : 'button-primary' }}"
                                            @disabled($member->is_active && $member->member_type === 'pic' && $activeCases > 0)
                                            title="{{ $member->is_active && $member->member_type === 'pic' && $activeCases > 0 ? 'Masih menangani laporan aktif' : '' }}"
                                        >
                                            {{ $member->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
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
                <div class="border-t border-slate-100 bg-slate-50/50 px-6 py-4">
                    {{ $members->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
