<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2.5">
            <a href="{{ route('reports.index') }}" class="flex h-7 w-7 items-center justify-center rounded-md border border-slate-200 bg-white text-slate-500 hover:bg-slate-50 transition">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-3.5 w-3.5">
                    <path fill-rule="evenodd" d="M17 10a.75.75 0 0 1-.75.75H5.612l4.158 3.96a.75.75 0 1 1-1.04 1.08l-5.5-5.25a.75.75 0 0 1 0-1.08l5.5-5.25a.75.75 0 1 1 1.04 1.08L5.612 9.25H16.25A.75.75 0 0 1 17 10Z" clip-rule="evenodd" />
                </svg>
            </a>
            <div>
                <h1 class="text-base font-bold text-slate-900">Buat Laporan</h1>
                <p class="text-[11px] text-slate-500">Masukkan judul dan uraian awal laporan advokasi.</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="panel space-y-4">
            @csrf

            <div>
                <label class="form-label" for="title">Judul Laporan</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" class="form-input" placeholder="Tuliskan judul laporan secara singkat dan jelas" required />
            </div>

            <div>
                <div class="mb-1.5 flex items-center justify-between">
                    <label class="form-label mb-0" for="report-editor">Deskripsi Awal</label>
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

            <label class="inline-flex cursor-pointer items-center gap-3 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-xs text-slate-700 hover:border-blue-200 hover:bg-blue-50 transition w-full">
                <input type="checkbox" name="is_anonymous" value="1" @checked(old('is_anonymous')) class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                <div>
                    <div class="font-semibold text-sm">Laporan Anonim</div>
                    <div class="text-[11px] text-slate-400 mt-0.5">Nama Anda tidak akan ditampilkan ke pengguna lain</div>
                </div>
            </label>

            <div>
                <label class="form-label" for="attachments">Lampiran</label>
                <input id="attachments" name="attachments[]" type="file" multiple data-file-preview-input="create-report-attachments" class="form-input file:mr-3 file:rounded-md file:border-0 file:bg-blue-50 file:px-2.5 file:py-1.5 file:text-xs file:font-semibold file:text-blue-700 hover:file:bg-blue-100">
                <p class="mt-1 text-[11px] text-slate-400">Maks. 5 file · JPG, PNG, PDF, DOC, DOCX · Maks. 5 MB/file.</p>
                <div data-file-preview-list="create-report-attachments" class="mt-1.5 space-y-1"></div>
            </div>

            <div class="flex items-center justify-end gap-2.5 border-t border-slate-100 pt-3">
                <a href="{{ route('reports.index') }}" class="button button-secondary">Batal</a>
                <button type="submit" class="button button-primary">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="mr-1.5 h-3.5 w-3.5">
                        <path d="M3.105 2.288a.75.75 0 0 0-.826.95l1.414 4.926A1.5 1.5 0 0 0 5.135 9.25h6.115a.75.75 0 0 1 0 1.5H5.135a1.5 1.5 0 0 0-1.442 1.086l-1.414 4.926a.75.75 0 0 0 .826.95 28.897 28.897 0 0 0 15.293-7.154.75.75 0 0 0 0-1.115A28.897 28.897 0 0 0 3.105 2.288Z" />
                    </svg>
                    Kirim Laporan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
