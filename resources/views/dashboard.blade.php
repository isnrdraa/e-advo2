<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-base font-bold text-slate-900">Dashboard</h1>
            <p class="text-[11px] text-slate-500">Ringkasan laporan dan aktivitas terbaru.</p>
        </div>
    </x-slot>

    @php $hasCommitteeCard = ! is_null($stats['active_committee_members']); @endphp

    <div class="space-y-4">
        {{-- Stat cards --}}
        <section class="grid gap-3 grid-cols-2 {{ $hasCommitteeCard ? 'xl:grid-cols-5' : 'xl:grid-cols-4' }}">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div class="stat-label">Total Laporan</div>
                    <div class="flex h-6 w-6 items-center justify-center rounded-md bg-blue-100 text-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                            <path fill-rule="evenodd" d="M4 4a2 2 0 0 1 2-2h4.586A2 2 0 0 1 12 2.586L15.414 6A2 2 0 0 1 16 7.414V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <div class="stat-value">{{ $stats['total_reports'] }}</div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div class="stat-label">Masih Terbuka</div>
                    <div class="flex h-6 w-6 items-center justify-center rounded-md bg-amber-100 text-amber-600">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm.75-13a.75.75 0 0 0-1.5 0v5c0 .414.336.75.75.75h4a.75.75 0 0 0 0-1.5h-3.25V5Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <div class="stat-value">{{ $stats['open_reports'] }}</div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div class="stat-label">Selesai / Ditolak</div>
                    <div class="flex h-6 w-6 items-center justify-center rounded-md bg-slate-100 text-slate-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <div class="stat-value">{{ $stats['closed_reports'] }}</div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div class="stat-label">Notif Belum Dibaca</div>
                    <div class="flex h-6 w-6 items-center justify-center rounded-md bg-rose-100 text-rose-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                            <path fill-rule="evenodd" d="M10 2a6 6 0 0 0-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 0 0 .515 1.076 32.091 32.091 0 0 0 3.256.508 3.5 3.5 0 0 0 6.972 0 32.085 32.085 0 0 0 3.256-.508.75.75 0 0 0 .515-1.076A11.448 11.448 0 0 1 16 8a6 6 0 0 0-6-6ZM8.05 14.943a33.54 33.54 0 0 0 3.9 0 2 2 0 0 1-3.9 0Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
                <div class="stat-value">{{ $stats['unread_notifications'] }}</div>
            </div>
            @if ($hasCommitteeCard)
                <div class="stat-card">
                    <div class="flex items-center justify-between">
                        <div class="stat-label">Pengurus Aktif</div>
                        <div class="flex h-6 w-6 items-center justify-center rounded-md bg-blue-100 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                                <path d="M7 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM14.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5Z" />
                                <path fill-rule="evenodd" d="M1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                    </div>
                    <div class="stat-value">{{ $stats['active_committee_members'] }}</div>
                </div>
            @endif
        </section>

        {{-- Table & notifications --}}
        <section class="grid gap-4 xl:grid-cols-[minmax(0,1.6fr)_minmax(260px,1fr)]">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Laporan Terbaru</h2>
                        <p class="panel-subtitle">Daftar laporan yang terakhir berubah.</p>
                    </div>
                    <a href="{{ route('reports.index') }}" class="button button-secondary">Lihat semua &rarr;</a>
                </div>

                @if ($recentReports->isNotEmpty())
                    <div class="overflow-x-auto -mx-4">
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
                                @foreach ($recentReports as $report)
                                    <tr>
                                        <td><a href="{{ route('reports.show', $report) }}" class="table-link">{{ $report->report_number }}</a></td>
                                        <td class="max-w-[180px] truncate">{{ $report->title }}</td>
                                        <td><x-status-badge :status="$report->status" /></td>
                                        <td>{{ $report->currentPic?->name ?? '—' }}</td>
                                        <td class="whitespace-nowrap text-slate-400">{{ $report->updated_at->diffForHumans() }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-slate-200 py-8">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-400 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M4 4a2 2 0 0 1 2-2h4.586A2 2 0 0 1 12 2.586L15.414 6A2 2 0 0 1 16 7.414V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="text-xs font-medium text-slate-500">Belum ada laporan</div>
                        <p class="mt-0.5 text-[11px] text-slate-400">Laporan yang Anda buat atau tangani akan muncul di sini.</p>
                        <a href="{{ route('reports.create') }}" class="button button-primary mt-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="mr-1 h-3.5 w-3.5">
                                <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                            </svg>
                            Buat Laporan Pertama
                        </a>
                    </div>
                @endif
            </div>

            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Notifikasi Terbaru</h2>
                        <p class="panel-subtitle">Aktivitas yang perlu perhatian Anda.</p>
                    </div>
                </div>

                @if ($recentNotifications->isNotEmpty())
                    <div class="space-y-1.5">
                        @foreach ($recentNotifications as $notification)
                            <a href="{{ isset($notification->data_json['report_id']) ? route('reports.show', $notification->data_json['report_id']) : route('notifications.index') }}" class="block rounded-lg border border-slate-200 px-3 py-2 transition hover:border-blue-200 hover:bg-blue-50/60">
                                <div class="text-xs font-semibold text-slate-800 leading-tight">{{ $notification->title }}</div>
                                <div class="mt-0.5 text-[11px] text-slate-500 line-clamp-1">{{ $notification->body }}</div>
                                <div class="mt-0.5 text-[10px] text-slate-400">{{ $notification->created_at->diffForHumans() }}</div>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-slate-200 py-8">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-50 text-slate-400 mb-2">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M10 2a6 6 0 0 0-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 0 0 .515 1.076 32.091 32.091 0 0 0 3.256.508 3.5 3.5 0 0 0 6.972 0 32.085 32.085 0 0 0 3.256-.508.75.75 0 0 0 .515-1.076A11.448 11.448 0 0 1 16 8a6 6 0 0 0-6-6ZM8.05 14.943a33.54 33.54 0 0 0 3.9 0 2 2 0 0 1-3.9 0Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div class="text-xs font-medium text-slate-500">Belum ada notifikasi</div>
                        <p class="mt-0.5 text-[11px] text-slate-400">Notifikasi muncul saat ada aktivitas pada laporan.</p>
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>
