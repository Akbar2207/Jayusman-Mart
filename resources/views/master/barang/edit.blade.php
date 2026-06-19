<x-app-layout>

<div class="mb-8 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

    <div>

        <h1 class="text-3xl font-bold text-slate-800 flex items-center gap-3">

            <i class="fas fa-pen-to-square text-emerald-600"></i>

            Edit Data Barang

        </h1>

        <p class="text-slate-500 mt-2">

            Perbarui informasi produk:
            <span class="font-semibold text-slate-700">
                {{ $barang->nama }}
            </span>

        </p>

    </div>

    <a href="{{ route('master.barang') }}"
       class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-5 py-3 rounded-xl font-medium transition flex items-center gap-2">

        <i class="fas fa-arrow-left"></i>

        Kembali

    </a>

</div>

<div class="max-w-3xl bg-white rounded-2xl shadow-lg overflow-hidden">

    <div class="bg-emerald-600 text-white px-6 py-4">

        <h3 class="font-semibold text-lg">

            Form Edit Barang

        </h3>

    </div>

    <div class="p-6">

        <form action="{{ route('master.barang.update', $barang->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-5">

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Kode Barang

                </label>

                <input type="text"
                       name="kode_barang"
                       value="{{ old('kode_barang', $barang->kode_barang) }}"
                       required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                @error('kode_barang')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <div class="mb-5">

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Nama Barang

                </label>

                <input type="text"
                       name="nama"
                       value="{{ old('nama', $barang->nama) }}"
                       required
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                @error('nama')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <div class="mb-5">

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Satuan

                </label>

                <input type="text"
                       name="satuan"
                       value="{{ old('satuan', $barang->satuan) }}"
                       required
                       placeholder="Contoh: Pcs, Kg, Liter, Dus"
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                @error('satuan')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <div class="mb-6">

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Harga Jual (Rp)

                </label>

                <input type="number"
                       name="harga"
                       value="{{ old('harga', $barang->harga) }}"
                       required
                       min="0"
                       class="w-full border border-emerald-300 bg-emerald-50 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                <p class="text-xs text-emerald-600 mt-2">

                    <i class="fas fa-circle-info"></i>

                    Perubahan harga akan tercatat atas nama
                    {{ Auth::user()->name }}

                </p>

                @error('harga')
                    <p class="text-red-500 text-sm mt-1">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            <div class="border-t pt-5 flex gap-3">

                <button type="submit"
                        class="bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-xl font-semibold transition flex items-center gap-2">

                    <i class="fas fa-save"></i>

                    Simpan Perubahan

                </button>

                <a href="{{ route('master.barang') }}"
                   class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-6 py-3 rounded-xl font-semibold transition">

                    Batal

                </a>

            </div>

        </form>

    </div>

</div>

</x-app-layout>
