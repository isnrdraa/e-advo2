<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-900">Konfirmasi Password</h2>
        <p class="mt-1 text-sm text-slate-500">Ini adalah area aman. Konfirmasi password Anda sebelum melanjutkan.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf

        <div>
            <label class="form-label" for="password">Password</label>
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password Anda" />
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <button type="submit" class="button button-primary w-full justify-center py-3 text-base">
            Konfirmasi
        </button>
    </form>
</x-guest-layout>
