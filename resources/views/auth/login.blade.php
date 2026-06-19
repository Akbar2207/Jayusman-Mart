<!DOCTYPE html>

<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Jayusman Mart</title>

<script src="https://cdn.tailwindcss.com"></script>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body class="min-h-screen bg-gradient-to-br from-green-900 via-emerald-800 to-teal-900 overflow-hidden">

<!-- Background -->
<div class="absolute inset-0 overflow-hidden">
    <div class="absolute top-0 left-0 w-96 h-96 bg-white/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-emerald-300/10 rounded-full blur-3xl"></div>
    <div class="absolute top-1/2 left-1/2 w-[300px] h-[300px] bg-white/5 rounded-full blur-2xl -translate-x-1/2 -translate-y-1/2"></div>
</div>

<div class="relative min-h-screen flex items-center justify-center px-4">

    <div class="w-full max-w-md">

        <!-- Logo -->
        <div class="text-center mb-4">

            <div class="w-20 h-20 mx-auto rounded-full bg-white/15 backdrop-blur-xl border border-white/20 flex items-center justify-center shadow-2xl">
                <i class="fas fa-store text-white text-3xl"></i>
            </div>

            <h1 class="text-white text-3xl font-extrabold mt-3 tracking-wide">
                JAYUSMAN MART
            </h1>

            <p class="text-green-100 mt-2">
                Sistem Informasi Mini Market Multi Cabang
            </p>

        </div>

        <!-- Login Card -->
        <div class="bg-white/95 backdrop-blur-xl rounded-3xl shadow-[0_20px_60px_rgba(0,0,0,0.35)] border border-white overflow-hidden">

            <div class="bg-gradient-to-r from-emerald-600 to-green-700 text-white text-center py-1">
                <h2 class="text-2xl font-bold">
                    Selamat Datang
                </h2>

                <p class="text-sm text-green-100 mt-1">
                    Login untuk mengakses sistem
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

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-5">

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
                                autofocus
                                placeholder="Masukkan email"
                                class="w-full pl-11 pr-4 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">

                        </div>

                    </div>

                    <!-- Password -->
                    <div class="mb-5">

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
                                class="w-full pl-11 pr-12 py-3 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 outline-none transition">

                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute right-4 top-3 text-slate-500">

                                <i id="toggleIcon" class="fas fa-eye"></i>

                            </button>

                        </div>

                    </div>

                    <!-- Remember -->
                    <div class="flex items-center justify-between mb-6">

                        <label class="flex items-center">

                            <input
                                type="checkbox"
                                name="remember"
                                class="rounded border-gray-300 text-emerald-600">

                            <span class="ml-2 text-sm text-slate-600">
                                Ingat Saya
                            </span>

                        </label>

                    </div>

                    <!-- Button Login -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-emerald-600 to-green-700 hover:from-green-700 hover:to-emerald-800 text-white py-3 rounded-xl font-bold shadow-lg transition duration-300 hover:scale-[1.02]">

                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Login

                    </button>

                </form>

            </div>

        </div>

        <!-- Footer -->
        <div class="text-center mt-6">

            <p class="text-white/80 text-sm">
                Belanja Mudah • Cepat • Terpercaya
            </p>

            <p class="text-white/60 text-xs mt-2">
                © 2026 Jayusman Mart | Sistem Informasi Mini Market Multi Cabang | Kelompok 8
            </p>

        </div>

    </div>

</div>

<script>
function togglePassword() {
    const field = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');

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
