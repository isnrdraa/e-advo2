<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-semibold text-slate-950">Dashboard</h1>
            <p class="mt-1 text-sm text-slate-500">Ringkasan laporan advokasi dan aktivitas terbaru.</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-5">
            <div class="stat-card">
                <div class="stat-label">Total Laporan</div>
                <div class="stat-value">{{ $stats['total_reports'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Masih Terbuka</div>
                <div class="stat-value">{{ $stats['open_reports'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Selesai / Ditolak</div>
                <div class="stat-value">{{ $stats['closed_reports'] }}</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Notifikasi Belum Dibaca</div>
                <div class="stat-value">{{ $stats['unread_notifications'] }}</div>
            </div>
            @if (! is_null($stats['active_committee_members']))
                <div class="stat-card">
                    <div class="stat-label">Pengurus Aktif</div>
                    <div class="stat-value">{{ $stats['active_committee_members'] }}</div>
                </div>
            @endif
        </section>

        <section class="grid gap-6 xl:grid-cols-[minmax(0,1.6fr)_minmax(320px,1fr)]">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Laporan Terbaru</h2>
                        <p class="panel-subtitle">Daftar laporan yang terakhir berubah.</p>
                    </div>
                    <a href="{{ route('reports.index') }}" class="button button-secondary">Lihat semua</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No. Laporan</th>
                                <th>Judul</th>
                                <th>Status</th>
                                <th>PIC</th>
                                <th>Update</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentReports as $report)
                                <tr>
                                    <td><a href="{{ route('reports.show', $report) }}" class="table-link">{{ $report->report_number }}</a></td>
                                    <td>{{ $report->title }}</td>
                                    <td><x-status-badge :status="$report->status" /></td>
                                    <td>{{ $report->currentPic?->name ?? 'Belum di-assign' }}</td>
                                    <td>{{ $report->updated_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty-cell">Belum ada laporan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Notifikasi Terbaru</h2>
                        <p class="panel-subtitle">Ringkasan aktivitas yang memerlukan perhatian.</p>
                    </div>
                </div>

                <div class="space-y-3">
                    @forelse ($recentNotifications as $notification)
                        <a href="{{ isset($notification->data_json['report_id']) ? route('reports.show', $notification->data_json['report_id']) : route('notifications.index') }}" class="block rounded-2xl border border-slate-200 px-4 py-4 transition hover:border-emerald-200 hover:bg-emerald-50">
                            <div class="text-sm font-semibold text-slate-900">{{ $notification->title }}</div>
                            <div class="mt-1 text-sm text-slate-600">{{ $notification->body }}</div>
                            <div class="mt-2 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</div>
                        </a>
                    @empty
                        <div class="rounded-2xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">
                            Belum ada notifikasi.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
