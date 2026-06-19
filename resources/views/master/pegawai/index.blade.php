<x-app-layout>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="mb-8 flex flex-col md:flex-row md:justify-between md:items-center gap-4">

    <div>

        <h1 class="text-3xl font-bold text-slate-800 flex items-center gap-3">

            <i class="fas fa-users text-emerald-600"></i>

            Kelola Akun Pegawai

        </h1>

        <p class="text-slate-500 mt-2">

            Manajemen akun pengguna dan hak akses pada sistem

            <span class="font-semibold text-emerald-600">

                Jayusman Mart

            </span>

        </p>

    </div>

    <a href="{{ route('master.pegawai.create') }}"
       class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl font-medium transition flex items-center gap-2 shadow">

        <i class="fas fa-user-plus"></i>

        Tambah Pegawai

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

@if(session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Peringatan',
                text: '{{ session('error') }}'
            });
        });
    </script>
@endif

<div class="bg-white rounded-2xl shadow-lg overflow-hidden">

    <div class="bg-emerald-600 text-white px-6 py-4">

        <h3 class="font-semibold text-lg">

            Daftar Pegawai Jayusman Mart

        </h3>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full">

            <thead class="bg-slate-50">

                <tr>

                    <th class="px-6 py-4 text-center text-xs font-bold uppercase text-slate-500">
                        No
                    </th>

                    <th class="px-6 py-4 text-left text-xs font-bold uppercase text-slate-500">
                        Pegawai
                    </th>

                    <th class="px-6 py-4 text-center text-xs font-bold uppercase text-slate-500">
                        Role
                    </th>

                    <th class="px-6 py-4 text-center text-xs font-bold uppercase text-slate-500">
                        Cabang
                    </th>

                    <th class="px-6 py-4 text-center text-xs font-bold uppercase text-slate-500">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($pegawais as $index => $pegawai)

                <tr class="border-b hover:bg-slate-50 transition">

                    <td class="px-6 py-4 text-center font-bold text-slate-700">
                        {{ $index + 1 }}
                    </td>

                    <td class="px-6 py-4">

                        <div class="flex items-center gap-3">

                            <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">

                                <i class="fas fa-user text-emerald-600"></i>

                            </div>

                            <div>

                                <p class="font-semibold text-slate-800">
                                    {{ $pegawai->name }}
                                </p>

                                <p class="text-xs text-slate-500">
                                    {{ $pegawai->email }}
                                </p>

                            </div>

                        </div>

                    </td>

                    <td class="px-6 py-4 text-center">

                        @if($pegawai->role == 'owner')
                            <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-xs font-bold">
                                OWNER
                            </span>

                        @elseif($pegawai->role == 'manager')
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">
                                MANAGER
                            </span>

                        @elseif($pegawai->role == 'supervisor')
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs font-bold">
                                SUPERVISOR
                            </span>

                        @elseif($pegawai->role == 'kasir')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-bold">
                                KASIR
                            </span>

                        @elseif($pegawai->role == 'gudang')
                            <span class="bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-xs font-bold">
                                GUDANG
                            </span>

                        @endif

                    </td>

                    <td class="px-6 py-4 text-center text-slate-700 font-medium">

                        {{ $pegawai->cabang ? $pegawai->cabang->nama : 'Pusat' }}

                    </td>

                    <td class="px-6 py-4">

                        <div class="flex justify-center gap-2">

                            <a href="{{ route('master.pegawai.edit', $pegawai->id) }}"
                               class="bg-blue-100 text-blue-600 hover:bg-blue-200 p-2 rounded-lg transition"
                               title="Edit Pegawai">

                                <i class="fas fa-edit"></i>

                            </a>

                            <form id="form-hapus-{{ $pegawai->id }}"
                                  action="{{ route('master.pegawai.destroy', $pegawai->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button type="button"
                                        onclick="konfirmasiHapus({{ $pegawai->id }}, '{{ $pegawai->name }}')"
                                        class="bg-red-100 text-red-600 hover:bg-red-200 p-2 rounded-lg transition"
                                        title="Hapus Pegawai">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="5" class="text-center py-16">

                        <i class="fas fa-users text-5xl text-slate-300 mb-4 block"></i>

                        <p class="text-slate-400 text-lg">

                            Belum ada data pegawai

                        </p>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>
    function konfirmasiHapus(id, namaPegawai) {

        Swal.fire({
            title: 'Hapus Pegawai?',
            text: 'Yakin ingin menghapus akun ' + namaPegawai + '?',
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
