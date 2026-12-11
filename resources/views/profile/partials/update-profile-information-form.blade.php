
<section>
    <header>
        <h2 class="text-lg font-medium" style="color: #8e5a9e;">
            Informasi Profil
        </h2>

        <p class="mt-1 text-sm text-muted">
            Perbarui informasi profil dan alamat email akun kamu.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        <div class="mb-3">
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" name="name" type="text"
                class="mt-1 block w-full"
                :value="old('name', $user->name)"
                required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div class="mb-3">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" name="email" type="email"
                class="mt-1 block w-full"
                :value="old('email', $user->email)"
                required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        Alamat email kamu belum diverifikasi.
                    </p>

                    <button form="send-verification"
                        class="btn btn-sm mt-2"
                        style="background-color: #ead8f0; color: #704b7d;">
                        Kirim ulang email verifikasi
                    </button>
                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 text-sm text-success">
                            Link verifikasi baru telah dikirim ke email kamu.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="d-flex align-items-center gap-3">
            <button type="submit" class="btn"
                style="background-color: #d8b4e2; color: #4b3157; border-radius: 20px;">
                Simpan Perubahan
            </button>

            @if (session('status') === 'profile-updated')
                <p class="text-sm text-success mb-0">Perubahan berhasil disimpan.</p>
            @endif
        </div>
    </form>
</section>
