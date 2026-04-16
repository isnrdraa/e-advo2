<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>E-Advokasi</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-950 text-white">
    <div class="mx-auto flex min-h-screen max-w-7xl flex-col justify-between px-6 py-8 lg:px-10">
        <header class="flex items-center justify-between gap-4">
            <div>
                <div class="text-sm uppercase tracking-[0.32em] text-emerald-300">BPM Fakultas</div>
                <h1 class="mt-3 text-2xl font-semibold">E-Advokasi</h1>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="button button-secondary border-slate-700 bg-slate-900 text-white">Login</a>
                <a href="{{ route('register') }}" class="button button-primary">Daftar</a>
            </div>
        </header>

        <main class="grid gap-8 py-16 lg:grid-cols-[minmax(0,1.25fr)_420px] lg:items-center">
            <div>
                <div class="inline-flex rounded-full border border-emerald-400/30 bg-emerald-400/10 px-4 py-1 text-sm text-emerald-200">
                    Privasi, audit trail, dan penanganan kasus yang jelas
                </div>
                <h2 class="mt-6 max-w-4xl text-5xl font-semibold leading-tight text-white">
                    Sistem aduan mahasiswa dengan alur privat, thread kasus, dan kontrol PIC yang tegas.
                </h2>
                <p class="mt-6 max-w-2xl text-lg leading-8 text-slate-300">
                    Dibangun untuk kebutuhan komisi advokasi: laporan mahasiswa, assignment PIC oleh ketua, timeline perubahan status, dan ruang diskusi kasus yang terdokumentasi.
                </p>
            </div>

            <div class="rounded-[32px] border border-white/10 bg-white/5 p-6 shadow-2xl shadow-slate-950/50 backdrop-blur">
                <div class="rounded-3xl border border-white/10 bg-slate-900/80 p-5">
                    <div class="text-sm font-medium text-slate-300">Akun demo hasil seeder</div>
                    <div class="mt-4 space-y-4 text-sm">
                        <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-4">
                            <div class="font-semibold text-white">Ketua</div>
                            <div class="mt-1 text-slate-400">ketua@eadvo.test</div>
                            <div class="text-slate-400">password</div>
                        </div>
                        <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-4">
                            <div class="font-semibold text-white">PIC</div>
                            <div class="mt-1 text-slate-400">pic1@eadvo.test</div>
                            <div class="text-slate-400">password</div>
                        </div>
                        <div class="rounded-2xl border border-slate-800 bg-slate-950/80 p-4">
                            <div class="font-semibold text-white">Mahasiswa</div>
                            <div class="mt-1 text-slate-400">mahasiswa@eadvo.test</div>
                            <div class="text-slate-400">password</div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
