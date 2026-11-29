
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'ServisKu') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased bg-[#F8FAFC] text-[#101828]">

    <main class="min-h-screen grid lg:grid-cols-2">

        <!-- Panel Ilustrasi -->
        <section class="relative hidden lg:flex flex-col justify-between overflow-hidden bg-[#101828] px-12 py-10 xl:px-20">

            <!-- Background Decoration -->
            <div class="absolute -top-32 -left-32 h-96 w-96 rounded-full bg-blue-600/20 blur-3xl"></div>
            <div class="absolute -bottom-32 -right-20 h-96 w-96 rounded-full bg-cyan-400/10 blur-3xl"></div>

            <!-- Logo -->
            <a href="/" class="relative z-10 flex items-center gap-3 w-fit">
                <img
                    src="{{ asset('assets/images/logo-servisku.svg') }}"
                    alt="Logo ServisKu"
                    class="h-11 w-auto"
                >

                <span class="text-2xl font-extrabold tracking-tight text-white">
                    Servis<span class="text-cyan-400">Ku</span>
                </span>
            </a>

            <!-- Illustration -->
            <div class="relative z-10 my-10">
                <div class="mb-8">
                    <span class="inline-flex items-center rounded-full border border-cyan-400/30 bg-cyan-400/10 px-4 py-2 text-xs font-semibold tracking-wider text-cyan-300">
                        SMART VEHICLE MANAGEMENT
                    </span>

                    <h1 class="mt-6 max-w-xl text-4xl font-extrabold leading-tight text-white xl:text-5xl">
                        Your Vehicle.
                        <span class="text-cyan-400">Your Control.</span>
                    </h1>

                    <p class="mt-5 max-w-lg text-base leading-7 text-slate-300">
                        Kelola kendaraan, pantau riwayat servis, dan atur pengingat perawatan kendaraan dalam satu platform.
                    </p>
                </div>

                <div class="relative flex items-center justify-center">
                    <img
                        src="{{ asset('assets/images/auth-illustration.png') }}"
                        alt="Ilustrasi pengelolaan kendaraan ServisKu"
                        class="w-full max-w-lg object-contain drop-shadow-2xl"
                    >
                </div>

                <!-- Feature Highlights -->
                <div class="mt-8 grid grid-cols-3 gap-4 border-t border-white/10 pt-7">
                    <div>
                        <div class="text-sm font-bold text-white">Kendaraan</div>
                        <div class="mt-1 text-xs text-slate-400">Data terorganisir</div>
                    </div>

                    <div>
                        <div class="text-sm font-bold text-white">Riwayat Servis</div>
                        <div class="mt-1 text-xs text-slate-400">Tersimpan rapi</div>
                    </div>

                    <div>
                        <div class="text-sm font-bold text-white">Pengingat</div>
                        <div class="mt-1 text-xs text-slate-400">Tidak terlewat</div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="relative z-10 text-xs text-slate-500">
                &copy; {{ date('Y') }} ServisKu. All rights reserved.
            </div>
        </section>


        <!-- Panel Form -->
        <section class="flex min-h-screen flex-col bg-[#F8FAFC] px-5 py-8 sm:px-10 lg:px-12 xl:px-20">

            <!-- Mobile Logo -->
            <div class="mb-10 flex items-center justify-between lg:hidden">
                <a href="/" class="flex items-center gap-3">
                    <img
                        src="{{ asset('assets/images/logo-servisku.svg') }}"
                        alt="Logo ServisKu"
                        class="h-10 w-auto"
                    >

                    <span class="text-xl font-extrabold tracking-tight text-[#101828]">
                        Servis<span class="text-[#2563EB]">Ku</span>
                    </span>
                </a>
            </div>

            <!-- Form Container -->
            <div class="flex flex-1 items-center justify-center">
                <div class="w-full max-w-md">

                    {{ $slot }}

                </div>
            </div>

            <!-- Mobile Footer -->
            <div class="mt-10 text-center text-xs text-slate-400 lg:hidden">
                &copy; {{ date('Y') }} ServisKu. All rights reserved.
            </div>

        </section>

    </main>

</body>
</html>
