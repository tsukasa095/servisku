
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
                <h2 class="text-lg font-bold text-slate-800">Detail Pengguna</h2>
                <p class="text-xs text-slate-500">Informasi dan pengaturan akun pengguna</p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Header halaman --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 p-6 shadow-xl sm:p-8">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-blue-400/10 blur-3xl"></div>

                <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-2xl font-bold uppercase text-cyan-200">
                        {{ substr($user->name, 0, 1) }}
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="mb-2 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-3 py-1 text-xs font-semibold text-cyan-200">
                            <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                            USER PROFILE
                        </div>

                        <h1 class="break-words text-2xl font-bold text-white sm:text-3xl">
                            {{ $user->name }}
                        </h1>

                        <p class="mt-1 break-all text-sm text-blue-100/80">
                            {{ $user->email }}
                        </p>
                    </div>

                    <div class="shrink-0">
                        @if ($user->hasVerifiedEmail())
                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-400/15 px-3 py-2 text-xs font-semibold text-emerald-200 ring-1 ring-emerald-300/20">
                                <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                                Terverifikasi
                            </span>
                        @else
                            <span class="inline-flex items-center gap-2 rounded-full bg-red-400/15 px-3 py-2 text-xs font-semibold text-red-200 ring-1 ring-red-300/20">
                                <span class="h-2 w-2 rounded-full bg-red-300"></span>
                                Belum Terverifikasi
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Informasi pengguna --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-800">Informasi Pengguna</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Data akun yang terdaftar di ServisKu</p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Nama Pengguna</p>
                        <p class="mt-2 break-words text-sm font-bold text-slate-800">
                            {{ $user->name }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Alamat Email</p>
                        <p class="mt-2 break-all text-sm font-bold text-slate-800">
                            {{ $user->email }}
                        </p>
                    </div>

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Role Pengguna</p>
                        <div class="mt-2">
                            <span class="inline-flex rounded-lg bg-indigo-50 px-3 py-1.5 text-xs font-bold text-indigo-700">
                                {{ ucfirst($user->role) }}
                            </span>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Status Verifikasi Email</p>
                        <div class="mt-2">
                            @if ($user->hasVerifiedEmail())
                                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                    <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                    Terverifikasi
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                                    <span class="h-2 w-2 rounded-full bg-red-500"></span>
                                    Belum Terverifikasi
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jumlah Kendaraan</p>
                        <div class="mt-2 flex items-center gap-2">
                            <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M3 13l2-5h14l2 5m-18 0v5h2v-2h14v2h2v-5M5 13h14" />
                            </svg>
                            <p class="text-sm font-bold text-slate-800">
                                {{ $user->vehicles_count }} kendaraan
                            </p>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-100 bg-slate-50/70 p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal Bergabung</p>
                        <p class="mt-2 text-sm font-bold text-slate-800">
                            {{ $user->created_at->format('d-m-Y H:i') }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Form ubah role --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 15l3.5-3.5M12 15l-3.5-3.5M12 15V3m7 9v7a2 2 0 01-2 2H7a2 2 0 01-2-2v-7" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-800">Ubah Role Pengguna</h2>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Atur tingkat akses akun pengguna.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 sm:p-8">

                    @if (session('success'))
                        <div class="mb-5 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                            <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="mb-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
                        <div class="flex gap-3">
                            <svg class="h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
                            </svg>
                            <div>
                                <p class="text-sm font-semibold text-amber-800">Perhatian</p>
                                <p class="mt-1 text-xs leading-relaxed text-amber-700">
                                    Role Admin memiliki hak akses pengelolaan sistem. Pastikan perubahan role dilakukan dengan hati-hati.
                                </p>
                            </div>
                        </div>
                    </div>

                    <form method="POST"
                        action="{{ route('admin.users.update-role', $user->id) }}">

                        @csrf
                        @method('PUT')

                        <div>
                            <label for="role" class="mb-2 block text-sm font-semibold text-slate-700">
                                Pilih Role
                            </label>

                            <select
                                id="role"
                                name="role"
                                required
                                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                            >
                                <option value="user"
                                    {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>
                                    Pengguna
                                </option>

                                <option value="admin"
                                    {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                                    Admin
                                </option>
                            </select>

                            @error('role')
                                <p class="mt-2 text-sm font-medium text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <button
                                type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Simpan Perubahan Role
                            </button>

                            <a href="{{ route('admin.users.index') }}"
                                class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M19 12H5m7 7l-7-7 7-7" />
                                </svg>
                                Kembali ke Daftar Pengguna
                            </a>
                        </div>

                    </form>
                </div>
            </div>

            <p class="pb-2 text-center text-xs text-slate-400">
                ServisKu — Administration Panel
            </p>

        </div>
    </div>
</x-app-layout>
