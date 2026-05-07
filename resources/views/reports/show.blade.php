<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="inline-flex items-center gap-1.5 text-[11px] font-medium text-blue-600">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3 w-3">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 0 1 2-2h4.586A2 2 0 0 1 12 2.586L15.414 6A2 2 0 0 1 16 7.414V16a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4Z" clip-rule="evenodd" />
                    </svg>
                    {{ $report->report_number }}
                </div>
                <h1 class="text-base font-bold text-slate-900 leading-snug">{{ $report->title }}</h1>
                <div class="mt-1 flex flex-wrap items-center gap-2 text-[11px] text-slate-500">
                    <x-status-badge :status="$report->status" />
                    <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3 w-3">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Zm-5.5-2.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0ZM10 12a5.99 5.99 0 0 0-4.793 2.39A6.483 6.483 0 0 0 10 16.5a6.483 6.483 0 0 0 4.793-2.11A5.99 5.99 0 0 0 10 12Z" clip-rule="evenodd" />
                        </svg>
                        {{ $report->is_anonymous && auth()->id() !== $report->creator_user_id ? 'Anonim' : $report->creator->name }}
                    </span>
                    <span>PIC: {{ $report->currentPic?->name ?? '—' }}</span>
                    <span>{{ $report->created_at->format('d M Y H:i') }}</span>
                </div>
            </div>
            <a href="{{ route('reports.index') }}" class="button button-secondary">&larr; Kembali</a>
        </div>
    </x-slot>

    <div x-data="{ statusModal: false, assignmentModal: false }" class="grid gap-4 xl:grid-cols-[minmax(0,1.55fr)_280px]">
        {{-- Timeline (scrollable) --}}
        <section class="space-y-3">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Timeline Kasus</h2>
                        <p class="panel-subtitle">Reply, perubahan status, dan PIC tercatat di sini.</p>
                    </div>
                </div>

                <div class="space-y-2">
                    @foreach ($timelineItems as $item)
                        @if ($item['kind'] === 'event')
                            <div class="flex items-center gap-2.5 rounded-lg border border-slate-200 bg-slate-50/80 px-3 py-2">
                                <div class="h-1.5 w-1.5 rounded-full bg-blue-400 shrink-0"></div>
                                <div class="flex flex-1 items-center justify-between gap-2">
                                    <div class="text-xs font-medium text-slate-600">{{ $item['label'] }}</div>
                                    <div class="shrink-0 text-[10px] text-slate-400">{{ $item['created_at']->format('d M Y H:i') }}</div>
                                </div>
                            </div>
                        @else
                            <article class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div>
                                        <div class="text-xs font-bold text-slate-900">{{ $item['label'] }}</div>
                                        <div class="text-[10px] text-slate-400">{{ $item['created_at']->format('d M Y H:i') }}</div>
                                    </div>
                                    <div class="rounded {{ $item['kind'] === 'report' ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }} px-2 py-0.5 text-[10px] font-semibold">
                                        {{ $item['kind'] === 'report' ? 'Post Pembuka' : 'Balasan' }}
                                    </div>
                                </div>
                                <div class="prose-block mt-2">
                                    {!! $item['content_html'] !!}
                                </div>
                                @if (! empty($item['attachments']) && count($item['attachments']) > 0)
                                    <div class="mt-2 border-t border-slate-100 pt-2">
                                        <div class="mb-1 text-[10px] font-bold uppercase tracking-wider text-slate-400">Lampiran</div>
                                        <div class="space-y-1">
                                            @foreach ($item['attachments'] as $attachment)
                                                <div class="flex items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs text-slate-700">
                                                    <a href="{{ $attachment->publicUrl() }}" target="_blank" class="min-w-0 flex-1 hover:text-blue-700 transition">
                                                        <div class="truncate font-medium">{{ $attachment->file_name }}</div>
                                                        <div class="text-[10px] text-slate-400">{{ number_format($attachment->file_size / 1024, 1) }} KB</div>
                                                    </a>
                                                    @if (! $report->isClosed() && (auth()->user()->isChair() || auth()->id() === $attachment->uploaded_by_user_id))
                                                        <form method="POST" action="{{ route($item['kind'] === 'report' ? 'reports.attachments.destroy' : 'reports.message-attachments.destroy', [$report, $attachment]) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="button button-danger">Hapus</button>
                                                        </form>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </article>
                        @endif
                    @endforeach
                </div>
            </div>

            @if (auth()->user()->canReplyToReport($report))
                <form method="POST" action="{{ route('reports.messages.store', $report) }}" enctype="multipart/form-data" class="panel space-y-3">
                    @csrf
                    <h2 class="panel-title">Tambah Balasan</h2>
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
                    <div>
                        <label class="form-label" for="reply-attachments">Lampiran</label>
                        <input id="reply-attachments" name="attachments[]" type="file" multiple data-file-preview-input="reply-attachments" class="form-input file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-2.5 file:py-1.5 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                        <p class="mt-1 text-[11px] text-slate-400">Maks. 5 file · JPG, PNG, PDF, DOC, DOCX · Maks. 5 MB/file.</p>
                        <div data-file-preview-list="reply-attachments" class="mt-1.5 space-y-1"></div>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit" class="button button-primary">Kirim Balasan</button>
                    </div>
                </form>
            @else
                <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-4 py-3 text-center text-xs text-slate-400">
                    Thread sudah ditutup atau Anda tidak memiliki izin untuk membalas.
                </div>
            @endif
        </section>

        {{-- Sidebar (sticky) --}}
        <aside class="space-y-3 xl:sticky xl:top-[57px] xl:self-start">
            <section class="panel">
                <h2 class="panel-title mb-2">Ringkasan</h2>
                <dl class="space-y-1.5 text-xs">
                    <div class="flex items-center justify-between gap-3 rounded-lg bg-slate-50 px-2.5 py-2">
                        <dt class="font-medium text-slate-500">Status</dt>
                        <dd><x-status-badge :status="$report->status" /></dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 px-1">
                        <dt class="text-slate-500">Pelapor</dt>
                        <dd class="text-right font-semibold text-slate-700">{{ $report->is_anonymous && auth()->id() !== $report->creator_user_id ? 'Anonim' : $report->creator->name }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 px-1">
                        <dt class="text-slate-500">PIC Aktif</dt>
                        <dd class="text-right font-semibold text-slate-700">{{ $report->currentPic?->name ?? '—' }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-3 px-1">
                        <dt class="text-slate-500">Anonim</dt>
                        <dd class="text-right font-semibold text-slate-700">{{ $report->is_anonymous ? 'Ya' : 'Tidak' }}</dd>
                    </div>
                </dl>
                @if ($report->attachments->isNotEmpty())
                    <div class="mt-3 border-t border-slate-100 pt-2.5">
                        <div class="mb-1.5 text-[10px] font-bold uppercase tracking-wider text-slate-400">Lampiran Awal</div>
                        <div class="space-y-1">
                            @foreach ($report->attachments as $attachment)
                                <div class="flex items-center justify-between gap-2 rounded-lg border border-slate-200 bg-slate-50 px-2.5 py-1.5 text-xs">
                                    <a href="{{ $attachment->publicUrl() }}" target="_blank" class="min-w-0 flex-1 hover:text-blue-700 transition">
                                        <div class="truncate font-medium text-slate-700">{{ $attachment->file_name }}</div>
                                        <div class="text-[10px] text-slate-400">{{ number_format($attachment->file_size / 1024, 1) }} KB</div>
                                    </a>
                                    @if (! $report->isClosed() && (auth()->user()->isChair() || auth()->id() === $attachment->uploaded_by_user_id))
                                        <form method="POST" action="{{ route('reports.attachments.destroy', [$report, $attachment]) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="button button-danger">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </section>

            @if (auth()->user()->isChair())
                <section class="panel">
                    <h2 class="panel-title mb-2">Penugasan PIC</h2>
                    <button type="button" @click="assignmentModal = true" class="button button-primary w-full">
                        {{ $report->current_pic_user_id ? 'Ubah PIC' : 'Assign PIC' }}
                    </button>
                </section>
            @endif

            @if (count($availableStatuses) > 0)
                <section class="panel">
                    <h2 class="panel-title mb-2">Ubah Status</h2>
                    <button type="button" @click="statusModal = true" class="button button-secondary w-full">Buka Modal Status</button>
                </section>
            @endif
        </aside>

        {{-- Modals --}}
        @if (auth()->user()->isChair())
            <div x-cloak x-show="assignmentModal" x-transition.opacity class="modal-shell">
                <div @click="assignmentModal = false" class="modal-backdrop"></div>
                <div class="modal-card">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">{{ $report->current_pic_user_id ? 'Ubah PIC' : 'Assign PIC' }}</h2>
                            <p class="panel-subtitle">Hanya pengurus aktif yang tersedia.</p>
                        </div>
                        <button type="button" @click="assignmentModal = false" class="button button-secondary">Tutup</button>
                    </div>
                    <form method="POST" action="{{ route('reports.assignment.update', $report) }}" class="space-y-3 mt-1">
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
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="assignmentModal = false" class="button button-secondary">Batal</button>
                            <button type="submit" class="button button-primary">{{ $report->current_pic_user_id ? 'Simpan' : 'Assign' }}</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if (count($availableStatuses) > 0)
            <div x-cloak x-show="statusModal" x-transition.opacity class="modal-shell">
                <div @click="statusModal = false" class="modal-backdrop"></div>
                <div class="modal-card" x-data="{ selectedStatus: '' }">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">Ubah Status Laporan</h2>
                            <p class="panel-subtitle">Pilih status tujuan untuk laporan ini.</p>
                        </div>
                        <button type="button" @click="statusModal = false" class="button button-secondary">Tutup</button>
                    </div>
                    <form method="POST" action="{{ route('reports.status.update', $report) }}" class="space-y-3 mt-1">
                        @csrf
                        @method('PATCH')
                        <div>
                            <label class="form-label">Status Tujuan</label>
                            <select name="status" class="form-input" required x-model="selectedStatus">
                                <option value="">Pilih status</option>
                                @foreach ($availableStatuses as $status)
                                    <option value="{{ $status }}">{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div x-show="selectedStatus === 'ditolak'" x-collapse>
                            <label class="form-label">Alasan Penolakan</label>
                            <textarea name="rejection_reason" rows="3" class="form-input" placeholder="Jelaskan alasan penolakan laporan ini."></textarea>
                        </div>
                        <div class="flex justify-end gap-2">
                            <button type="button" @click="statusModal = false" class="button button-secondary">Batal</button>
                            <button type="submit" class="button button-primary">Simpan Status</button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
