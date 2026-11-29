
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-800">Profil Saya</h2>
                <p class="text-xs text-slate-500">Kelola informasi dan keamanan akun</p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Header profil --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 p-6 shadow-xl sm:p-8">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-blue-400/10 blur-3xl"></div>

                <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-2xl font-bold uppercase text-cyan-200">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>

                    <div>
                        <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-3 py-1 text-xs font-semibold text-cyan-200">
                            <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                            ACCOUNT SETTINGS
                        </div>

                        <h1 class="text-2xl font-bold text-white sm:text-3xl">
                            Pengaturan Profil
                        </h1>

                        <p class="mt-2 text-sm text-blue-100/80">
                            Halo, {{ auth()->user()->name }}. Kelola informasi pribadi dan keamanan akun ServisKu Anda.
                        </p>
                    </div>
                </div>
            </div>

            {{-- Informasi profil --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-14a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-800">Informasi Profil</h2>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Perbarui nama dan alamat email akun Anda.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </section>

            {{-- Keamanan akun --}}
            <section class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm2-9V7a4 4 0 118 0v3" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-800">Keamanan Akun</h2>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Perbarui kata sandi untuk menjaga keamanan akun.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>
            </section>

            {{-- Penghapusan akun --}}
            <section class="overflow-hidden rounded-3xl border border-red-200 bg-white shadow-sm">
                <div class="border-b border-red-100 bg-red-50/50 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-100 text-red-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M6 7h12m-10 0V5h8v2m-9 0l1 13h8l1-13M10 11v5m4-5v5" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-red-700">Hapus Akun</h2>
                            <p class="mt-0.5 text-xs text-red-500">
                                Pengaturan penghapusan akun ServisKu.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>
            </section>

            <p class="pb-2 text-center text-xs text-slate-400">
                ServisKu — Account Settings
            </p>

        </div>
    </div>
</x-app-layout>
