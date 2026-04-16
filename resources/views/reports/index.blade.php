<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-950">Laporan</h1>
                <p class="mt-1 text-sm text-slate-500">Daftar laporan advokasi dengan tampilan tabel ala admin CRUD.</p>
            </div>
            <a href="{{ route('reports.create') }}" class="button button-primary">Buat Laporan</a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="panel">
            <form method="GET" class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
                <div>
                    <label class="form-label">Cari Judul</label>
                    <input type="text" name="q" value="{{ $filters['q'] ?? '' }}" class="form-input" placeholder="Cari laporan..." />
                </div>
                <div>
                    <label class="form-label">Status</label>
                    <select name="status" class="form-input">
                        <option value="">Semua status</option>
                        @foreach (['baru', 'diproses', 'selesai', 'ditolak'] as $status)
                            <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Assignment</label>
                    <select name="assignment" class="form-input">
                        <option value="">Semua</option>
                        <option value="assigned" @selected(($filters['assignment'] ?? '') === 'assigned')>Sudah di-assign</option>
                        <option value="unassigned" @selected(($filters['assignment'] ?? '') === 'unassigned')>Belum di-assign</option>
                    </select>
                </div>
                <div class="flex items-end gap-3">
                    <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-3 text-sm text-slate-600">
                        <input type="checkbox" name="anonymous_only" value="1" @checked(! empty($filters['anonymous_only'])) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                        Anonim saja
                    </label>
                    <button type="submit" class="button button-primary">Filter</button>
                </div>
            </form>
        </section>

        <section class="panel overflow-hidden">
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No. Laporan</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Pelapor</th>
                            <th>Anonim</th>
                            <th>PIC Aktif</th>
                            <th>Balasan</th>
                            <th>Update Terakhir</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr>
                                <td class="font-semibold text-slate-800">{{ $report->report_number }}</td>
                                <td>{{ $report->title }}</td>
                                <td><x-status-badge :status="$report->status" /></td>
                                <td>{{ $report->is_anonymous && auth()->id() !== $report->creator_user_id ? 'Anonim' : $report->creator->name }}</td>
                                <td>{{ $report->is_anonymous ? 'Ya' : 'Tidak' }}</td>
                                <td>{{ $report->currentPic?->name ?? 'Belum di-assign' }}</td>
                                <td>{{ $report->messages->count() }}</td>
                                <td>{{ $report->updated_at->format('d M Y H:i') }}</td>
                                <td><a href="{{ route('reports.show', $report) }}" class="button button-secondary">Lihat</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="empty-cell">Belum ada laporan yang bisa ditampilkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $reports->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
