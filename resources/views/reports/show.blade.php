<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="text-sm font-medium text-slate-500">{{ $report->report_number }}</div>
                <h1 class="mt-1 text-2xl font-semibold text-slate-950">{{ $report->title }}</h1>
                <div class="mt-3 flex flex-wrap items-center gap-3 text-sm text-slate-500">
                    <x-status-badge :status="$report->status" />
                    <span>Pelapor: {{ $report->is_anonymous && auth()->id() !== $report->creator_user_id ? 'Anonim' : $report->creator->name }}</span>
                    <span>PIC: {{ $report->currentPic?->name ?? 'Belum di-assign' }}</span>
                    <span>Dibuat {{ $report->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>
            <a href="{{ route('reports.index') }}" class="button button-secondary">Kembali ke tabel</a>
        </div>
    </x-slot>

    <div class="grid gap-6 xl:grid-cols-[minmax(0,1.55fr)_360px]">
        <section class="space-y-4">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Timeline Kasus</h2>
                        <p class="panel-subtitle">Reply, perubahan status, dan perubahan PIC semuanya tercatat di sini.</p>
                    </div>
                </div>

                <div class="space-y-4">
                    @foreach ($timelineItems as $item)
                        @if ($item['kind'] === 'event')
                            <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4">
                                <div class="flex items-center justify-between gap-3">
                                    <div class="text-sm font-medium text-slate-700">{{ $item['label'] }}</div>
                                    <div class="text-xs text-slate-400">{{ $item['created_at']->format('d M Y H:i') }}</div>
                                </div>
                            </div>
                        @else
                            <article class="rounded-3xl border border-slate-200 bg-white px-5 py-5 shadow-sm">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <div class="text-sm font-semibold text-slate-900">{{ $item['label'] }}</div>
                                        <div class="text-xs text-slate-400">{{ $item['created_at']->format('d M Y H:i') }}</div>
                                    </div>
                                    <div class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-600">
                                        {{ $item['kind'] === 'report' ? 'Post Pembuka' : 'Balasan' }}
                                    </div>
                                </div>
                                <div class="prose-block mt-4">
                                    {!! $item['content_html'] !!}
                                </div>
                            </article>
                        @endif
                    @endforeach
                </div>
            </div>

            @if (auth()->user()->canReplyToReport($report))
                <form method="POST" action="{{ route('reports.messages.store', $report) }}" class="panel space-y-5">
                    @csrf
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">Tambah Balasan</h2>
                            <p class="panel-subtitle">Thread akan tertutup otomatis jika laporan selesai atau ditolak.</p>
                        </div>
                    </div>
                    <div
                        class="wysiwyg-editor"
                        data-wysiwyg
                        data-input-html="message_html"
                        data-input-json="message_json"
                        data-placeholder="Tulis balasan Anda..."
                        data-content="{{ old('message_html', '<p></p>') }}"
                    ></div>
                    <input type="hidden" name="message_html" value="{{ old('message_html') }}">
                    <input type="hidden" name="message_json" value="{{ old('message_json') }}">
                    <div class="flex justify-end">
                        <button type="submit" class="button button-primary">Kirim Balasan</button>
                    </div>
                </form>
            @else
                <div class="rounded-3xl border border-dashed border-slate-300 bg-slate-50 px-6 py-5 text-sm text-slate-500">
                    Thread sudah ditutup atau Anda tidak memiliki izin untuk membalas laporan ini.
                </div>
            @endif
        </section>

        <aside class="space-y-6">
            <section class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Ringkasan Laporan</h2>
                        <p class="panel-subtitle">Informasi utama dan tindakan cepat.</p>
                    </div>
                </div>
                <dl class="space-y-4 text-sm">
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-slate-500">Status</dt>
                        <dd><x-status-badge :status="$report->status" /></dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-slate-500">Pelapor</dt>
                        <dd class="text-right font-medium text-slate-700">{{ $report->is_anonymous && auth()->id() !== $report->creator_user_id ? 'Anonim' : $report->creator->name }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-slate-500">PIC Aktif</dt>
                        <dd class="text-right font-medium text-slate-700">{{ $report->currentPic?->name ?? 'Belum di-assign' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4">
                        <dt class="text-slate-500">Anonim</dt>
                        <dd class="text-right font-medium text-slate-700">{{ $report->is_anonymous ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                </dl>
            </section>

            @if (auth()->user()->isChair())
                <section class="panel space-y-4">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">Assign / Reassign PIC</h2>
                            <p class="panel-subtitle">Hanya pengurus aktif yang muncul di daftar.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('reports.assignment.update', $report) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="form-label">PIC</label>
                            <select name="current_pic_user_id" class="form-input" required>
                                <option value="">Pilih PIC</option>
                                @foreach ($picCandidates as $candidate)
                                    <option value="{{ $candidate->id }}" @selected($report->current_pic_user_id === $candidate->id)>{{ $candidate->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="button button-primary w-full">{{ $report->current_pic_user_id ? 'Reassign PIC' : 'Assign PIC' }}</button>
                    </form>
                </section>
            @endif

            @if (count($availableStatuses) > 0)
                <section class="panel space-y-4">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">Ubah Status</h2>
                            <p class="panel-subtitle">PIC aktif dan ketua dapat mengubah status.</p>
                        </div>
                    </div>
                    <form method="POST" action="{{ route('reports.status.update', $report) }}" class="space-y-4">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="form-label">Status Tujuan</label>
                            <select name="status" class="form-input" required>
                                <option value="">Pilih status</option>
                                @foreach ($availableStatuses as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Alasan Penolakan</label>
                            <textarea name="rejection_reason" rows="4" class="form-input" placeholder="Wajib diisi jika status ditolak."></textarea>
                        </div>
                        <button type="submit" class="button button-secondary w-full">Simpan Status</button>
                    </form>
                </section>
            @endif
        </aside>
    </div>
</x-app-layout>
