<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Lupa Password?</h2>
        <p class="mt-1 text-sm text-slate-500">Masukkan email `@student.uksw.edu` Anda dan sistem akan mengirimkan link reset password.</p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <div>
            <label class="form-label" for="email">Email Student UKSW</label>
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus placeholder="nama@student.uksw.edu" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <button type="submit" class="button button-primary w-full justify-center py-3 text-base">
            Kirim Link Reset Password
        </button>

        <p class="text-center text-sm text-slate-500">
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-800">← Kembali ke halaman masuk</a>
        </p>
    </form>
</x-guest-layout>
