
<section class="space-y-6">
    <header>
        <h2 class="text-lg font-medium" style="color: #d16b85;">
            Hapus Akun
        </h2>

        <p class="mt-1 text-sm text-muted">
            Jika akun dihapus, seluruh data dan informasi akun kamu
            akan terhapus secara permanen. Pastikan kamu sudah
            menyimpan informasi penting sebelum melanjutkan.
        </p>
    </header>

    <button type="button"
        class="btn"
        style="background-color: #f5d5dc; color: #a33d59; border-radius: 20px;"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')">
        Hapus Akun
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-4">
            @csrf
            @method('delete')

            <h2 class="text-lg font-medium" style="color: #d16b85;">
                Apakah kamu yakin ingin menghapus akun?
            </h2>

            <p class="mt-2 text-sm text-muted">
                Penghapusan akun bersifat permanen dan seluruh data
                akan dihapus. Masukkan password untuk mengonfirmasi
                penghapusan akun.
            </p>

            <div class="mt-4">
                <x-input-label for="password" value="Password" />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-1 block w-full"
                    placeholder="Masukkan password kamu"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <button type="button"
                    class="btn btn-secondary"
                    x-on:click="$dispatch('close')">
                    Batal
                </button>

                <button type="submit"
                    class="btn"
                    style="background-color: #d16b85; color: white;">
                    Ya, Hapus Akun
                </button>
            </div>
        </form>
    </x-modal>
</section>
