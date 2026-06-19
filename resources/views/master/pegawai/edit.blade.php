<x-app-layout>

<div class="mb-8 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

    <div>

        <h1 class="text-3xl font-bold text-slate-800 flex items-center gap-3">

            <i class="fas fa-user-pen text-emerald-600"></i>

            Edit Akun Pegawai

        </h1>

        <p class="text-slate-500 mt-2">

            Perbarui data akun pegawai:

            <span class="font-semibold text-slate-700">

                {{ $pegawai->name }}

            </span>

        </p>

    </div>

    <a href="{{ route('master.pegawai') }}"
       class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-5 py-3 rounded-xl font-medium transition flex items-center gap-2">

        <i class="fas fa-arrow-left"></i>

        Kembali

    </a>

</div>

<div class="max-w-4xl bg-white rounded-2xl shadow-lg overflow-hidden">

    <div class="bg-emerald-600 text-white px-6 py-4">

        <h3 class="font-semibold text-lg">

            Form Edit Pegawai

        </h3>

    </div>

    <div class="p-6">

        <form action="{{ route('master.pegawai.update', $pegawai->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-5">

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Nama Lengkap

                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $pegawai->name) }}"
                       required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-5">

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Email

                </label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $pegawai->email) }}"
                       required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-5">

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Hak Akses (Role)

                </label>

                <select name="role"
                        required
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                    @if(auth()->user()->role === 'owner')
                        <option value="owner" {{ old('role',$pegawai->role) == 'owner' ? 'selected' : '' }}>
                            Owner
                        </option>
                    @endif

                    <option value="manager" {{ old('role',$pegawai->role) == 'manager' ? 'selected' : '' }}>
                        Manager
                    </option>

                    <option value="supervisor" {{ old('role',$pegawai->role) == 'supervisor' ? 'selected' : '' }}>
                        Supervisor
                    </option>

                    <option value="kasir" {{ old('role',$pegawai->role) == 'kasir' ? 'selected' : '' }}>
                        Kasir
                    </option>

                    <option value="gudang" {{ old('role',$pegawai->role) == 'gudang' ? 'selected' : '' }}>
                        Gudang
                    </option>

                </select>

                @error('role')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-6">

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Penempatan Cabang

                </label>

                <select name="cabang_id"
                        class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                    @if(auth()->user()->role === 'owner')

                        <option value="">
                            Pusat (Khusus Owner)
                        </option>

                    @endif

                    @foreach($cabangs as $cabang)

                        <option value="{{ $cabang->id }}"
                            {{ old('cabang_id',$pegawai->cabang_id) == $cabang->id ? 'selected' : '' }}>

                            {{ $cabang->nama }} - {{ $cabang->kota }}

                        </option>

                    @endforeach

                </select>

                @if(auth()->user()->role === 'owner')

                    <p class="text-xs text-slate-500 mt-2">

                        Owner dapat mengakses seluruh cabang.

                    </p>

                @endif

                @error('cabang_id')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

            </div>

            <!-- RESET PASSWORD -->

            <div class="border-t pt-6 mt-6">

                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2 mb-2">

                    <i class="fas fa-key text-yellow-500"></i>

                    Reset Password

                </h3>

                <p class="text-sm text-slate-500 mb-5">

                    Kosongkan jika tidak ingin mengubah password pegawai ini.

                </p>

                <div class="grid md:grid-cols-2 gap-5">

                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">

                            Password Baru

                        </label>

                        <input type="password"
                               name="password"
                               placeholder="Minimal 8 karakter"
                               class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-slate-50 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror

                    </div>

                    <div>

                        <label class="block text-sm font-semibold text-slate-700 mb-2">

                            Konfirmasi Password Baru

                        </label>

                        <input type="password"
                               name="password_confirmation"
                               placeholder="Ulangi password baru"
                               class="w-full border border-slate-300 rounded-xl px-4 py-3 bg-slate-50 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                    </div>

                </div>

            </div>

            <div class="border-t pt-5 mt-6 flex gap-3">

                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition flex items-center gap-2">

                    <i class="fas fa-save"></i>

                    Simpan Perubahan

                </button>

                <a href="{{ route('master.pegawai') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-3 rounded-xl font-semibold transition">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

</x-app-layout>
