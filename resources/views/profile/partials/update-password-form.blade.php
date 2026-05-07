<section>
    <div class="mb-4">
        <h2 class="panel-title">Ubah Password</h2>
        <p class="panel-subtitle">Gunakan password yang panjang dan acak untuk keamanan akun.</p>
    </div>

    <form method="post" action="{{ route('password.update') }}" class="space-y-3">
        @csrf
        @method('put')

        <div>
            <label class="form-label" for="update_password_current_password">Password Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password" class="form-input" autocomplete="current-password" />
            @if ($errors->updatePassword->get('current_password'))
                <p class="mt-1 text-xs text-rose-600">{{ $errors->updatePassword->get('current_password')[0] }}</p>
            @endif
        </div>

        <div class="grid gap-3 sm:grid-cols-2">
            <div>
                <label class="form-label" for="update_password_password">Password Baru</label>
                <input id="update_password_password" name="password" type="password" class="form-input" autocomplete="new-password" />
                @if ($errors->updatePassword->get('password'))
                    <p class="mt-1 text-xs text-rose-600">{{ $errors->updatePassword->get('password')[0] }}</p>
                @endif
            </div>

            <div>
                <label class="form-label" for="update_password_password_confirmation">Konfirmasi Password</label>
                <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-input" autocomplete="new-password" />
                @if ($errors->updatePassword->get('password_confirmation'))
                    <p class="mt-1 text-xs text-rose-600">{{ $errors->updatePassword->get('password_confirmation')[0] }}</p>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-3 border-t border-slate-100 pt-3">
            <button type="submit" class="button button-primary">Simpan Password</button>

            @if (session('status') === 'password-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-xs font-medium text-blue-600"
                >Password diperbarui!</span>
            @endif
        </div>
    </form>
</section>
