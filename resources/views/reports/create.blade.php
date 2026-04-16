<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-semibold text-slate-950">Buat Laporan</h1>
            <p class="mt-1 text-sm text-slate-500">Masukkan judul dan uraian awal laporan. Deskripsi awal akan menjadi post pembuka thread.</p>
        </div>
    </x-slot>

    <div class="max-w-4xl">
        <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="panel space-y-6">
            @csrf

            <div>
                <label class="form-label" for="title">Judul Laporan</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" class="form-input" required />
            </div>

            <div>
                <div class="mb-2 flex items-center justify-between">
                    <label class="form-label" for="report-editor">Deskripsi Awal</label>
                    <span class="text-xs text-slate-400">Editor WYSIWYG berbasis Tiptap</span>
                </div>
                <div
                    id="report-editor"
                    class="wysiwyg-editor"
                    data-wysiwyg
                    data-input-html="content_html"
                    data-input-json="content_json"
                    data-placeholder="Jelaskan kronologi dan konteks laporan di sini..."
                    data-content="{{ old('content_html', '<p></p>') }}"
                ></div>
                <input type="hidden" name="content_html" value="{{ old('content_html') }}">
                <input type="hidden" name="content_json" value="{{ old('content_json') }}">
            </div>

            <label class="inline-flex items-center gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4 text-sm text-slate-700">
                <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous')) class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500">
                Jadikan laporan ini anonim untuk user lain
            </label>

            <div>
                <label class="form-label" for="attachments">Lampiran</label>
                <input id="attachments" name="attachments[]" type="file" multiple data-file-preview-input="create-report-attachments" class="form-input file:mr-4 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700">
                <p class="mt-2 text-xs text-slate-400">Maksimal 5 file. Format: JPG, PNG, PDF, DOC, DOCX. Maksimal 5 MB per file.</p>
                <div data-file-preview-list="create-report-attachments" class="mt-3 space-y-2"></div>
            </div>

            <div class="flex items-center justify-end gap-3">
                <a href="{{ route('reports.index') }}" class="button button-secondary">Batal</a>
                <button type="submit" class="button button-primary">Kirim Laporan</button>
            </div>
        </form>
    </div>
</x-app-layout>
