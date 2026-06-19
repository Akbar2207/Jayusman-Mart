<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Jayusman Mart</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="bg-slate-100 min-h-screen">

<div class="min-h-screen flex">

<!-- PANEL KIRI -->
<div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-emerald-700 via-emerald-600 to-teal-800 items-center justify-center">

    <div class="text-center text-white px-12">

        <div class="mb-8">
            <i class="fas fa-store text-8xl"></i>
        </div>

        <h1 class="text-5xl font-bold mb-4">
            JAYUSMAN MART
        </h1>

        <h2 class="text-2xl font-light mb-6">
            Sistem Informasi Mini Market Multi Cabang
        </h2>

        <p class="text-lg opacity-90 max-w-md mx-auto leading-relaxed">
            Kelola stok sembako, transaksi penjualan,
            gudang, dan seluruh cabang mini market
            secara terintegrasi dalam satu sistem.
        </p>

        <div class="mt-10 grid grid-cols-2 gap-4 text-sm max-w-lg mx-auto">

            <div class="bg-white/10 backdrop-blur rounded-xl p-4">
                <i class="fas fa-cash-register text-2xl mb-2"></i>
                <p>Transaksi Kasir</p>
            </div>

            <div class="bg-white/10 backdrop-blur rounded-xl p-4">
                <i class="fas fa-boxes-stacked text-2xl mb-2"></i>
                <p>Manajemen Stok</p>
            </div>

            <div class="bg-white/10 backdrop-blur rounded-xl p-4">
                <i class="fas fa-warehouse text-2xl mb-2"></i>
                <p>Gudang Cabang</p>
            </div>

            <div class="bg-white/10 backdrop-blur rounded-xl p-4">
                <i class="fas fa-chart-line text-2xl mb-2"></i>
                <p>Laporan Penjualan</p>
            </div>

        </div>

    </div>

</div>

<!-- PANEL KANAN -->
<div class="w-full lg:w-1/2 flex items-center justify-center p-6">

    <div class="w-full max-w-md">

        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            <div class="px-8 pt-8 text-center">

                <div class="w-20 h-20 mx-auto rounded-full bg-emerald-100 flex items-center justify-center mb-4">
                    <i class="fas fa-user-plus text-3xl text-emerald-600"></i>
                </div>

                <h2 class="text-3xl font-bold text-slate-800">
                    Buat Akun Baru
                </h2>

                <p class="text-slate-500 mt-2">
                    Daftarkan akun untuk mengakses sistem
                </p>

            </div>

            <div class="p-8">

                @if ($errors->any())
                    <div class="mb-5 bg-red-100 border border-red-300 text-red-700 rounded-xl p-3">
                        <ul class="text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-4">

                        <label class="block mb-2 text-sm font-semibold text-slate-700">
                            Nama Lengkap
                        </label>

                        <div class="relative">
                            <i class="fas fa-user absolute left-4 top-4 text-slate-400"></i>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                required
                                autofocus
                                placeholder="Masukkan nama lengkap"
                                class="w-full pl-11 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="block mb-2 text-sm font-semibold text-slate-700">
                            Email
                        </label>

                        <div class="relative">
                            <i class="fas fa-envelope absolute left-4 top-4 text-slate-400"></i>

                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                required
                                placeholder="Masukkan email"
                                class="w-full pl-11 pr-4 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">
                        </div>

                    </div>

                    <div class="mb-4">

                        <label class="block mb-2 text-sm font-semibold text-slate-700">
                            Password
                        </label>

                        <div class="relative">

                            <i class="fas fa-lock absolute left-4 top-4 text-slate-400"></i>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                required
                                placeholder="Masukkan password"
                                class="w-full pl-11 pr-12 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">

                            <button type="button"
                                    onclick="togglePassword('password')"
                                    class="absolute right-4 top-3 text-slate-500">

                                <i id="togglePasswordIcon" class="fas fa-eye"></i>

                            </button>

                        </div>

                    </div>

                    <div class="mb-6">

                        <label class="block mb-2 text-sm font-semibold text-slate-700">
                            Konfirmasi Password
                        </label>

                        <div class="relative">

                            <i class="fas fa-lock absolute left-4 top-4 text-slate-400"></i>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                required
                                placeholder="Ulangi password"
                                class="w-full pl-11 pr-12 py-3 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none">

                            <button type="button"
                                    onclick="togglePassword('password_confirmation')"
                                    class="absolute right-4 top-3 text-slate-500">

                                <i id="toggleConfirmIcon" class="fas fa-eye"></i>

                            </button>

                        </div>

                    </div>

                    <button
                        type="submit"
                        class="w-full bg-emerald-600 hover:bg-emerald-700 text-white py-3 rounded-xl font-bold transition duration-300 shadow-lg">

                        Daftar

                    </button>

                </form>

                <div class="mt-6 text-center border-t pt-5">

                    <p class="text-sm text-slate-600 mb-3">
                        Sudah punya akun?
                    </p>

                    <a href="{{ route('login') }}"
                       class="inline-block w-full bg-slate-100 hover:bg-slate-200 text-emerald-700 font-semibold py-3 rounded-xl transition">

                        Login Sekarang

                    </a>

                </div>

            </div>

        </div>

        <p class="text-center text-slate-500 text-xs mt-5">
            © 2026 Jayusman Mart | Sistem Informasi Mini Market Multi Cabang | Kelompok 8
        </p>

    </div>

</div>

</div>

<script>
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);

    const icon = fieldId === 'password'
        ? document.getElementById('togglePasswordIcon')
        : document.getElementById('toggleConfirmIcon');

    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>

</body>
</html>
