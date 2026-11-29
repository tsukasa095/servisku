<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>ServisKu - Smarter Vehicle Care Starts Here</title>

    <meta name="description" content="ServisKu membantu Anda mengelola kendaraan, mencatat riwayat servis, dan mengatur pengingat perawatan dalam satu aplikasi.">

    <meta name="theme-color" content="#F8FAFC">

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F8FAFC] font-sans text-[#101828] antialiased">

    {{-- Navbar --}}
    <header class="sticky top-0 z-50 border-b border-slate-200/70 bg-white/90 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">

        <a href="/" class="flex items-center gap-3">
            <img
                src="{{ asset('assets/images/logo-servisku.svg') }}"
                alt="Logo ServisKu"
                class="h-10 w-auto"
            >

            <span class="text-xl font-bold tracking-tight text-[#101828]">
                Servis<span class="text-[#2563EB]">Ku</span>
            </span>
        </a>

            <div class="hidden items-center gap-9 text-sm font-semibold text-slate-500 md:flex">
                <a href="#beranda" class="transition hover:text-blue-600">Beranda</a>
                <a href="#fitur" class="transition hover:text-blue-600">Fitur</a>
                <a href="#tentang" class="transition hover:text-blue-600">Tentang</a>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="hidden rounded-xl px-4 py-2.5 text-sm font-bold text-slate-700 transition hover:text-blue-600 sm:inline-flex">
                        Masuk
                    </a>

                    <a href="{{ route('register') }}"
                       class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                        Mulai Sekarang
                    </a>
                @endauth
            </div>

        </nav>
    </header>


    {{-- Hero Section --}}
    <section id="beranda" class="relative overflow-hidden bg-white">

        <div class="pointer-events-none absolute -right-40 top-0 h-[500px] w-[500px] rounded-full bg-blue-100/60 blur-[120px]"></div>
        <div class="pointer-events-none absolute -left-40 bottom-0 h-[350px] w-[350px] rounded-full bg-cyan-100/60 blur-[110px]"></div>

        <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-6 py-20 lg:grid-cols-2 lg:px-8 lg:py-28">

            <div class="relative z-10">

                <div class="mb-7 inline-flex items-center gap-2 rounded-full border border-blue-100 bg-blue-50/80 px-4 py-2 text-xs font-bold uppercase tracking-wider text-blue-700">
                    <span class="h-2 w-2 rounded-full bg-cyan-500 shadow-[0_0_10px_#22D3EE]"></span>
                    Smart Vehicle Management Platform
                </div>

                <h1 class="max-w-2xl text-4xl font-extrabold leading-[1.12] tracking-tight text-[#101828] sm:text-5xl lg:text-6xl">
                    Smarter Vehicle Care
                    <span class="mt-2 block bg-gradient-to-r from-blue-600 via-blue-500 to-cyan-500 bg-clip-text text-transparent">
                        Starts Here.
                    </span>
                </h1>

                <p class="mt-7 max-w-xl text-base leading-8 text-slate-500 sm:text-lg">
                    Kelola kendaraan, pantau riwayat servis, dan atur jadwal perawatan dengan lebih mudah. Semua kebutuhan kendaraan Anda dalam satu platform.
                </p>

                <div class="mt-9 flex flex-wrap items-center gap-4">

                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-3 rounded-xl bg-blue-600 px-7 py-4 text-sm font-bold text-white shadow-xl shadow-blue-600/20 transition hover:-translate-y-1 hover:bg-blue-700">
                            Buka Dashboard
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-3 rounded-xl bg-blue-600 px-7 py-4 text-sm font-bold text-white shadow-xl shadow-blue-600/20 transition hover:-translate-y-1 hover:bg-blue-700">
                            Buat Akun Gratis
                            <span aria-hidden="true">&rarr;</span>
                        </a>

                        <a href="{{ route('login') }}"
                           class="rounded-xl border border-slate-200 bg-white px-7 py-4 text-sm font-bold text-slate-700 transition hover:border-blue-300 hover:text-blue-600">
                            Masuk ke Akun
                        </a>
                    @endauth

                </div>

                <div class="mt-10 flex flex-wrap gap-x-8 gap-y-4 text-sm text-slate-500">
                    <div class="flex items-center gap-2">
                        <span class="font-bold text-blue-600">✓</span>
                        Pengelolaan kendaraan
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="font-bold text-blue-600">✓</span>
                        Pengingat perawatan
                    </div>
                </div>

            </div>


            {{-- Hero Vehicle Image --}}
            <div class="relative mx-auto w-full max-w-2xl">

                <div class="absolute inset-10 rounded-full bg-blue-300/30 blur-[90px]"></div>

                <div class="relative overflow-hidden rounded-[2rem] border border-white bg-gradient-to-br from-[#EAF3FF] via-white to-[#DFFBFF] p-4 shadow-2xl shadow-blue-900/10 sm:p-7">

                    <div class="absolute right-8 top-8 z-10 rounded-full border border-white/80 bg-white/70 px-4 py-2 text-xs font-bold text-blue-700 shadow-sm backdrop-blur-md">
                        SMARTER MOBILITY
                    </div>

                    <img
                        src="{{ asset('assets/images/hero-vehicle.png') }}"
                        alt="Ilustrasi kendaraan ServisKu"
                        class="relative z-0 aspect-[5/4] w-full rounded-2xl object-contain"
                    >

                    <div class="relative z-10 mt-3 flex items-center justify-between rounded-2xl border border-white/80 bg-white/75 p-4 shadow-lg shadow-blue-900/5 backdrop-blur-xl">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                                Vehicle care
                            </p>
                            <p class="mt-1 text-sm font-extrabold text-[#101828]">
                                Everything in one place.
                            </p>
                        </div>

                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-white shadow-lg shadow-blue-600/20">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M5 17h14l1-5-2-5H6l-2 5 1 5Zm0 0v2m14-2v2M7 12h.01M17 12h.01"/>
                            </svg>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- Feature Overview --}}
    <section id="fitur" class="py-24 lg:py-28">

        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            <div class="mx-auto max-w-2xl text-center">

                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-blue-600">
                    Powerful Features
                </span>

                <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-[#101828] sm:text-4xl">
                    Everything Your Vehicle Needs.
                </h2>

                <p class="mt-5 text-base leading-8 text-slate-500">
                    Berbagai fitur yang dirancang untuk membantu Anda mengelola dan memantau perawatan kendaraan secara lebih terorganisir.
                </p>

            </div>


            <div class="mt-16 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Vehicle Management --}}
                <div class="group rounded-2xl border border-slate-200/80 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-900/5">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600 transition group-hover:bg-blue-600 group-hover:text-white">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M5 17h14l1-5-2-5H6l-2 5 1 5Zm0 0v2m14-2v2M7 12h.01M17 12h.01"/>
                        </svg>
                    </div>

                    <h3 class="mt-6 text-lg font-extrabold text-[#101828]">
                        Vehicle Management
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        Simpan informasi kendaraan, data odometer, dan detail kendaraan dalam satu tempat.
                    </p>

                </div>


                {{-- Service History --}}
                <div class="group rounded-2xl border border-slate-200/80 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-900/5">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-50 text-cyan-600 transition group-hover:bg-cyan-500 group-hover:text-white">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M8 7h8m-8 4h8m-8 4h5M6 3h9l4 4v14H6V3Z"/>
                        </svg>
                    </div>

                    <h3 class="mt-6 text-lg font-extrabold text-[#101828]">
                        Service History
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        Catat aktivitas servis, tanggal perawatan, jenis pekerjaan, dan biaya yang dikeluarkan.
                    </p>

                </div>


                {{-- Maintenance Reminders --}}
                <div class="group rounded-2xl border border-slate-200/80 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-900/5">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-12 0v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0"/>
                        </svg>
                    </div>

                    <h3 class="mt-6 text-lg font-extrabold text-[#101828]">
                        Maintenance Reminders
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        Atur pengingat berdasarkan tanggal atau jarak tempuh agar jadwal perawatan lebih terpantau.
                    </p>

                </div>


                {{-- Service Reports --}}
                <div class="group rounded-2xl border border-slate-200/80 bg-white p-7 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-blue-200 hover:shadow-xl hover:shadow-blue-900/5">

                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-sky-50 text-sky-600 transition group-hover:bg-sky-600 group-hover:text-white">
                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M4 19V5m0 14h16M8 15v-4m4 4V7m4 8V9"/>
                        </svg>
                    </div>

                    <h3 class="mt-6 text-lg font-extrabold text-[#101828]">
                        Service Reports
                    </h3>

                    <p class="mt-3 text-sm leading-7 text-slate-500">
                        Tinjau ringkasan riwayat dan biaya perawatan untuk membantu memantau pengeluaran kendaraan.
                    </p>

                </div>

            </div>

        </div>
    </section>


    {{-- About Section --}}
    <section id="tentang" class="overflow-hidden border-y border-slate-100 bg-white py-24 lg:py-28">

        <div class="mx-auto grid max-w-7xl items-center gap-14 px-6 lg:grid-cols-2 lg:px-8">

            <div>

                <span class="text-xs font-extrabold uppercase tracking-[0.2em] text-blue-600">
                    About ServisKu
                </span>

                <h2 class="mt-5 text-3xl font-extrabold leading-tight tracking-tight text-[#101828] sm:text-4xl">
                    Take better care of your vehicle, every day.
                </h2>

                <p class="mt-6 leading-8 text-slate-500">
                    ServisKu merupakan platform pengelolaan perawatan kendaraan yang membantu pengguna menyimpan informasi kendaraan, mencatat riwayat servis, dan mengatur pengingat perawatan.
                </p>

                <p class="mt-4 leading-8 text-slate-500">
                    Dengan informasi yang tersusun dalam satu tempat, pengguna dapat memantau aktivitas perawatan dan meninjau pengeluaran kendaraan dengan lebih mudah.
                </p>

                <a href="#fitur"
                   class="mt-8 inline-flex items-center gap-2 text-sm font-bold text-blue-600 transition hover:gap-3">
                    Kenali fitur ServisKu
                    <span aria-hidden="true">&rarr;</span>
                </a>

            </div>


            {{-- Benefits Panel --}}
            <div class="relative overflow-hidden rounded-[2rem] bg-[#101828] p-8 text-white shadow-2xl shadow-blue-900/10 sm:p-10">

                <div class="absolute -right-20 -top-20 h-64 w-64 rounded-full bg-blue-600/30 blur-[80px]"></div>
                <div class="absolute -bottom-20 -left-20 h-56 w-56 rounded-full bg-cyan-500/20 blur-[80px]"></div>

                <div class="relative">

                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-cyan-400">
                        Why ServisKu
                    </span>

                    <h3 class="mt-4 text-2xl font-extrabold">
                        One platform. Better vehicle care.
                    </h3>

                    <div class="mt-9 space-y-8">

                        <div class="flex gap-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/20 text-cyan-300">
                                01
                            </div>

                            <div>
                                <h4 class="font-bold">Informasi lebih terorganisir</h4>
                                <p class="mt-2 text-sm leading-6 text-slate-400">
                                    Informasi kendaraan dan catatan perawatan tersimpan dalam satu aplikasi.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/20 text-cyan-300">
                                02
                            </div>

                            <div>
                                <h4 class="font-bold">Jadwal perawatan lebih terpantau</h4>
                                <p class="mt-2 text-sm leading-6 text-slate-400">
                                    Pengingat membantu pengguna memperhatikan jadwal servis kendaraan.
                                </p>
                            </div>
                        </div>

                        <div class="flex gap-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-500/20 text-cyan-300">
                                03
                            </div>

                            <div>
                                <h4 class="font-bold">Riwayat dan biaya mudah ditinjau</h4>
                                <p class="mt-2 text-sm leading-6 text-slate-400">
                                    Catatan servis membantu pengguna melihat kembali aktivitas dan pengeluaran perawatan.
                                </p>
                            </div>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>


    {{-- Call To Action --}}
    <section class="px-6 py-24 lg:px-8">

        <div class="relative mx-auto max-w-7xl overflow-hidden rounded-[2rem] bg-gradient-to-br from-blue-700 via-blue-600 to-cyan-500 px-7 py-16 text-center text-white shadow-2xl shadow-blue-600/20 sm:px-14 lg:py-20">

            <div class="pointer-events-none absolute -right-24 -top-32 h-80 w-80 rounded-full border-[50px] border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-40 -left-20 h-96 w-96 rounded-full border-[60px] border-white/10"></div>

            <div class="relative">

                <span class="inline-flex rounded-full border border-white/30 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-widest text-white backdrop-blur-md">
                    Start Your Journey
                </span>

                <h2 class="mx-auto mt-6 max-w-3xl text-3xl font-extrabold tracking-tight sm:text-4xl lg:text-5xl">
                    Your vehicle deserves smarter care.
                </h2>

                <p class="mx-auto mt-6 max-w-2xl leading-8 text-blue-50">
                    Mulai kelola informasi kendaraan, catat riwayat servis, dan atur pengingat perawatan bersama ServisKu.
                </p>

                <div class="mt-9">

                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="inline-flex items-center gap-3 rounded-xl bg-white px-8 py-4 text-sm font-extrabold text-blue-700 shadow-lg transition hover:-translate-y-1 hover:bg-blue-50">
                            Buka Dashboard
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-3 rounded-xl bg-white px-8 py-4 text-sm font-extrabold text-blue-700 shadow-lg transition hover:-translate-y-1 hover:bg-blue-50">
                            Daftar Sekarang
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @endauth

                </div>

            </div>

        </div>

    </section>


    {{-- Footer --}}
    <footer class="border-t border-slate-200 bg-white">

        <div class="mx-auto flex max-w-7xl flex-col gap-6 px-6 py-9 sm:flex-row sm:items-center sm:justify-between lg:px-8">

            <a href="{{ url('/') }}" class="inline-flex items-center">
                <img
                    src="{{ asset('assets/images/logo-servisku.svg') }}"
                    alt="ServisKu"
                    class="h-9 w-auto"
                >
            </a>

            <p class="text-sm text-slate-500">
                Smarter vehicle care starts here.
            </p>

            <p class="text-sm text-slate-400">
                &copy; {{ date('Y') }} ServisKu. All rights reserved.
            </p>

        </div>

    </footer>

</body>
</html>
