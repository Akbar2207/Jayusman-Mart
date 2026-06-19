<x-app-layout>

<div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
    <div>
        <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
            <i class="fas fa-eye text-indigo-500"></i>
            Pantau Transaksi Kasir
        </h1>
        <p class="text-sm text-gray-500 mt-1">
            Monitoring transaksi secara real-time dari kasir cabang
            <span class="font-semibold text-gray-700">
                {{ auth()->user()->cabang->nama ?? 'Pusat' }}
            </span>
        </p>
    </div>

    <div class="bg-indigo-50 text-indigo-700 px-4 py-2 rounded-lg text-sm font-semibold">
        Total Transaksi:
        {{ $transaksis->count() }}
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

    <div class="px-6 py-4 border-b border-gray-100 flex items-center gap-2">
        <i class="fas fa-receipt text-indigo-500"></i>
        <h3 class="font-semibold text-gray-800">
            Riwayat Transaksi Cabang
        </h3>
    </div>

    <div class="overflow-x-auto">

        <table class="min-w-full text-sm">

            <thead class="bg-gray-50 border-b border-gray-100">

                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                        Waktu
                    </th>

                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                        Kode Struk
                    </th>

                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                        Kasir
                    </th>

                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase">
                        Detail Barang
                    </th>

                    <th class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase">
                        Total
                    </th>

                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase">
                        Aksi
                    </th>
                </tr>

            </thead>

            <tbody class="divide-y divide-gray-100 bg-white">

                @forelse($transaksis as $trx)

                <tr class="hover:bg-gray-50 transition">

                    <td class="px-6 py-4 whitespace-nowrap text-gray-600">
                        {{ $trx->created_at->format('d M Y') }}
                        <br>
                        <span class="text-xs text-gray-400">
                            {{ $trx->created_at->format('H:i:s') }}
                        </span>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="font-semibold text-indigo-600">
                            {{ $trx->kode_transaksi }}
                        </span>
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full bg-indigo-100 flex items-center justify-center">
                                <i class="fas fa-user text-indigo-500 text-xs"></i>
                            </div>

                            <span class="font-medium text-gray-800">
                                {{ $trx->user->name }}
                            </span>
                        </div>
                    </td>

                    <td class="px-6 py-4">

                        <div class="space-y-1">

                            @foreach($trx->details as $detail)

                                <div class="text-xs bg-gray-100 px-2 py-1 rounded inline-block mr-1">

                                    {{ $detail->barang->nama }}
                                    <span class="font-bold">
                                        x{{ $detail->qty }}
                                    </span>

                                </div>

                            @endforeach

                        </div>

                    </td>

                    <td class="px-6 py-4 text-right whitespace-nowrap">

                        <span class="font-bold text-green-600 text-base">
                            Rp {{ number_format($trx->total_harga, 0, ',', '.') }}
                        </span>

                    </td>

                    <td class="px-6 py-4 text-center whitespace-nowrap">

                        <a href="{{ route('transaksi.struk', $trx->id) }}"
                           target="_blank"
                           class="inline-flex items-center gap-2 px-3 py-2 rounded-lg bg-indigo-50 text-indigo-600 hover:bg-indigo-100 transition text-xs font-semibold">

                            <i class="fas fa-print"></i>
                            Cetak Struk

                        </a>

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6" class="px-6 py-16 text-center">

                        <div class="flex flex-col items-center">

                            <i class="fas fa-receipt text-5xl text-gray-300 mb-4"></i>

                            <h3 class="font-semibold text-gray-600 mb-1">
                                Belum Ada Transaksi
                            </h3>

                            <p class="text-sm text-gray-400">
                                Transaksi dari kasir akan muncul di halaman ini.
                            </p>

                        </div>

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

</x-app-layout>
