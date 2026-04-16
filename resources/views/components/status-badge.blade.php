@php
    $classes = match ($status) {
        'baru' => 'bg-slate-100 text-slate-700 ring-slate-200',
        'diproses' => 'bg-amber-100 text-amber-700 ring-amber-200',
        'selesai' => 'bg-emerald-100 text-emerald-700 ring-emerald-200',
        'ditolak' => 'bg-rose-100 text-rose-700 ring-rose-200',
        default => 'bg-slate-100 text-slate-700 ring-slate-200',
    };
@endphp

<span {{ $attributes->class("inline-flex rounded-full px-3 py-1 text-xs font-semibold capitalize ring-1 ring-inset {$classes}") }}>
    {{ $status }}
</span>
