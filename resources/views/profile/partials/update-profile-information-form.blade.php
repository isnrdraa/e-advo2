<section>
    <div class="mb-5">
        <h2 class="panel-title">Informasi Profil</h2>
        <p class="panel-subtitle">Perbarui informasi akun dan ID login numerik Anda.</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-5">
        @csrf
        @method('patch')

        <div>
            <label class="form-label" for="nim">NIM</label>
            <input id="nim" name="nim" type="text" class="form-input" value="{{ old('nim', $user->nim) }}" required autofocus autocomplete="username" />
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
            <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $user->name) }}" required autocomplete="name" />
            @if ($errors->get('name'))
                <ul class="mt-2 space-y-1 text-sm text-rose-600">
                    @foreach ($errors->get('name') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <label class="form-label" for="email">ID Akun</label>
            <input id="email" name="email" type="text" class="form-input" value="{{ old('email', $user->email) }}" required autocomplete="username" inputmode="numeric" />
            <p class="mt-1.5 text-xs text-slate-400">ID akun hanya boleh berupa angka.</p>
            @if ($errors->get('email'))
                <ul class="mt-2 space-y-1 text-sm text-rose-600">
                    @foreach ($errors->get('email') as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                    ID akun belum diverifikasi.
                    <button form="send-verification" class="ml-1 font-semibold underline underline-offset-2 hover:text-amber-900">
                        Kirim ulang verifikasi
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-semibold text-emerald-700">Link verifikasi telah dikirim ke akun Anda.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4 border-t border-slate-100 pt-4">
            <button type="submit" class="button button-primary">Simpan Perubahan</button>

            @if (session('status') === 'profile-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm font-medium text-blue-600"
                >Tersimpan!</span>
            @endif
        </div>
    </form>
</section>
