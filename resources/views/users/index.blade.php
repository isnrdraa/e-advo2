<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">CRUD User</h1>
            <p class="mt-1 text-sm text-slate-500">Superadmin dapat mengelola semua user, termasuk menunjuk dan menurunkan ketua.</p>
        </div>
    </x-slot>

    <div class="space-y-5">
        <section class="panel">
            <div class="panel-header">
                <div>
                    <h2 class="panel-title">Tambah User</h2>
                    <p class="panel-subtitle">Semua akun memakai ID login numerik.</p>
                </div>
            </div>
            <form method="POST" action="{{ route('users.store') }}" class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
                @csrf
                <div>
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-input" required />
                </div>
                <div>
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-input" required />
                </div>
                <div>
                    <label class="form-label">ID Akun</label>
                    <input type="text" name="email" class="form-input" inputmode="numeric" placeholder="672022708" required />
                </div>
                <div>
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-input" required />
                </div>
                <div>
                    <label class="form-label">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-input" required />
                </div>
                <div class="md:col-span-2 xl:col-span-5 flex items-center justify-between gap-4">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        User aktif
                    </label>
                    <button type="submit" class="button button-primary">Simpan User</button>
                </div>
            </form>
        </section>

        <section class="panel">
            <form method="GET" class="grid gap-4 md:grid-cols-[minmax(0,1fr)_auto]">
                <div>
                    <label class="form-label">Cari user</label>
                    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-input" placeholder="Cari nama, NIM, atau ID akun" />
                </div>
                <div class="flex items-end">
                    <button type="submit" class="button button-secondary">Filter</button>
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
                            <th>ID Akun</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Ketua Aktif</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $managedUser)
                            @php
                                $isChair = $managedUser->committeeMemberships->contains(fn ($membership) => $membership->member_type === 'chair' && $membership->is_active);
                            @endphp
                            <tr>
                                <td class="font-semibold text-slate-800">{{ $managedUser->name }}</td>
                                <td class="font-mono text-xs text-slate-500">{{ $managedUser->nim }}</td>
                                <td class="font-mono text-xs text-slate-500">{{ $managedUser->email }}</td>
                                <td>
                                    <div class="flex flex-wrap gap-1">
                                        @foreach ($managedUser->roles as $role)
                                            <span class="inline-flex rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-semibold text-slate-700">{{ strtoupper($role->code) }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td>
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $managedUser->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $managedUser->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    @if ($isChair)
                                        <span class="inline-flex rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">Ya</span>
                                    @else
                                        <span class="text-slate-400 text-xs">Tidak</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="flex flex-wrap gap-2">
                                        <details class="group">
                                            <summary class="button button-secondary cursor-pointer list-none text-xs py-1.5 px-3">Edit</summary>
                                            <div class="mt-3 w-[360px] rounded-2xl border border-slate-200 bg-white p-4 shadow-xl">
                                                <form method="POST" action="{{ route('users.update', $managedUser) }}" class="space-y-3">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div>
                                                        <label class="form-label">NIM</label>
                                                        <input type="text" name="nim" value="{{ $managedUser->nim }}" class="form-input" required />
                                                    </div>
                                                    <div>
                                                        <label class="form-label">Nama</label>
                                                        <input type="text" name="name" value="{{ $managedUser->name }}" class="form-input" required />
                                                    </div>
                                                    <div>
                                                        <label class="form-label">ID Akun</label>
                                                        <input type="text" name="email" value="{{ $managedUser->email }}" class="form-input" required inputmode="numeric" />
                                                    </div>
                                                    <div>
                                                        <label class="form-label">Password Baru</label>
                                                        <input type="password" name="password" class="form-input" placeholder="Kosongkan jika tidak diganti" />
                                                    </div>
                                                    <div>
                                                        <label class="form-label">Konfirmasi Password Baru</label>
                                                        <input type="password" name="password_confirmation" class="form-input" />
                                                    </div>
                                                    <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                                                        <input type="hidden" name="is_active" value="0">
                                                        <input type="checkbox" name="is_active" value="1" @checked($managedUser->is_active) class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                                        User aktif
                                                    </label>
                                                    <button type="submit" class="button button-primary w-full">Simpan Perubahan</button>
                                                </form>
                                            </div>
                                        </details>

                                        @if ($isChair)
                                            <form method="POST" action="{{ route('users.demote-chair', $managedUser) }}">
                                                @csrf
                                                <button type="submit" class="button button-secondary text-xs py-1.5 px-3">Demote Ketua</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('users.promote-chair', $managedUser) }}">
                                                @csrf
                                                <button type="submit" class="button button-primary text-xs py-1.5 px-3">Jadikan Ketua</button>
                                            </form>
                                        @endif

                                        @if (! $managedUser->isSuperadmin())
                                            <form method="POST" action="{{ route('users.destroy', $managedUser) }}" onsubmit="return confirm('Hapus user ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="button button-danger text-xs py-1.5 px-3">Hapus</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="empty-cell">Belum ada user.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages())
                <div class="border-t border-slate-100 bg-slate-50/50 px-6 py-4">
                    {{ $users->links() }}
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
