<section class="space-y-6">

<header>
    <h2 class="text-lg font-bold text-red-600 flex items-center gap-2">
        <i class="fas fa-exclamation-triangle"></i>
        Hapus Akun
    </h2>

    <p class="mt-2 text-sm text-gray-600">
        Menghapus akun akan menghilangkan akses ke sistem Jayusman Mart secara permanen.
        Semua data yang terkait dengan akun ini tidak dapat dikembalikan setelah proses penghapusan dilakukan.
    </p>
</header>

<button
    x-data=""
    x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
    class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">

    <i class="fas fa-trash-alt mr-2"></i>
    Hapus Akun

</button>

<x-modal
    name="confirm-user-deletion"
    :show="$errors->userDeletion->isNotEmpty()"
    focusable>

    <form method="POST"
          action="{{ route('profile.destroy') }}"
          class="p-6">

        @csrf
        @method('DELETE')

        <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
            <i class="fas fa-exclamation-circle text-red-500"></i>
            Konfirmasi Hapus Akun
        </h2>

        <p class="mt-2 text-sm text-gray-600">
            Apakah Anda yakin ingin menghapus akun ini?
            Tindakan ini bersifat permanen dan seluruh akses akun akan dihapus dari sistem.
        </p>

        <div class="mt-6">

            <x-input-label
                for="password"
                value="Masukkan Password Anda"
            />

            <x-text-input
                id="password"
                name="password"
                type="password"
                class="mt-2 block w-full"
                placeholder="Masukkan password untuk konfirmasi"
            />

            <x-input-error
                :messages="$errors->userDeletion->get('password')"
                class="mt-2"
            />

        </div>

        <div class="mt-6 flex justify-end gap-3">

            <x-secondary-button
                x-on:click="$dispatch('close')">

                Batal

            </x-secondary-button>

            <x-danger-button>

                Hapus Akun

            </x-danger-button>

        </div>

    </form>

</x-modal>

</section>
