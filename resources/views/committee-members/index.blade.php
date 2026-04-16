<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-semibold text-slate-950">Pengurus Komisi Advokasi</h1>
            <p class="mt-1 text-sm text-slate-500">CRUD anggota komisi. Hanya pengurus aktif bertipe PIC yang bisa menerima assignment laporan.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Tambah Pengurus</h2>
                    <p class="panel-subtitle">Tambahkan mahasiswa ke komisi sebagai ketua atau PIC.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('committee-members.store') }}" class="grid gap-4 md:grid-cols-[minmax(0,1fr)_220px_auto]">
                @csrf
                <div>
                    <label class="form-label">Mahasiswa</label>
                    <select name="user_id" class="form-input" required>
                        <option value="">Pilih mahasiswa</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} - {{ $user->nim }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Tipe Pengurus</label>
                    <select name="member_type" class="form-input" required>
                        <option value="pic">PIC</option>
                        <option value="chair">Ketua</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit" class="button button-primary w-full">Simpan</button>
                </div>
            </form>
        </section>

        <section class="panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>NIM</th>
                            <th>Role Komisi</th>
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
                                <td>{{ $member->user->nim }}</td>
                                <td>{{ strtoupper($member->member_type) }}</td>
                                <td>
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $member->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $member->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>{{ $activeCases }}</td>
                                <td>{{ $member->created_at->format('d M Y') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('committee-members.update', $member) }}" class="flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="is_active" value="{{ $member->is_active ? 0 : 1 }}">
                                        <button
                                            type="submit"
                                            class="button {{ $member->is_active ? 'button-secondary' : 'button-primary' }}"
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
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $members->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
