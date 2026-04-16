<x-app-layout>
    <x-slot name="header">
        <div>
            <h1 class="text-2xl font-semibold text-slate-950">Notifikasi</h1>
            <p class="mt-1 text-sm text-slate-500">Semua notifikasi in-app terkait laporan yang melibatkan Anda.</p>
        </div>
    </x-slot>

    <section class="panel">
        <div class="space-y-4">
            @forelse ($notifications as $notification)
                <a href="{{ isset($notification->data_json['report_id']) ? route('reports.show', $notification->data_json['report_id']) : '#' }}" class="block rounded-2xl border border-slate-200 px-5 py-5 transition hover:border-emerald-200 hover:bg-emerald-50">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div class="text-sm font-semibold text-slate-900">{{ $notification->title }}</div>
                        <div class="text-xs text-slate-400">{{ $notification->created_at->format('d M Y H:i') }}</div>
                    </div>
                    <p class="mt-2 text-sm text-slate-600">{{ $notification->body }}</p>
                </a>
            @empty
                <div class="rounded-2xl border border-dashed border-slate-300 px-4 py-8 text-center text-sm text-slate-500">
                    Belum ada notifikasi.
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    </section>
</x-app-layout>
