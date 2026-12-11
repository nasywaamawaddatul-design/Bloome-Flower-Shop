
<section>
    <header>
        <h2 class="text-lg font-medium" style="color: #8e5a9e;">
            Ubah Password
        </h2>

        <p class="mt-1 text-sm text-muted">
            Gunakan password yang kuat untuk menjaga keamanan akun kamu.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-4">
        @csrf
        @method('put')

        <div class="mb-3">
            <x-input-label for="update_password_current_password" value="Password Saat Ini" />
            <x-text-input id="update_password_current_password"
                name="current_password" type="password"
                class="mt-1 block w-full"
                autocomplete="current-password" />
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
        </div>

        <div class="mb-3">
            <x-input-label for="update_password_password" value="Password Baru" />
            <x-text-input id="update_password_password"
                name="password" type="password"
                class="mt-1 block w-full"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
        </div>

        <div class="mb-3">
            <x-input-label for="update_password_password_confirmation" value="Konfirmasi Password Baru" />
            <x-text-input id="update_password_password_confirmation"
                name="password_confirmation" type="password"
                class="mt-1 block w-full"
                autocomplete="new-password" />
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn"
                style="background-color: #d8b4e2; color: #4b3157; border-radius: 20px;">
                Simpan Password
            </button>

            @if (session('status') === 'password-updated')
                <p class="text-sm text-success mb-0">
                    Password berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>
