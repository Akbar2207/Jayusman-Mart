<nav x-data="{ open: false }"
     class="bg-white border-b border-slate-200 shadow-sm">

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <div class="flex justify-between h-16">

        <!-- Logo -->
        <div class="flex items-center">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">

                    <i class="fas fa-shopping-basket text-emerald-600"></i>

                </div>

                <div>

                    <h1 class="font-bold text-slate-800 leading-tight">
                        Jayusman Mart
                    </h1>

                    <p class="text-[10px] text-slate-500">
                        Mini Market Multi Cabang
                    </p>

                </div>

            </a>

        </div>

        <!-- Menu Desktop -->
        <div class="hidden sm:flex sm:items-center gap-4">

            <a href="{{ route('dashboard') }}"
               class="text-slate-600 hover:text-emerald-600 font-medium transition">

                Dashboard

            </a>

            <!-- User Dropdown -->
            <x-dropdown align="right" width="48">

                <x-slot name="trigger">

                    <button class="flex items-center gap-3 px-3 py-2 rounded-xl hover:bg-slate-100 transition">

                        <div class="text-right">

                            <div class="text-sm font-semibold text-slate-700">
                                {{ Auth::user()->name }}
                            </div>

                            <div class="text-xs uppercase text-slate-500">
                                {{ Auth::user()->role ?? 'User' }}
                            </div>

                        </div>

                        <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center">

                            <i class="fas fa-user text-emerald-600"></i>

                        </div>

                    </button>

                </x-slot>

                <x-slot name="content">

                    <x-dropdown-link :href="route('profile.edit')">
                        Profil Saya
                    </x-dropdown-link>

                    <form id="logout-form-desktop"
                          method="POST"
                          action="{{ route('logout') }}"
                          style="display:none;">
                        @csrf
                    </form>

                    <x-dropdown-link href="#"
                        onclick="event.preventDefault(); konfirmasiLogout('logout-form-desktop');">

                        Logout

                    </x-dropdown-link>

                </x-slot>

            </x-dropdown>

        </div>

        <!-- Hamburger -->
        <div class="flex items-center sm:hidden">

            <button @click="open = !open"
                    class="p-2 rounded-lg text-slate-500 hover:bg-slate-100">

                <svg class="h-6 w-6"
                     fill="none"
                     stroke="currentColor"
                     viewBox="0 0 24 24">

                    <path :class="{'hidden': open, 'inline-flex': !open }"
                          class="inline-flex"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"/>

                    <path :class="{'hidden': !open, 'inline-flex': open }"
                          class="hidden"
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M6 18L18 6M6 6l12 12"/>

                </svg>

            </button>

        </div>

    </div>

</div>

<!-- Mobile Menu -->
<div :class="{ 'block': open, 'hidden': !open }"
     class="hidden sm:hidden bg-white border-t">

    <div class="px-4 py-3">

        <div class="font-semibold text-slate-800">
            {{ Auth::user()->name }}
        </div>

        <div class="text-sm text-slate-500">
            {{ Auth::user()->email }}
        </div>

    </div>

    <div class="border-t py-2">

        <x-responsive-nav-link :href="route('dashboard')">
            Dashboard
        </x-responsive-nav-link>

        <x-responsive-nav-link :href="route('profile.edit')">
            Profil Saya
        </x-responsive-nav-link>

        <form id="logout-form-mobile"
              method="POST"
              action="{{ route('logout') }}"
              style="display:none;">
            @csrf
        </form>

        <x-responsive-nav-link href="#"
            onclick="event.preventDefault(); konfirmasiLogout('logout-form-mobile');">

            Logout

        </x-responsive-nav-link>

    </div>

</div>

</nav>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

function konfirmasiLogout(formId){

    Swal.fire({

        title: 'Keluar dari sistem?',
        text: 'Anda akan kembali ke halaman login.',

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#059669',
        cancelButtonColor: '#dc2626',

        confirmButtonText: 'Ya, Logout',
        cancelButtonText: 'Batal'

    }).then((result)=>{

        if(result.isConfirmed){

            document.getElementById(formId).submit();

        }

    });

}

</script>
