<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Masuk ke Akun</h2>
        <p class="mt-1 text-sm text-slate-500">Gunakan ID akun numerik dan password yang terdaftar.</p>
    </div>

    @if (session('status'))
        <div class="mb-5 flex items-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-blue-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="h-4 w-4 shrink-0">
                <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16Zm3.857-9.809a.75.75 0 0 0-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 1 0-1.06 1.061l2.5 2.5a.75.75 0 0 0 1.137-.089l4-5.5Z" clip-rule="evenodd" />
            </svg>
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <label class="form-label" for="email">ID Akun</label>
            <input id="email" type="text" name="email" value="{{ old('email') }}" class="form-input" required autofocus autocomplete="username" placeholder="672022708" inputmode="numeric" />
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
            <input id="password" type="password" name="password" class="form-input" required autocomplete="current-password" placeholder="••••••••" />
            @if ($errors->get('password'))
                <ul class="mt-2 space-y-1 text-sm text-rose-600">
                    @foreach ($errors->get('password') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="flex items-center justify-between">
            <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                Ingat saya
            </label>

            <span class="text-right text-xs text-slate-400">Reset password dilakukan dari profil atau oleh superadmin.</span>
        </div>

        <button type="submit" class="button button-primary w-full justify-center py-3 text-base">
            Masuk
        </button>

        <p class="text-center text-sm text-slate-500">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-800">Daftar sekarang</a>
        </p>
    </form>
</x-guest-layout>
