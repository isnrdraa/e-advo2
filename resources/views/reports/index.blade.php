<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-base font-bold text-slate-900">Laporan</h1>
            <p class="text-[11px] text-slate-500">Daftar seluruh laporan yang dapat Anda akses.</p>
        </div>
    </x-slot>

    <div class="space-y-3">
        <div class="flex justify-end">
            <a href="{{ route('reports.create') }}" class="button button-primary">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="mr-1.5 h-3.5 w-3.5">
                    <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                </svg>
                Buat Laporan
            </a>
        </div>

        <section class="panel">
            <form method="GET" class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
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
                <div class="flex items-end gap-2">
                    <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-xs text-slate-600 hover:border-blue-200 hover:bg-blue-50 transition">
                        <input type="checkbox" name="anonymous_only" value="1" @checked(! empty($filters['anonymous_only'])) class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                        Anonim saja
                    </label>
                    <button type="submit" class="button button-primary">Filter</button>
                </div>
            </form>
        </section>

        <section class="panel overflow-hidden !p-0">
            <div class="overflow-x-auto">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No. Laporan</th>
                            <th>Judul</th>
                            <th>Status</th>
                            <th>Pelapor</th>
                            <th>Anonim</th>
                            <th>PIC</th>
                            <th>Balasan</th>
                            <th>Update</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($reports as $report)
                            <tr>
                                <td class="font-bold text-slate-800">{{ $report->report_number }}</td>
                                <td class="max-w-[180px]">
                                    <div class="truncate font-medium text-slate-700">{{ $report->title }}</div>
                                </td>
                                <td><x-status-badge :status="$report->status" /></td>
                                <td>{{ $report->is_anonymous && auth()->id() !== $report->creator_user_id ? 'Anonim' : $report->creator->name }}</td>
                                <td>
                                    @if ($report->is_anonymous)
                                        <span class="inline-flex rounded bg-slate-100 px-1.5 py-0.5 text-[10px] font-semibold text-slate-600">Ya</span>
                                    @else
                                        <span class="text-slate-400">Tidak</span>
                                    @endif
                                </td>
                                <td>{{ $report->currentPic?->name ?? '—' }}</td>
                                <td>{{ $report->messages->count() }}</td>
                                <td class="whitespace-nowrap text-slate-400">{{ $report->updated_at->format('d M Y H:i') }}</td>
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
            <div class="border-t border-slate-100 bg-slate-50/50 px-4 py-2.5">
                {{ $reports->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
