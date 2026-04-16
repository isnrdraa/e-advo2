<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Buat Akun Baru</h2>
        <p class="mt-1 text-sm text-slate-500">Daftarkan diri Anda untuk menggunakan e-Advokasi.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-5">
        @csrf

        <div>
            <label class="form-label" for="nim">NIM</label>
            <input id="nim" type="text" name="nim" value="{{ old('nim') }}" class="form-input" required autofocus autocomplete="username" placeholder="Sekaligus ID akun" />
            <p class="mt-1.5 text-xs text-slate-400">NIM dipakai sebagai ID akun saat login.</p>
            @if ($errors->get('nim'))
                <ul class="mt-2 space-y-1 text-sm text-rose-600">
                    @foreach ($errors->get('nim') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <label class="form-label" for="name">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-input" required autocomplete="name" placeholder="Sesuai kartu mahasiswa" />
            @if ($errors->get('name'))
                <ul class="mt-2 space-y-1 text-sm text-rose-600">
                    @foreach ($errors->get('name') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <label class="form-label" for="email">Email Student UKSW</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input" required autocomplete="email" placeholder="nama@student.uksw.edu" />
            <p class="mt-1.5 text-xs text-slate-400">Gunakan email dengan domain `@student.uksw.edu`.</p>
            @if ($errors->get('email'))
                <ul class="mt-2 space-y-1 text-sm text-rose-600">
                    @foreach ($errors->get('email') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <label class="form-label" for="password">Password</label>
            <input id="password" type="password" name="password" class="form-input" required autocomplete="new-password" placeholder="Minimal 8 karakter" />
            @if ($errors->get('password'))
                <ul class="mt-2 space-y-1 text-sm text-rose-600">
                    @foreach ($errors->get('password') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" required autocomplete="new-password" placeholder="Ulangi password" />
            @if ($errors->get('password_confirmation'))
                <ul class="mt-2 space-y-1 text-sm text-rose-600">
                    @foreach ($errors->get('password_confirmation') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <button type="submit" class="button button-primary w-full justify-center py-3 text-base">
            Daftar Sekarang
        </button>

        <p class="text-center text-sm text-slate-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-800">Masuk di sini</a>
        </p>
    </form>
</x-guest-layout>
