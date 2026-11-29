
<x-app-layout>

    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <span class="text-xs font-semibold uppercase tracking-widest text-blue-600">
                ServisKu Workspace
            </span>
            <h2 class="text-xl font-bold tracking-tight text-[#101828]">
                Dashboard
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#F8FAFC] py-8">
        <div class="mx-auto max-w-7xl space-y-8 px-4 sm:px-6 lg:px-8">

            <!-- Welcome Banner -->
            <section class="relative isolate overflow-hidden rounded-3xl bg-[#101828] shadow-xl shadow-slate-200">

                <div class="absolute -right-20 -top-32 h-80 w-80 rounded-full bg-blue-600/20 blur-3xl"></div>
                <div class="absolute -bottom-32 left-1/3 h-72 w-72 rounded-full bg-cyan-400/10 blur-3xl"></div>

                <div class="relative grid items-center gap-6 px-7 py-9 sm:px-10 lg:grid-cols-5 lg:px-12 lg:py-10">

                    <div class="z-10 lg:col-span-3">
                        <span class="inline-flex items-center gap-2 rounded-full border border-cyan-400/30 bg-cyan-400/10 px-3 py-1.5 text-xs font-semibold tracking-wide text-cyan-300">
                            <span class="h-2 w-2 rounded-full bg-cyan-400"></span>
                            VEHICLE MANAGEMENT SYSTEM
                        </span>

                        <h1 class="mt-5 text-3xl font-extrabold leading-tight text-white sm:text-4xl">
                            Halo, {{ auth()->user()->name }}!
                            <br>
                            <span class="text-cyan-400">Selamat datang kembali.</span>
                        </h1>

                        <p class="mt-4 max-w-xl text-sm leading-7 text-slate-300 sm:text-base">
                            Semua informasi kendaraan, riwayat servis, dan jadwal perawatan Anda dapat dipantau dari satu tempat.
                        </p>

                        <div class="mt-7 flex flex-wrap gap-3">
                            <a href="{{ route('vehicles.index') }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                                Kelola Kendaraan
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </a>

                            <a href="{{ route('service-records.index') }}"
                               class="inline-flex items-center rounded-xl border border-white/20 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                                Riwayat Servis
                            </a>
                        </div>
                    </div>

                    <div class="relative hidden lg:col-span-2 lg:block">
                        <img
                            src="{{ asset('assets/images/dashboard-banner.png') }}"
                            alt="Ilustrasi dashboard ServisKu"
                            class="relative z-10 mx-auto w-full max-w-md object-contain drop-shadow-2xl"
                        >
                    </div>

                </div>
            </section>


            <!-- Section Heading -->
            <section>
                <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-[#101828]">
                            Ringkasan Aktivitas
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Gambaran umum pengelolaan kendaraan Anda.
                        </p>
                    </div>

                    <span class="rounded-lg bg-white px-3 py-2 text-xs font-medium text-slate-500 shadow-sm ring-1 ring-slate-200">
                        Ringkasan akun
                    </span>
                </div>

                <!-- Statistics -->
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                    <!-- Total Vehicles -->
                    <div class="group rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13l1.5-5A2 2 0 016.43 6.5h11.14A2 2 0 0119.43 8l1.57 5v5h-2v-2H5v2H3v-5z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13h14M7 16h.01M17 16h.01"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-blue-600">KENDARAAN</span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-slate-500">
                            Total Kendaraan
                        </p>

                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-[#101828]">
                            {{ $totalVehicles }}
                        </p>

                        <a href="{{ route('vehicles.index') }}"
                           class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-blue-600 hover:text-blue-800">
                            Lihat kendaraan
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>


                    <!-- Service Records -->
                    <div class="group rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-indigo-600">RIWAYAT</span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-slate-500">
                            Riwayat Servis
                        </p>

                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-[#101828]">
                            {{ $totalServiceRecords }}
                        </p>

                        <a href="{{ route('service-records.index') }}"
                           class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-indigo-600 hover:text-indigo-800">
                            Lihat riwayat
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>


                    <!-- Active Reminders -->
                    <div class="group rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.66V5a2 2 0 10-4 0v.34A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1h6z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-amber-600">PENGINGAT</span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-slate-500">
                            Pengingat Aktif
                        </p>

                        <p class="mt-1 text-3xl font-extrabold tracking-tight text-[#101828]">
                            {{ $activeReminders }}
                        </p>

                        <a href="{{ route('service-reminders.index') }}"
                           class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-amber-600 hover:text-amber-800">
                            Lihat pengingat
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>


                    <!-- Service Cost -->
                    <div class="group rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-2 0-3.5 1-3.5 2.5S10 13 12 13s3.5 1 3.5 2.5S14 18 12 18m0-10V6m0 2v10m0 0v2m8-8a8 8 0 11-16 0 8 8 0 0116 0z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-emerald-600">PENGELUARAN</span>
                        </div>

                        <p class="mt-5 text-sm font-medium text-slate-500">
                            Total Biaya Servis
                        </p>

                        <p class="mt-1 break-words text-2xl font-extrabold tracking-tight text-[#101828]">
                            Rp {{ number_format($totalServiceCost, 0, ',', '.') }}
                        </p>

                        <a href="{{ route('service-records.index') }}"
                           class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-emerald-600 hover:text-emerald-800">
                            Lihat pengeluaran
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>

                </div>
            </section>


            <!-- Lower Content -->
            <section class="grid grid-cols-1 gap-6 lg:grid-cols-2">

                <!-- Latest Service -->
                <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                        <div>
                            <h3 class="font-bold text-[#101828]">
                                Servis Terakhir
                            </h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Informasi perawatan terbaru kendaraan.
                            </p>
                        </div>

                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>

                    <div class="p-6">
                        @if ($latestService)
                            <div class="space-y-5">

                                <div>
                                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                        Kendaraan
                                    </p>
                                    <p class="mt-1 text-base font-bold text-[#101828]">
                                        {{ $latestService->vehicle->name }}
                                    </p>
                                </div>

                                <div class="grid grid-cols-2 gap-5">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                            Jenis Servis
                                        </p>
                                        <p class="mt-1 text-sm font-semibold text-slate-700">
                                            {{ $latestService->service_type }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                                            Tanggal Servis
                                        </p>
                                        <p class="mt-1 text-sm font-semibold text-slate-700">
                                            {{ $latestService->service_date->format('d-m-Y') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="rounded-xl bg-emerald-50 p-4">
                                    <p class="text-xs font-semibold text-emerald-700">
                                        Biaya Servis
                                    </p>
                                    <p class="mt-1 text-xl font-extrabold text-emerald-700">
                                        Rp {{ number_format($latestService->cost, 0, ',', '.') }}
                                    </p>
                                </div>

                                <a href="{{ route('service-records.show', $latestService->id) }}"
                                   class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm font-bold text-blue-600 transition hover:bg-blue-100">
                                    Lihat Detail Servis
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>

                        @else
                            <div class="py-5 text-center">
                                <img
                                    src="{{ asset('assets/images/empty-service.png') }}"
                                    alt="Belum ada riwayat servis"
                                    class="mx-auto mb-5 h-36 w-auto object-contain"
                                >

                                <h4 class="font-bold text-[#101828]">
                                    Belum Ada Riwayat Servis
                                </h4>

                                <p class="mx-auto mt-2 max-w-xs text-sm leading-6 text-slate-500">
                                    Catat servis kendaraan Anda agar seluruh riwayat perawatan tersimpan dengan rapi.
                                </p>

                                <a href="{{ route('service-records.index') }}"
                                   class="mt-5 inline-flex items-center rounded-xl bg-[#2563EB] px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-700">
                                    Lihat Riwayat Servis
                                </a>
                            </div>
                        @endif
                    </div>
                </div>


                <!-- Important Reminders -->
                <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

                    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-5">
                        <div>
                            <h3 class="font-bold text-[#101828]">
                                Pengingat Servis Penting
                            </h3>
                            <p class="mt-1 text-xs text-slate-500">
                                Jadwal perawatan yang perlu diperhatikan.
                            </p>
                        </div>

                        <a href="{{ route('service-reminders.index') }}"
                           class="text-xs font-bold text-blue-600 transition hover:text-blue-800">
                            Lihat Semua &rarr;
                        </a>
                    </div>

                    <div class="p-6">

                        @forelse ($importantReminders as $reminder)

                            <div class="border-b border-slate-100 py-4 first:pt-0 last:border-0 last:pb-0">
                                <div class="flex items-start justify-between gap-4">

                                    <div class="min-w-0">
                                        <h4 class="break-words text-sm font-bold text-[#101828]">
                                            {{ $reminder->title }}
                                        </h4>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $reminder->vehicle->name }}
                                        </p>

                                        @if ($reminder->target_date && in_array($reminder->reminder_type, ['date', 'both']))
                                            <p class="mt-2 text-xs text-slate-400">
                                                Target:
                                                {{ $reminder->target_date->format('d-m-Y') }}
                                            </p>
                                        @endif
                                    </div>

                                    <span class="shrink-0 rounded-full px-3 py-1.5 text-xs font-bold
                                        {{ $reminder->dashboard_status === 'Terlambat'
                                            ? 'bg-red-50 text-red-600'
                                            : 'bg-amber-50 text-amber-600' }}">
                                        {{ $reminder->dashboard_status }}
                                    </span>

                                </div>
                            </div>

                        @empty

                            <div class="py-10 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>

                                <h4 class="mt-4 font-bold text-[#101828]">
                                    Semua Terkendali!
                                </h4>

                                <p class="mx-auto mt-2 max-w-xs text-sm leading-6 text-slate-500">
                                    Tidak ada pengingat yang perlu diperhatikan saat ini.
                                </p>
                            </div>

                        @endforelse

                    </div>
                </div>

            </section>


            <!-- Bottom Information -->
            <section class="flex flex-col justify-between gap-3 rounded-2xl border border-blue-100 bg-blue-50/70 px-6 py-5 sm:flex-row sm:items-center">
                <div>
                    <h3 class="font-bold text-[#101828]">
                        Rawat kendaraan secara teratur.
                    </h3>
                    <p class="mt-1 text-sm text-slate-600">
                        Simpan informasi perawatan agar kondisi kendaraan lebih mudah dipantau.
                    </p>
                </div>

                <a href="{{ route('service-reminders.index') }}"
                   class="inline-flex shrink-0 items-center justify-center rounded-xl bg-white px-5 py-3 text-sm font-bold text-blue-600 shadow-sm ring-1 ring-blue-100 transition hover:bg-blue-100">
                    Kelola Pengingat
                </a>
            </section>

        </div>
    </div>

</x-app-layout>
