<section>

<header>
    <h2 class="text-lg font-bold text-gray-900 flex items-center gap-2">
        <i class="fas fa-user-circle text-indigo-500"></i>
        Informasi Profil
    </h2>

    <p class="mt-2 text-sm text-gray-600">
        Perbarui informasi akun Anda yang digunakan untuk mengakses sistem Jayusman Mart.
    </p>
</header>

<form method="POST"
      action="{{ route('profile.update') }}"
      class="mt-6 space-y-6">

    @csrf
    @method('PATCH')

    <!-- NAMA -->
    <div>

        <x-input-label
            for="name"
            value="Nama Lengkap" />

        <x-text-input
            id="name"
            name="name"
            type="text"
            class="mt-2 block w-full"
            :value="old('name', $user->name)"
            required
            autofocus
            autocomplete="name"
            placeholder="Masukkan nama lengkap" />

        <x-input-error
            class="mt-2"
            :messages="$errors->get('name')" />

    </div>

    <!-- EMAIL -->
    <div>

        <x-input-label
            for="email"
            value="Alamat Email" />

        <x-text-input
            id="email"
            name="email"
            type="email"
            class="mt-2 block w-full"
            :value="old('email', $user->email)"
            required
            autocomplete="username"
            placeholder="Masukkan alamat email" />

        <x-input-error
            class="mt-2"
            :messages="$errors->get('email')" />

    </div>

    <!-- ROLE -->
    @if(isset($user->role))
    <div>

        <label class="block text-sm font-medium text-gray-700 mb-2">
            Hak Akses
        </label>

        <div class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-3">

            @if($user->role == 'owner')
                <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                    Owner
                </span>
            @elseif($user->role == 'manager')
                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                    Manager
                </span>
            @elseif($user->role == 'supervisor')
                <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                    Supervisor
                </span>
            @elseif($user->role == 'kasir')
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                    Kasir
                </span>
            @elseif($user->role == 'gudang')
                <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold uppercase">
                    Gudang
                </span>
            @endif

        </div>

    </div>
    @endif

    <!-- CABANG -->
    @if(isset($user->cabang))
    <div>

        <label class="block text-sm font-medium text-gray-700 mb-2">
            Penempatan Cabang
        </label>

        <div class="bg-gray-50 border border-gray-200 rounded-lg px-4 py-3 text-gray-700">

            <i class="fas fa-store text-indigo-500 mr-2"></i>

            {{ $user->cabang->nama }}

        </div>

    </div>
    @endif

    <!-- BUTTON -->
    <div class="flex items-center gap-4">

        <button
            type="submit"
            class="inline-flex items-center px-5 py-2.5 bg-indigo-600 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">

            <i class="fas fa-save mr-2"></i>
            Simpan Perubahan

        </button>

        @if (session('status') === 'profile-updated')

            <p
                x-data="{ show: true }"
                x-show="show"
                x-transition
                x-init="setTimeout(() => show = false, 2500)"
                class="text-sm text-green-600 font-medium">

                <i class="fas fa-check-circle mr-1"></i>
                Profil berhasil diperbarui.

            </p>

        @endif

    </div>

</form>

</section>
