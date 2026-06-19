<x-app-layout>

<div class="mb-8 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

    <div>

        <h1 class="text-3xl font-bold text-slate-800 flex items-center gap-3">

            <i class="fas fa-box-open text-emerald-600"></i>

            Tambah Barang Baru

        </h1>

        <p class="text-slate-500 mt-2">

            Tambahkan produk baru ke sistem Jayusman Mart.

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

            Form Data Barang

        </h3>

    </div>

    <div class="p-6">

        <form action="{{ route('master.barang.store') }}"
              method="POST">

            @csrf

            <div class="mb-5">

                <label class="block text-sm font-semibold text-slate-700 mb-2">

                    Kode Barang

                </label>

                <input type="text"
                       name="kode_barang"
                       value="{{ old('kode_barang') }}"
                       required
                       placeholder="Contoh : BRG001"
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
                       value="{{ old('nama') }}"
                       required
                       placeholder="Contoh : Beras Premium 5 Kg"
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                @error('nama')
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
                       value="{{ old('harga') }}"
                       required
                       min="0"
                       placeholder="Contoh : 75000"
                       class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">

                <p class="text-xs text-slate-500 mt-2">

                    Masukkan angka tanpa titik atau koma.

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

                    Simpan Barang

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
