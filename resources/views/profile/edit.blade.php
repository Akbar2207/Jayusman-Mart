<x-app-layout>

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
        <i class="fas fa-user-cog text-indigo-500"></i>
        Pengaturan Akun
    </h1>
    <p class="text-sm text-gray-500 mt-1">
        Kelola informasi profil, keamanan akun, dan pengaturan akses sistem.
    </p>
</div>

<div class="space-y-6">

    <!-- Informasi Akun -->
    <div class="bg-white shadow-sm border border-gray-100 rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
            <h2 class="font-bold text-gray-800 flex items-center gap-2">
                <i class="fas fa-id-card text-indigo-500"></i>
                Informasi Profil
            </h2>
        </div>

        <div class="p-6">
            @include('profile.partials.update-profile-information-form')
        </div>
    </div>

    <!-- Khusus Owner dan Manager -->
    @if(in_array(auth()->user()->role, ['owner', 'manager']))

        <!-- Keamanan Akun -->
        <div class="bg-white shadow-sm border border-gray-100 rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-shield-alt text-green-500"></i>
                    Keamanan Akun
                </h2>
            </div>

            <div class="p-6">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <!-- Riwayat Password -->
        <div class="bg-white shadow-sm border border-gray-100 rounded-xl overflow-hidden">

            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50">
                <h2 class="font-bold text-gray-800 flex items-center gap-2">
                    <i class="fas fa-history text-blue-500"></i>
                    Riwayat Perubahan Password
                </h2>
            </div>

            <div class="p-6">

                @php
                    $histories = \App\Models\RiwayatPassword::where('user_id', auth()->id())
                                    ->latest()
                                    ->get();
                @endphp

                @if($histories->count())

                    <div class="space-y-3">

                        @foreach($histories as $history)

                            <div class="flex items-center gap-4 p-4 rounded-lg border border-gray-200 bg-gray-50">

                                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                    <i class="fas fa-key text-blue-600"></i>
                                </div>

                                <div>
                                    <p class="font-semibold text-gray-900">
                                        Password berhasil diperbarui
                                    </p>

                                    <p class="text-xs text-gray-500">
                                        {{ $history->created_at->format('d F Y - H:i:s') }} WIB
                                    </p>
                                </div>

                            </div>

                        @endforeach

                    </div>

                @else

                    <div class="text-center py-8">

                        <i class="fas fa-history text-4xl text-gray-300 mb-3"></i>

                        <p class="text-gray-500">
                            Belum ada riwayat perubahan password.
                        </p>

                    </div>

                @endif

            </div>

        </div>

        <!-- Hapus Akun -->
        <div class="bg-red-50 border border-red-200 rounded-xl overflow-hidden">

            <div class="px-6 py-4 border-b border-red-100">
                <h2 class="font-bold text-red-700 flex items-center gap-2">
                    <i class="fas fa-trash-alt"></i>
                    Zona Berbahaya
                </h2>
            </div>

            <div class="p-6">
                @include('profile.partials.delete-user-form')
            </div>

        </div>

    @else

        <!-- Informasi untuk Kasir, Supervisor, Gudang -->
        <div class="bg-yellow-50 border-l-4 border-yellow-400 rounded-r-xl p-5">

            <h3 class="font-bold text-yellow-800 flex items-center gap-2 mb-2">
                <i class="fas fa-lock"></i>
                Akses Keamanan Dibatasi
            </h3>

            <p class="text-sm text-yellow-700">
                Demi menjaga keamanan sistem dan mencegah penyalahgunaan akun,
                fitur perubahan password dan penghapusan akun hanya dapat
                dilakukan oleh <b>Manager</b> atau <b>Owner</b>.
            </p>

            <p class="text-sm text-yellow-600 mt-2">
                Jika Anda mengalami kendala login atau ingin mengganti password,
                silakan hubungi atasan atau administrator sistem.
            </p>

        </div>

    @endif

</div>

</x-app-layout>
