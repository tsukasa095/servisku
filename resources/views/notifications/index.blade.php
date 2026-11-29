
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 004 0" />
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-800">Notifikasi</h2>
                <p class="text-xs text-slate-500">Informasi dan pengingat perawatan kendaraan</p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi berhasil --}}
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm text-emerald-800">
                    <svg class="h-5 w-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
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
                            NOTIFICATION CENTER
                        </div>

                        <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            Pusat Notifikasi
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100/80">
                            Dapatkan informasi terbaru mengenai pengingat dan jadwal perawatan kendaraan Anda.
                        </p>
                    </div>

                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-cyan-200">
                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 004 0" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Ringkasan dan aksi --}}
            <div class="grid gap-5 md:grid-cols-2">

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Belum Dibaca
                            </p>
                            <h3 class="mt-2 text-3xl font-bold text-slate-800">
                                {{ $unreadCount }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-400">
                                Notifikasi yang membutuhkan perhatian Anda
                            </p>
                        </div>

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 004 0" />
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col justify-center rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div>
                        <h3 class="font-bold text-slate-800">
                            Kelola Notifikasi
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Perbarui status baca seluruh notifikasi yang tersedia.
                        </p>
                    </div>

                    @if ($unreadCount > 0)
                        <form action="{{ route('notifications.read-all') }}" method="POST" class="mt-5">
                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 sm:w-fit">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @else
                        <div class="mt-5 inline-flex w-fit items-center gap-2 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Semua sudah dibaca
                        </div>
                    @endif
                </div>

            </div>

            {{-- Daftar notifikasi --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Daftar Notifikasi
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Informasi pengingat servis kendaraan Anda.
                        </p>
                    </div>

                    <div class="inline-flex w-fit items-center gap-2 rounded-xl bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                        Notifikasi Servis
                    </div>
                </div>

                @forelse ($notifications as $notification)
                    <div class="border-b border-slate-100 p-5 last:border-b-0 sm:p-6
                        {{ $notification->read_at ? 'bg-white' : 'bg-blue-50/50' }}">

                        <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                            {{-- Informasi notifikasi --}}
                            <div class="flex min-w-0 flex-1 gap-4">

                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                                    {{ $notification->read_at ? 'bg-slate-100 text-slate-500' : 'bg-blue-100 text-blue-600' }}">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 004 0" />
                                    </svg>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="break-words text-sm font-bold text-slate-800 sm:text-base">
                                            {{ $notification->data['title'] ?? 'Pengingat Servis' }}
                                        </h3>

                                        @if (!$notification->read_at)
                                            <span class="inline-flex items-center gap-1 rounded-full bg-blue-100 px-2.5 py-1 text-xs font-bold text-blue-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-blue-600"></span>
                                                Baru
                                            </span>
                                        @else
                                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-500">
                                                Sudah Dibaca
                                            </span>
                                        @endif
                                    </div>

                                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                                        {{ $notification->data['message'] ?? 'Ada pengingat servis kendaraan Anda.' }}
                                    </p>

                                    {{-- Informasi tahap pengingat --}}
                                    @if (!empty($notification->data['stage_label']))
                                        <div class="mt-4 rounded-xl border border-cyan-100 bg-cyan-50 p-4">
                                            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                                                <div>
                                                    <p class="text-xs font-semibold uppercase tracking-wide text-cyan-700">
                                                        Tahap Pengingat
                                                    </p>
                                                    <p class="mt-1 text-sm font-bold text-slate-800">
                                                        {{ $notification->data['stage_label'] }}
                                                    </p>
                                                </div>

                                                <span class="inline-flex w-fit items-center rounded-full bg-white px-3 py-1 text-xs font-semibold text-cyan-700">
                                                    {{ ($notification->data['type'] ?? '') === 'date'
                                                        ? 'Berdasarkan Tanggal'
                                                        : 'Berdasarkan Kilometer' }}
                                                </span>
                                            </div>
                                        </div>
                                    @endif

                                    {{-- Informasi kendaraan dan target --}}
                                    <div class="mt-4 grid gap-3 sm:grid-cols-2">

                                        <div class="rounded-xl border border-slate-100 bg-white p-3">
                                            <p class="text-xs font-medium text-slate-400">
                                                Kendaraan
                                            </p>
                                            <p class="mt-1 text-sm font-semibold text-slate-700">
                                                {{ $notification->data['vehicle_name'] ?? '-' }}
                                            </p>
                                        </div>

                                        @if (!empty($notification->data['target_date']))
                                            <div class="rounded-xl border border-slate-100 bg-white p-3">
                                                <p class="text-xs font-medium text-slate-400">
                                                    Target Tanggal
                                                </p>
                                                <p class="mt-1 text-sm font-semibold text-slate-700">
                                                    {{ \Carbon\Carbon::parse($notification->data['target_date'])->format('d-m-Y') }}
                                                </p>
                                            </div>
                                        @endif

                                        @if (!empty($notification->data['target_odometer']))
                                            <div class="rounded-xl border border-slate-100 bg-white p-3">
                                                <p class="text-xs font-medium text-slate-400">
                                                    Target Kilometer
                                                </p>
                                                <p class="mt-1 text-sm font-semibold text-slate-700">
                                                    {{ number_format($notification->data['target_odometer'], 0, ',', '.') }} km
                                                </p>
                                            </div>
                                        @endif

                                    </div>

                                    {{-- Status pengingat --}}
                                    @if (!empty($notification->data['status']))
                                        <div class="mt-4">
                                            <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold
                                                {{ $notification->data['status'] === 'Terlambat'
                                                    ? 'bg-red-50 text-red-600'
                                                    : 'bg-amber-50 text-amber-700' }}">
                                                {{ $notification->data['status'] }}
                                            </span>
                                        </div>
                                    @endif

                                    {{-- Waktu notifikasi --}}
                                    <div class="mt-4 flex items-center gap-2 text-xs text-slate-400">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ $notification->created_at->format('d-m-Y H:i') }}
                                    </div>
                                </div>

                            </div>

                            {{-- Aksi notifikasi --}}
                            <div class="flex shrink-0 flex-wrap gap-2 lg:flex-col">

                                @if (!$notification->read_at)
                                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-blue-700">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7" />
                                            </svg>
                                            Tandai Dibaca
                                        </button>
                                    </form>
                                @endif

                                <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus notifikasi ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-xs font-bold text-red-600 transition hover:bg-red-100">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M6 7h12m-10 0V5h8v2m-9 0l1 13h8l1-13M10 11v5m4-5v5" />
                                        </svg>
                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>

                @empty

                    {{-- Kondisi kosong --}}
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-500">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M18 8a6 6 0 00-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 004 0" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-base font-bold text-slate-800">
                            Belum Ada Notifikasi
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">
                            Notifikasi pengingat servis akan muncul di halaman ini ketika tersedia.
                        </p>
                    </div>

                @endforelse

            </div>

            {{-- Pagination --}}
            <div>
                {{ $notifications->links() }}
            </div>

            <p class="text-center text-xs text-slate-400">
                ServisKu — Kelola perawatan kendaraan dengan lebih teratur.
            </p>

        </div>
    </div>
</x-app-layout>
