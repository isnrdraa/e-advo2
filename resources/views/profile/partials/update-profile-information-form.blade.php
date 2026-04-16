<section>
    <div class="mb-4">
        <h2 class="panel-title">Informasi Profil</h2>
        <p class="panel-subtitle">Nama bisa diperbarui sendiri. NIM dan email student mengikuti data akun dan hanya bisa diubah oleh superadmin.</p>
    </div>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-3">
        @csrf
        @method('patch')

        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <label class="form-label" for="nim">NIM</label>
                <input id="nim" type="text" class="form-input bg-slate-50 text-slate-500" value="{{ $user->nim }}" readonly disabled />
            </div>

            <div>
                <label class="form-label" for="name">Nama Lengkap</label>
                <input id="name" name="name" type="text" class="form-input" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                @if ($errors->get('name'))
                    <p class="mt-1 text-xs text-rose-600">{{ $errors->get('name')[0] }}</p>
                @endif
            </div>
        </div>

        <div>
            <label class="form-label" for="email">Email Student UKSW</label>
            <input id="email" type="email" class="form-input bg-slate-50 text-slate-500" value="{{ $user->email }}" readonly disabled />
            <p class="mt-1 text-[11px] text-slate-400">Email selalu mengikuti format `NIM@student.uksw.edu` dan tidak dapat diubah dari halaman ini.</p>

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-700">
                    Email belum diverifikasi.
                    <button form="send-verification" class="ml-1 font-semibold underline underline-offset-2 hover:text-amber-900">
                        Kirim ulang verifikasi
                    </button>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 font-semibold text-emerald-700">Link verifikasi telah dikirim ke email Anda.</p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3 border-t border-slate-100 pt-3">
            <button type="submit" class="button button-primary">Simpan Perubahan</button>

            @if (session('status') === 'profile-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs font-medium text-blue-600"
                >Tersimpan!</span>
            @endif
        </div>
    </form>
</section>
