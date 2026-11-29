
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
                <h2 class="text-lg font-bold text-slate-800">Kelola Pengguna</h2>
                <p class="text-xs text-slate-500">Administrasi akun pengguna ServisKu</p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Pesan berhasil --}}
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Pesan gagal --}}
            @if ($errors->has('delete'))
                <div class="flex items-center gap-3 rounded-2xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-800">
                    <svg class="h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
                    </svg>
                    {{ $errors->first('delete') }}
                </div>
            @endif

            {{-- Header halaman --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 p-6 shadow-xl sm:p-8">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-blue-400/10 blur-3xl"></div>

                <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-3 py-1 text-xs font-semibold text-cyan-200">
                            <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                            ADMINISTRATION
                        </div>

                        <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            Manajemen Pengguna
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100/80">
                            Kelola akun, periksa status verifikasi email, dan pantau jumlah kendaraan milik pengguna ServisKu.
                        </p>
                    </div>

                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-cyan-200">
                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Ringkasan --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-slate-500">Total Pengguna</p>
                        <p class="mt-1 text-2xl font-bold text-slate-800">
                            {{ $users->total() }}
                        </p>
                        <p class="mt-1 text-xs text-slate-400">Seluruh akun yang terdaftar</p>
                    </div>
                </div>
            </div>

            {{-- Daftar pengguna --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Daftar Pengguna ServisKu
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Informasi akun dan status pengguna yang terdaftar.
                        </p>
                    </div>

                    <div class="inline-flex w-fit items-center gap-2 rounded-xl bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                        <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                        Data Pengguna
                    </div>
                </div>

                @if ($users->count() > 0)

                    {{-- Tabel desktop --}}
                    <div class="hidden overflow-x-auto lg:block">
                        <table class="min-w-full divide-y divide-slate-100">

                            <thead class="bg-slate-50/80">
                                <tr>
                                    <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        No.
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Pengguna
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Role
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Kendaraan
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Status Email
                                    </th>
                                    <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($users as $user)
                                    <tr class="transition hover:bg-blue-50/40">

                                        <td class="whitespace-nowrap px-5 py-4 text-sm font-medium text-slate-500">
                                            {{ $users->firstItem() + $loop->index }}
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-sm font-bold uppercase text-blue-700">
                                                    {{ substr($user->name, 0, 1) }}
                                                </div>
                                                <div class="min-w-0">
                                                    <p class="font-semibold text-slate-800">
                                                        {{ $user->name }}
                                                    </p>
                                                    <p class="mt-0.5 text-xs text-slate-500">
                                                        {{ $user->email }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="px-5 py-4">
                                            <span class="inline-flex rounded-lg bg-indigo-50 px-3 py-1 text-xs font-bold text-indigo-700">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-2 text-sm font-semibold text-slate-700">
                                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M3 13l2-5h14l2 5m-18 0v5h2v-2h14v2h2v-5M5 13h14" />
                                                </svg>
                                                {{ $user->vehicles_count }}
                                            </div>
                                        </td>

                                        <td class="px-5 py-4">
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
                                        </td>

                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-3">

                                                <a href="{{ route('admin.users.show', $user->id) }}"
                                                    class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                                        <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                                    </svg>
                                                    Detail
                                                </a>

                                                <form method="POST"
                                                    action="{{ route('admin.users.destroy', $user->id) }}"
                                                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini beserta seluruh data kendaraannya, riwayat servis, pengingat, dan notifikasinya?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100">
                                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                                d="M6 7h12m-10 0V5h8v2m-9 0l1 13h8l1-13M10 11v5m4-5v5" />
                                                        </svg>
                                                        Hapus
                                                    </button>
                                                </form>

                                            </div>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Kartu mobile dan tablet --}}
                    <div class="divide-y divide-slate-100 lg:hidden">
                        @foreach ($users as $user)
                            <div class="p-5 sm:p-6">

                                <div class="flex items-start gap-3">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-lg font-bold uppercase text-blue-700">
                                        {{ substr($user->name, 0, 1) }}
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <h3 class="break-words font-bold text-slate-800">
                                            {{ $user->name }}
                                        </h3>
                                        <p class="mt-1 break-all text-sm text-slate-500">
                                            {{ $user->email }}
                                        </p>

                                        <div class="mt-2 flex flex-wrap items-center gap-2">
                                            <span class="rounded-lg bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">
                                                {{ ucfirst($user->role) }}
                                            </span>

                                            @if ($user->hasVerifiedEmail())
                                                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                                    Terverifikasi
                                                </span>
                                            @else
                                                <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">
                                                    Belum Terverifikasi
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-4 rounded-xl bg-slate-50 p-4">
                                    <p class="text-xs text-slate-400">Jumlah Kendaraan</p>
                                    <p class="mt-1 text-sm font-bold text-slate-700">
                                        {{ $user->vehicles_count }} kendaraan
                                    </p>
                                </div>

                                <div class="mt-4 flex flex-wrap gap-2">
                                    <a href="{{ route('admin.users.show', $user->id) }}"
                                        class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-blue-700">
                                        Detail Pengguna
                                    </a>

                                    <form method="POST"
                                        action="{{ route('admin.users.destroy', $user->id) }}"
                                        class="flex-1"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengguna ini beserta seluruh data kendaraannya, riwayat servis, pengingat, dan notifikasinya?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="w-full rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-xs font-bold text-red-600 transition hover:bg-red-100">
                                            Hapus Pengguna
                                        </button>
                                    </form>
                                </div>

                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="border-t border-slate-100 px-6 py-5 sm:px-8">
                        {{ $users->links() }}
                    </div>

                @else

                    {{-- Data kosong --}}
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-500">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-base font-bold text-slate-800">
                            Belum Ada Pengguna
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">
                            Belum terdapat akun pengguna yang dapat ditampilkan.
                        </p>
                    </div>

                @endif

            </div>

            <p class="text-center text-xs text-slate-400">
                ServisKu — Administration Panel
            </p>

        </div>
    </div>
</x-app-layout>
