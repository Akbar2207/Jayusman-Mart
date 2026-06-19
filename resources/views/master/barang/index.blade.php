<x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="mb-8 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

    <div>

        <h1 class="text-3xl font-bold text-slate-800 flex items-center gap-3">

            <i class="fas fa-boxes-stacked text-emerald-600"></i>

            Master Data Barang

        </h1>

        <p class="text-slate-500 mt-2">

            Kelola seluruh produk dan barang yang tersedia di Jayusman Mart.

        </p>

    </div>

    <a href="{{ route('master.barang.create') }}"
       class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl shadow-md transition flex items-center gap-2 font-semibold">

        <i class="fas fa-plus"></i>

        Tambah Barang

    </a>

</div>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: '{{ session('success') }}',
                timer: 2000,
                showConfirmButton: false
            });
        });
    </script>
@endif

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">

    <div class="bg-emerald-600 px-6 py-4 text-white">

        <h3 class="font-semibold text-lg">

            Daftar Barang Jayusman Mart

        </h3>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-slate-100">

                <tr>

                    <th class="px-4 py-4 text-center text-xs font-bold uppercase text-slate-600">
                        ID
                    </th>

                    <th class="px-4 py-4 text-left text-xs font-bold uppercase text-slate-600">
                        Kode Barang
                    </th>

                    <th class="px-4 py-4 text-left text-xs font-bold uppercase text-slate-600">
                        Nama Barang
                    </th>

                    <th class="px-4 py-4 text-right text-xs font-bold uppercase text-slate-600">
                        Harga
                    </th>

                    <th class="px-4 py-4 text-center text-xs font-bold uppercase text-slate-600">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($barangs as $barang)

                <tr class="hover:bg-slate-50 transition">

                    <td class="px-4 py-4 text-center font-bold text-slate-700">

                        {{ $barang->id }}

                    </td>

                    <td class="px-4 py-4 text-slate-600">

                        {{ $barang->kode_barang }}

                    </td>

                    <td class="px-4 py-4">

                        <div class="font-semibold text-slate-800">

                            {{ $barang->nama }}

                        </div>

                    </td>

                    <td class="px-4 py-4 text-right font-bold text-emerald-600">

                        Rp {{ number_format($barang->harga,0,',','.') }}

                    </td>

                    <td class="px-4 py-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('master.barang.edit',$barang->id) }}"
                               class="bg-yellow-100 text-yellow-700 hover:bg-yellow-200 px-3 py-2 rounded-lg transition"
                               title="Edit Barang">

                                <i class="fas fa-pen"></i>

                            </a>

                            <form id="form-hapus-{{ $barang->id }}"
                                  action="{{ route('master.barang.destroy',$barang->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="button"
                                        onclick="konfirmasiHapus({{ $barang->id }}, '{{ $barang->nama }}')"
                                        class="bg-red-100 text-red-700 hover:bg-red-200 px-3 py-2 rounded-lg transition"
                                        title="Hapus Barang">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5"
                        class="py-12 text-center text-slate-400">

                        <i class="fas fa-box-open text-5xl mb-4 block"></i>

                        Belum ada data barang yang tersedia.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>

    function konfirmasiHapus(id, namaBarang) {

        Swal.fire({

            title: 'Hapus Barang?',

            text: 'Barang "' + namaBarang + '" akan dihapus dari sistem.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',

            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal'

        }).then((result) => {

            if (result.isConfirmed) {

                document.getElementById('form-hapus-' + id).submit();

            }

        });

    }

</script>

</x-app-layout>
