<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-base font-bold text-slate-900">Notifikasi</h1>
            <p class="text-[11px] text-slate-500">Semua notifikasi terkait laporan yang melibatkan Anda.</p>
        </div>
    </x-slot>

    <section class="panel">
        <div class="space-y-1.5">
            @forelse ($notifications as $notification)
                <a href="{{ isset($notification->data_json['report_id']) ? route('reports.show', $notification->data_json['report_id']) : '#' }}" class="block rounded-lg border border-slate-200 px-3 py-2.5 transition hover:border-blue-200 hover:bg-blue-50/60">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <div class="h-1.5 w-1.5 rounded-full bg-blue-500 shrink-0"></div>
                            <div class="text-xs font-semibold text-slate-800">{{ $notification->title }}</div>
                        </div>
                        <div class="text-[10px] text-slate-400">{{ $notification->created_at->format('d M Y H:i') }}</div>
                    </div>
                    <p class="mt-0.5 pl-3.5 text-xs text-slate-500">{{ $notification->body }}</p>
                </a>
            @empty
                <div class="rounded-lg border border-dashed border-slate-200 px-4 py-8 text-center">
                    <div class="mx-auto mb-2 flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                            <path fill-rule="evenodd" d="M10 2a6 6 0 0 0-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 0 0 .515 1.076 32.091 32.091 0 0 0 3.256.508 3.5 3.5 0 0 0 6.972 0 32.085 32.085 0 0 0 3.256-.508.75.75 0 0 0 .515-1.076A11.448 11.448 0 0 1 16 8a6 6 0 0 0-6-6ZM8.05 14.943a33.54 33.54 0 0 0 3.9 0 2 2 0 0 1-3.9 0Z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="text-xs font-medium text-slate-500">Belum ada notifikasi</div>
                    <div class="mt-0.5 text-[11px] text-slate-400">Notifikasi akan muncul ketika ada aktivitas pada laporan Anda.</div>
                </div>
            @endforelse
        </div>

        @if ($notifications->hasPages())
            <div class="mt-3 border-t border-slate-100 pt-2.5">
                {{ $notifications->links() }}
            </div>
        @endif
    </section>
</x-app-layout>
