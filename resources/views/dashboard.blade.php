<x-app-layout>

<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-900">
        Selamat Datang, {{ Auth::user()->name }}
    </h1>

    <p class="text-gray-500 mt-2">
        Anda berhasil masuk ke Sistem Informasi Multi Cabang Jayusman Mart.
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Role</p>
                <h3 class="text-xl font-bold text-gray-900 mt-1">
                    {{ ucfirst(Auth::user()->role) }}
                </h3>
            </div>

            <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center">
                <i class="fas fa-user-shield text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Cabang</p>
                <h3 class="text-xl font-bold text-gray-900 mt-1">
                    {{ Auth::user()->cabang->nama ?? 'Pusat' }}
                </h3>
            </div>

            <div class="w-12 h-12 rounded-full bg-green-100 flex items-center justify-center">
                <i class="fas fa-store text-green-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Tanggal</p>
                <h3 class="text-lg font-bold text-gray-900 mt-1">
                    {{ now()->format('d M Y') }}
                </h3>
            </div>

            <div class="w-12 h-12 rounded-full bg-yellow-100 flex items-center justify-center">
                <i class="fas fa-calendar text-yellow-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Status</p>
                <h3 class="text-xl font-bold text-green-600 mt-1">
                    Online
                </h3>
            </div>

            <div class="w-12 h-12 rounded-full bg-emerald-100 flex items-center justify-center">
                <i class="fas fa-check-circle text-emerald-600"></i>
            </div>
        </div>
    </div>

</div>

<div class="mt-8 bg-white rounded-xl shadow-sm border border-gray-100 p-8">

    <div class="text-center">

        <div class="w-20 h-20 mx-auto bg-indigo-100 rounded-full flex items-center justify-center mb-4">
            <i class="fas fa-shopping-cart text-3xl text-indigo-600"></i>
        </div>

        <h2 class="text-2xl font-bold text-gray-800 mb-2">
            Jayusman Mart
        </h2>

        <p class="text-gray-500 max-w-2xl mx-auto">
            Sistem Informasi Mini Market Multi Cabang untuk mengelola
            transaksi, stok barang, pegawai, laporan penjualan,
            audit stok, dan monitoring seluruh cabang secara terintegrasi.
        </p>

    </div>

</div>

</x-app-layout>
