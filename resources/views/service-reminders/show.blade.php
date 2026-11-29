
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-800">Detail Pengingat Servis</h2>
                <p class="text-xs text-slate-500">Informasi lengkap jadwal perawatan kendaraan</p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            @php
                $isCompleted = $reminder->completed_at !== null;
                $isInactive = !$reminder->is_active;

                $today = now()->startOfDay();

                $dateOverdue = $reminder->target_date
                    && $reminder->target_date->lt($today);

                $kmOverdue = $reminder->target_odometer !== null
                    && $reminder->vehicle->current_odometer >= $reminder->target_odometer;

                $dateUpcoming = $reminder->target_date
                    && !$dateOverdue
                    && $reminder->target_date->lte(
                        $today->copy()->addDays($reminder->threshold_days)
                    );

                $kmUpcoming = $reminder->target_odometer !== null
                    && !$kmOverdue
                    && ($reminder->target_odometer - $reminder->vehicle->current_odometer)
                        <= $reminder->threshold_km;

                if ($reminder->reminder_type === 'date') {
                    $isOverdue = $dateOverdue;
                    $isUpcoming = $dateUpcoming;
                } elseif ($reminder->reminder_type === 'odometer') {
                    $isOverdue = $kmOverdue;
                    $isUpcoming = $kmUpcoming;
                } else {
                    $isOverdue = $dateOverdue || $kmOverdue;
                    $isUpcoming = $dateUpcoming || $kmUpcoming;
                }

                if ($isCompleted) {
                    $status = 'Selesai';
                    $statusClass = 'border-emerald-200 bg-emerald-50 text-emerald-700';
                    $statusDot = 'bg-emerald-500';
                } elseif ($isInactive) {
                    $status = 'Nonaktif';
                    $statusClass = 'border-slate-200 bg-slate-100 text-slate-600';
                    $statusDot = 'bg-slate-400';
                } elseif ($isOverdue) {
                    $status = 'Terlambat';
                    $statusClass = 'border-red-200 bg-red-50 text-red-700';
                    $statusDot = 'bg-red-500';
                } elseif ($isUpcoming) {
                    $status = 'Segera';
                    $statusClass = 'border-amber-200 bg-amber-50 text-amber-700';
                    $statusDot = 'bg-amber-500';
                } else {
                    $status = 'Terjadwal';
                    $statusClass = 'border-blue-200 bg-blue-50 text-blue-700';
                    $statusDot = 'bg-blue-500';
                }
            @endphp

            {{-- Header halaman --}}
            <div class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 p-6 shadow-xl sm:p-8">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-blue-400/10 blur-3xl"></div>

                <div class="relative">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-3 py-1 text-xs font-semibold text-cyan-200">
                        <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                        VEHICLE MAINTENANCE
                    </div>

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div class="min-w-0">
                            <h1 class="break-words text-2xl font-bold tracking-tight text-white sm:text-3xl">
                                {{ $reminder->title }}
                            </h1>
                            <p class="mt-2 text-sm text-blue-100/80">
                                Detail informasi pengingat perawatan kendaraan.
                            </p>

                            <span class="mt-4 inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-bold {{ $statusClass }}">
                                <span class="h-2 w-2 rounded-full {{ $statusDot }}"></span>
                                {{ $status }}
                            </span>
                        </div>

                        <a href="{{ route('service-reminders.index') }}"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl border border-white/20 bg-white/10 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-white/20">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

            {{-- Ringkasan status --}}
            <div class="mb-6 grid gap-4 sm:grid-cols-3">

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                        </svg>
                    </div>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Jenis Pengingat
                    </p>
                    <p class="mt-1 text-base font-bold text-slate-800">
                        @switch($reminder->reminder_type)
                            @case('date')
                                Tanggal
                                @break
                            @case('odometer')
                                Odometer
                                @break
                            @case('both')
                                Tanggal dan Odometer
                                @break
                        @endswitch
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                        </svg>
                    </div>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Tanggal Target
                    </p>
                    <p class="mt-1 text-base font-bold text-slate-800">
                        {{ $reminder->target_date ? $reminder->target_date->format('d-m-Y') : '-' }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 14l4-4m-4 4a2 2 0 100-4 2 2 0 000 4zm0 7a9 9 0 100-18 9 9 0 000 18z" />
                        </svg>
                    </div>
                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Target Odometer
                    </p>
                    <p class="mt-1 text-base font-bold text-slate-800">
                        {{ $reminder->target_odometer !== null ? number_format($reminder->target_odometer, 0, ',', '.') . ' km' : '-' }}
                    </p>
                </div>

            </div>

            {{-- Informasi kendaraan --}}
            <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 13l2-5h14l2 5m-18 0v5h2v-2h14v2h2v-5M5 13h14M7 17h.01M17 17h.01" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-800">Informasi Kendaraan</h2>
                        <p class="text-xs text-slate-500">Kendaraan yang terhubung dengan pengingat ini.</p>
                    </div>
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Nama Kendaraan</p>
                        <p class="mt-1 font-semibold text-slate-800">{{ $reminder->vehicle->name }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Merek dan Model</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $reminder->vehicle->brand }} {{ $reminder->vehicle->model }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Odometer Saat Ini</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ number_format($reminder->vehicle->current_odometer, 0, ',', '.') }} km
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Status Pengingat</p>
                        <p class="mt-1 font-semibold {{ $reminder->is_active ? 'text-emerald-600' : 'text-slate-500' }}">
                            {{ $reminder->is_active ? 'Aktif' : 'Nonaktif' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Pengaturan target --}}
            <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-800">Pengaturan Pengingat</h2>
                        <p class="text-xs text-slate-500">Target dan ambang notifikasi pengingat.</p>
                    </div>
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Batas Pengingat Hari
                        </p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $reminder->threshold_days }} hari
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Batas Pengingat Kilometer
                        </p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ number_format($reminder->threshold_km, 0, ',', '.') }} km
                        </p>
                    </div>
                </div>
            </div>

            {{-- Riwayat pengingat --}}
            <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="font-bold text-slate-800">Riwayat Pengingat</h2>
                        <p class="text-xs text-slate-500">Informasi waktu pembuatan dan penyelesaian.</p>
                    </div>
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-2 sm:p-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Dibuat Pada</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $reminder->created_at->format('d-m-Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">Diselesaikan Pada</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $reminder->completed_at ? $reminder->completed_at->format('d-m-Y H:i') : '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Catatan --}}
            @if ($reminder->notes)
                <div class="mb-6 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
                    <div class="flex items-center gap-3 border-b border-slate-100 px-6 py-5 sm:px-8">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="font-bold text-slate-800">Catatan Pengingat</h2>
                            <p class="text-xs text-slate-500">Keterangan tambahan untuk pengingat ini.</p>
                        </div>
                    </div>

                    <div class="p-6 sm:p-8">
                        <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $reminder->notes }}</p>
                    </div>
                </div>
            @endif

            {{-- Aksi --}}
            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                <h2 class="font-bold text-slate-800">Tindakan Pengingat</h2>
                <p class="mt-1 text-sm text-slate-500">
                    Kelola atau selesaikan pengingat servis ini.
                </p>

                <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:flex-wrap">

                    <a href="{{ route('service-reminders.edit', $reminder->id) }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M16 4l4 4M4 20l4-.8L19 8a2.8 2.8 0 00-4-4L4 15l-.8 5z" />
                        </svg>
                        Edit Pengingat
                    </a>

                    @if (!$isCompleted)
                        <form action="{{ route('service-reminders.complete', $reminder->id) }}"
                            method="POST"
                            onsubmit="return confirm('Tandai pengingat ini sebagai selesai?')">
                            @csrf
                            <button type="submit"
                                class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3 text-sm font-bold text-emerald-700 transition hover:bg-emerald-100">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                                Tandai Selesai
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('service-reminders.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                        Kembali ke Daftar
                    </a>

                </div>
            </div>

            <p class="mt-5 text-center text-xs text-slate-400">
                ServisKu — Kelola perawatan kendaraan dengan lebih teratur.
            </p>

        </div>
    </div>
</x-app-layout>
