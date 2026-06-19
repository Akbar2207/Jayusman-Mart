<!DOCTYPE html>

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>

<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>Jayusman Mart</title>

<link rel="preconnect" href="https://fonts.bunny.net">

<link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
      rel="stylesheet" />

@vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="font-sans antialiased">

<div class="min-h-screen flex">

<!-- KIRI -->
<div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-emerald-700 via-emerald-600 to-slate-900 items-center justify-center">

    <div class="text-center text-white px-12">

        <div class="mb-8">

            <i class="fas fa-shopping-basket text-8xl"></i>

        </div>

        <h1 class="text-5xl font-bold mb-4">
            JAYUSMAN MART
        </h1>

        <h2 class="text-2xl font-light mb-6">
            Sistem Informasi Mini Market Multi Cabang
        </h2>

        <p class="text-lg opacity-90 max-w-md">
            Kelola transaksi, stok barang, pegawai,
            dan laporan seluruh cabang dalam satu sistem.
        </p>

    </div>

</div>

<!-- KANAN -->
<div class="w-full lg:w-1/2 flex items-center justify-center bg-slate-100 p-6">

    <div class="w-full max-w-md">

        <div class="text-center mb-6">

            <a href="/">

                <div class="w-24 h-24 mx-auto rounded-full bg-emerald-100 flex items-center justify-center shadow-lg">

                    <i class="fas fa-store text-4xl text-emerald-600"></i>

                </div>

            </a>

        </div>

        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            <div class="px-8 py-8">

                {{ $slot }}

            </div>

        </div>

        <p class="text-center text-slate-500 text-xs mt-5">

            © 2026 Jayusman Mart

            <br>

            Sistem Informasi Mini Market Multi Cabang

        </p>

    </div>

</div>


</div>

<link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</body>
</html>
