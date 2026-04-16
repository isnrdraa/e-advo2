<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>e-Advokasi — BPMF Teknologi Informasi</title>
    <meta name="description" content="Platform pelaporan advokasi mahasiswa Fakultas Teknologi Informasi. Sampaikan keluhan atau masalahmu secara aman dan terdokumentasi.">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:300,400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-slate-900 antialiased" style="font-family: 'Outfit', sans-serif;">

    {{-- Navbar --}}
    <nav class="sticky top-0 z-50 border-b border-slate-100 bg-white/90 backdrop-blur-lg">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-6 py-4">
            <a href="/" class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">EA</div>
                <span class="text-base font-bold text-slate-900">e-Advokasi</span>
            </a>
            <div class="flex items-center gap-2.5">
                <a href="{{ route('login') }}" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-50 hover:text-slate-900">Masuk</a>
                <a href="{{ route('register') }}" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white shadow-sm shadow-blue-200 transition hover:bg-blue-700">Daftar</a>
            </div>
        </div>
    </nav>

    {{-- Hero --}}
    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute inset-0">
            <div class="absolute -right-40 -top-40 h-[500px] w-[500px] rounded-full bg-blue-100/60 blur-3xl"></div>
            <div class="absolute -bottom-20 -left-20 h-[300px] w-[300px] rounded-full bg-blue-50 blur-3xl"></div>
        </div>

        <div class="relative mx-auto max-w-6xl px-6 pb-20 pt-16 lg:pb-28 lg:pt-24">
            <div class="mx-auto max-w-3xl text-center">
                <div class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-4 py-1.5 text-sm font-medium text-blue-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                    BPMF Teknologi Informasi — Divisi Advokasi
                </div>

                <h1 class="mt-6 text-4xl font-bold leading-tight text-slate-900 sm:text-5xl lg:text-[3.5rem]">
                    Suaramu penting.<br>
                    <span class="text-blue-600">Kami pastikan didengar.</span>
                </h1>

                <p class="mx-auto mt-5 max-w-2xl text-lg leading-relaxed text-slate-500">
                    Punya keluhan, masalah akademik, atau hal yang mengganggu pengalaman kuliahmu? Laporkan melalui e-Advokasi — aman, terdokumentasi, dan ditindaklanjuti.
                </p>

                <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-7 py-3.5 text-base font-semibold text-white shadow-lg shadow-blue-200 transition hover:bg-blue-700 sm:w-auto">
                        Buat Laporan
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4">
                            <path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-7 py-3.5 text-base font-semibold text-slate-700 transition hover:bg-slate-50 sm:w-auto">
                        Masuk ke Akun
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Cara Kerja --}}
    <section class="border-t border-slate-100 bg-slate-50">
        <div class="mx-auto max-w-6xl px-6 py-16 lg:py-24">
            <div class="mx-auto max-w-2xl text-center">
                <h2 class="text-2xl font-bold text-slate-900 sm:text-3xl">Cara kerjanya</h2>
                <p class="mt-3 text-base text-slate-500">Tiga langkah sederhana untuk menyampaikan laporanmu.</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-3">
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-base font-bold text-blue-600">1</div>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Daftar atau Masuk</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">Buat akun dengan nama mahasiswa, email `@student.uksw.edu`, NIM yang sekaligus menjadi ID akun, dan password.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-base font-bold text-blue-600">2</div>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Tulis Laporan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">Jelaskan kronologi dan konteks masalahmu. Kamu bisa melampirkan dokumen pendukung dan memilih opsi anonim.</p>
                </div>
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-base font-bold text-blue-600">3</div>
                    <h3 class="mt-4 text-base font-bold text-slate-900">Pantau Progres</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">Terima notifikasi setiap ada perkembangan. Seluruh komunikasi dan perubahan status tercatat di timeline kasus.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Fitur --}}
    <section class="border-t border-slate-100">
        <div class="mx-auto max-w-6xl px-6 py-16 lg:py-24">
            <div class="grid gap-12 lg:grid-cols-2 lg:items-center">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 sm:text-3xl">Dibuat untuk kenyamanan<br>dan keamananmu</h2>
                    <p class="mt-3 text-base leading-relaxed text-slate-500">Platform ini dirancang agar setiap mahasiswa merasa aman untuk menyampaikan keluhan tanpa rasa takut.</p>
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-100 bg-white p-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 0 0-4.5 4.5V9H5a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-6a2 2 0 0 0-2-2h-.5V5.5A4.5 4.5 0 0 0 10 1Zm3 8V5.5a3 3 0 1 0-6 0V9h6Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h3 class="mt-3 text-sm font-bold text-slate-900">Pelaporan Anonim</h3>
                        <p class="mt-1.5 text-sm text-slate-500 leading-relaxed">Identitasmu bisa disembunyikan dari siapa pun selain pengurus yang menangani.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-white p-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M10 2a6 6 0 0 0-6 6c0 1.887-.454 3.665-1.257 5.234a.75.75 0 0 0 .515 1.076 32.091 32.091 0 0 0 3.256.508 3.5 3.5 0 0 0 6.972 0 32.085 32.085 0 0 0 3.256-.508.75.75 0 0 0 .515-1.076A11.448 11.448 0 0 1 16 8a6 6 0 0 0-6-6ZM8.05 14.943a33.54 33.54 0 0 0 3.9 0 2 2 0 0 1-3.9 0Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h3 class="mt-3 text-sm font-bold text-slate-900">Notifikasi Langsung</h3>
                        <p class="mt-1.5 text-sm text-slate-500 leading-relaxed">Dapatkan pemberitahuan setiap kali ada perubahan status atau balasan baru pada laporanmu.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-white p-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path fill-rule="evenodd" d="M4.5 2A1.5 1.5 0 0 0 3 3.5v13A1.5 1.5 0 0 0 4.5 18h11a1.5 1.5 0 0 0 1.5-1.5V7.621a1.5 1.5 0 0 0-.44-1.06l-4.12-4.122A1.5 1.5 0 0 0 11.378 2H4.5Zm2.25 8.5a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5h-6.5Zm0 3a.75.75 0 0 0 0 1.5h6.5a.75.75 0 0 0 0-1.5h-6.5Z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <h3 class="mt-3 text-sm font-bold text-slate-900">Terdokumentasi</h3>
                        <p class="mt-1.5 text-sm text-slate-500 leading-relaxed">Setiap perubahan dan diskusi tercatat di timeline. Tidak ada yang hilang atau terlewat.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-100 bg-white p-5">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-5 w-5">
                                <path d="M7 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6ZM14.5 9a2.5 2.5 0 1 0 0-5 2.5 2.5 0 0 0 0 5ZM1.615 16.428a1.224 1.224 0 0 1-.569-1.175 6.002 6.002 0 0 1 11.908 0c.058.467-.172.92-.57 1.174A9.953 9.953 0 0 1 7 18a9.953 9.953 0 0 1-5.385-1.572ZM14.5 16h-.106c.07-.297.088-.611.048-.933a7.47 7.47 0 0 0-1.588-3.755 4.502 4.502 0 0 1 5.874 2.636.818.818 0 0 1-.36.98A7.465 7.465 0 0 1 14.5 16Z" />
                            </svg>
                        </div>
                        <h3 class="mt-3 text-sm font-bold text-slate-900">Ditangani Langsung</h3>
                        <p class="mt-1.5 text-sm text-slate-500 leading-relaxed">Setiap laporan ditugaskan ke pengurus khusus yang bertanggung jawab menindaklanjuti kasusmu.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="border-t border-slate-100">
        <div class="mx-auto max-w-6xl px-6 py-16 lg:py-20">
            <div class="mb-8 rounded-2xl border border-slate-200 bg-slate-50 px-6 py-5">
                <h3 class="text-sm font-bold uppercase tracking-[0.18em] text-slate-500">Akun Demo</h3>
                <p class="mt-2 text-sm text-slate-500">Masuk memakai `NIM` sebagai ID akun. Email dipakai untuk identitas dan reset password.</p>
                <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="text-xs font-semibold text-slate-500">Superadmin</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">NIM / ID Akun</div>
                        <div class="font-mono text-sm text-slate-800">100000001</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">Email</div>
                        <div class="text-xs text-slate-600">superadmin@student.uksw.edu</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">Password</div>
                        <div class="text-xs text-slate-600">password</div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="text-xs font-semibold text-slate-500">Ketua</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">NIM / ID Akun</div>
                        <div class="font-mono text-sm text-slate-800">100000002</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">Email</div>
                        <div class="text-xs text-slate-600">ketua.advokasi@student.uksw.edu</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">Password</div>
                        <div class="text-xs text-slate-600">password</div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="text-xs font-semibold text-slate-500">PIC</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">NIM / ID Akun</div>
                        <div class="font-mono text-sm text-slate-800">100000003 / 100000004</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">Email</div>
                        <div class="text-xs text-slate-600">pic1.advokasi@student.uksw.edu</div>
                        <div class="text-xs text-slate-600">pic2.advokasi@student.uksw.edu</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">Password</div>
                        <div class="text-xs text-slate-600">password</div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white p-4">
                        <div class="text-xs font-semibold text-slate-500">Mahasiswa</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">NIM / ID Akun</div>
                        <div class="font-mono text-sm text-slate-800">672022708</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">Email</div>
                        <div class="text-xs text-slate-600">672022708@student.uksw.edu</div>
                        <div class="mt-2 text-[11px] uppercase tracking-wide text-slate-400">Password</div>
                        <div class="text-xs text-slate-600">password</div>
                    </div>
                </div>
            </div>
            <div class="rounded-2xl bg-blue-600 px-8 py-12 text-center shadow-xl shadow-blue-200/50 sm:px-12 lg:py-16">
                <h2 class="text-2xl font-bold text-white sm:text-3xl">Jangan ragu untuk bersuara</h2>
                <p class="mx-auto mt-3 max-w-xl text-base text-blue-100">Setiap laporan yang kamu buat membantu menciptakan lingkungan akademik yang lebih baik untuk semua mahasiswa.</p>
                <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('register') }}" class="inline-flex w-full items-center justify-center rounded-xl bg-white px-7 py-3.5 text-base font-semibold text-blue-700 shadow-sm transition hover:bg-blue-50 sm:w-auto">
                        Daftar Sekarang
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex w-full items-center justify-center rounded-xl border border-white/30 px-7 py-3.5 text-base font-semibold text-white transition hover:bg-white/10 sm:w-auto">
                        Saya Sudah Punya Akun
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="border-t border-slate-100 bg-slate-50">
        <div class="mx-auto max-w-6xl px-6 py-10">
            <div class="flex flex-col items-center justify-between gap-6 sm:flex-row">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-[10px] font-bold text-white">EA</div>
                    <div>
                        <div class="text-sm font-bold text-slate-800">e-Advokasi</div>
                        <div class="text-xs text-slate-400">Divisi Advokasi</div>
                    </div>
                </div>
                <div class="text-center sm:text-right">
                    <div class="text-sm font-semibold text-slate-700">BPMF Teknologi Informasi</div>
                    <div class="mt-0.5 text-xs text-slate-400">&copy; {{ date('Y') }} Badan Perwakilan Mahasiswa Fakultas &middot; Seluruh data laporan bersifat rahasia</div>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
