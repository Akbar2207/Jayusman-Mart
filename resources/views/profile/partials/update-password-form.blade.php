<section>

<header>
    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
        <i class="fas fa-key text-indigo-500"></i>
        Ubah Password
    </h2>

    <p class="mt-2 text-sm text-gray-600">
        Demi keamanan akun Jayusman Mart, gunakan password yang kuat dan mudah Anda ingat.
    </p>
</header>

<form method="POST"
      action="{{ route('password.update') }}"
      class="mt-6 space-y-6">

    @csrf
    @method('PUT')

    <!-- PASSWORD LAMA -->
    <div>

        <x-input-label
            for="update_password_current_password"
            value="Password Saat Ini" />

        <x-text-input
            id="update_password_current_password"
            name="current_password"
            type="password"
            class="mt-2 block w-full"
            autocomplete="current-password"
            placeholder="Masukkan password saat ini" />

        <x-input-error
            :messages="$errors->updatePassword->get('current_password')"
            class="mt-2" />

    </div>

    <!-- PASSWORD BARU -->
    <div>

        <x-input-label
            for="update_password_password"
            value="Password Baru" />

        <x-text-input
            id="update_password_password"
            name="password"
            type="password"
            class="mt-2 block w-full"
            autocomplete="new-password"
            placeholder="Masukkan password baru" />

        <x-input-error
            :messages="$errors->updatePassword->get('password')"
            class="mt-2" />

    </div>

    <!-- KONFIRMASI PASSWORD -->
    <div>

        <x-input-label
            for="update_password_password_confirmation"
            value="Konfirmasi Password Baru" />

        <x-text-input
            id="update_password_password_confirmation"
            name="password_confirmation"
            type="password"
            class="mt-2 block w-full"
            autocomplete="new-password"
            placeholder="Masukkan kembali password baru" />

        <x-input-error
            :messages="$errors->updatePassword->get('password_confirmation')"
            class="mt-2" />

    </div>

    <!-- BUTTON -->
    <div class="flex items-center gap-4">

        <button
            type="submit"
            class="inline-flex items-center px-5 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">

            <i class="fas fa-save mr-2"></i>
            Simpan Perubahan

        </button>

        @if (session('status') === 'password-updated')

            <p
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 2500)"
                class="text-sm text-green-600 font-medium">

                <i class="fas fa-check-circle mr-1"></i>
                Password berhasil diperbarui.

            </p>

        @endif

    </div>

</form>

</section>
