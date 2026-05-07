<section x-data="{ confirmModal: false }">
    <div class="flex items-start justify-between gap-3">
        <div>
            <h2 class="panel-title text-rose-700">Hapus Akun</h2>
            <p class="panel-subtitle">Setelah akun dihapus, semua data akan hilang secara permanen.</p>
        </div>
        <button type="button" @click="confirmModal = true" class="button button-danger shrink-0">
            Hapus Akun
        </button>
    </div>

    <div x-cloak x-show="confirmModal" x-transition.opacity class="modal-shell">
        <div @click="confirmModal = false" class="modal-backdrop"></div>
        <div class="modal-card max-w-lg">
            <div class="mb-4">
                <h2 class="panel-title text-rose-700">Konfirmasi Hapus Akun</h2>
                <p class="panel-subtitle mt-0.5">Tindakan ini tidak dapat dibatalkan. Masukkan password untuk konfirmasi.</p>
            </div>

            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-3">
                @csrf
                @method('delete')

                <div>
                    <label class="form-label" for="delete_password">Password</label>
                    <input id="delete_password" name="password" type="password" class="form-input" placeholder="Password Anda" />
                    @if ($errors->userDeletion->get('password'))
                        <p class="mt-1 text-xs text-rose-600">{{ $errors->userDeletion->get('password')[0] }}</p>
                    @endif
                </div>

                <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" @click="confirmModal = false" class="button button-secondary">Batal</button>
                    <button type="submit" class="button button-danger">Ya, Hapus Akun</button>
                </div>
            </form>
        </div>
    </div>
</section>
