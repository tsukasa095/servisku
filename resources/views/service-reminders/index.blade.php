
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
                <h2 class="text-lg font-bold text-slate-800">Pengingat Servis</h2>
                <p class="text-xs text-slate-500">Kelola jadwal perawatan kendaraan</p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header halaman --}}
            <div class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 p-6 shadow-xl sm:p-8">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-blue-400/10 blur-3xl"></div>

                <div class="relative flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div class="max-w-xl">
                        <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-3 py-1 text-xs font-semibold text-cyan-200">
                            <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                            VEHICLE MAINTENANCE
                        </div>

                        <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            Pengingat Servis
                        </h1>

                        <p class="mt-2 text-sm leading-relaxed text-blue-100/80 sm:text-base">
                            Pantau jadwal perawatan kendaraan agar setiap servis dapat dilakukan tepat waktu.
                        </p>
                    </div>

                    <a href="{{ route('service-reminders.create') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-cyan-400 px-5 py-3 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-950/20 transition hover:-translate-y-0.5 hover:bg-cyan-300">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Pengingat
                    </a>
                </div>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800">
                    <div class="flex items-center gap-2 font-semibold">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.5A2 2 0 003.5 21h17a2 2 0 001.7-2.5L13.7 3.9a2 2 0 00-3.4 0z" />
                        </svg>
                        Terjadi kesalahan
                    </div>
                    <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Daftar pengingat --}}
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-lg font-bold text-slate-800">Daftar Pengingat</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Informasi target dan status pengingat kendaraan Anda.
                    </p>
                </div>
                <p class="text-sm font-medium text-slate-500">
                    {{ $reminders->total() }} pengingat
                </p>
            </div>

            @if ($reminders->count() > 0)

                <div class="space-y-4">
                    @foreach ($reminders as $reminder)

                        @php
                            $isCompleted = $reminder->completed_at !== null;
                            $isInactive = !$reminder->is_active;

                            $today = $today->copy()->startOfDay();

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

                            $isOverdue = false;
                            $isUpcoming = false;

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

                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-blue-200 hover:shadow-lg">

                            <div class="p-5 sm:p-6">
                                <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                                    {{-- Informasi pengingat --}}
                                    <div class="min-w-0 flex-1">
                                        <div class="flex flex-wrap items-center gap-3">
                                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                                @if ($reminder->reminder_type === 'date')
                                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                                                    </svg>
                                                @elseif ($reminder->reminder_type === 'odometer')
                                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M12 14l4-4m-4 4a2 2 0 100-4 2 2 0 000 4zm0 7a9 9 0 100-18 9 9 0 000 18z" />
                                                    </svg>
                                                @else
                                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                @endif
                                            </div>

                                            <div class="min-w-0">
                                                <h3 class="break-words text-base font-bold text-slate-800 sm:text-lg">
                                                    {{ $reminder->title }}
                                                </h3>
                                                <p class="mt-0.5 text-xs font-medium uppercase tracking-wider text-slate-400">
                                                    {{ ucfirst($reminder->reminder_type) }} Reminder
                                                </p>
                                            </div>

                                            <span class="inline-flex items-center gap-2 rounded-full border px-3 py-1 text-xs font-bold {{ $statusClass }}">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>
                                                {{ $status }}
                                            </span>
                                        </div>

                                        <div class="mt-5 grid gap-3 sm:grid-cols-2">

                                            {{-- Kendaraan --}}
                                            <div class="rounded-xl bg-slate-50 p-3">
                                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                    Kendaraan
                                                </p>
                                                <p class="mt-1 font-semibold text-slate-800">
                                                    {{ $reminder->vehicle->name }}
                                                </p>
                                                <p class="mt-0.5 text-sm text-slate-500">
                                                    {{ $reminder->vehicle->brand }}
                                                    {{ $reminder->vehicle->model }}
                                                </p>
                                            </div>

                                            {{-- Target --}}
                                            <div class="rounded-xl bg-slate-50 p-3">
                                                <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                                    Target Pengingat
                                                </p>

                                                @if ($reminder->target_date)
                                                    <p class="mt-1 flex items-center gap-2 text-sm font-semibold text-slate-800">
                                                        <svg class="h-4 w-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                                d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                                                        </svg>
                                                        {{ $reminder->target_date->format('d-m-Y') }}
                                                    </p>
                                                @endif

                                                @if ($reminder->target_odometer !== null)
                                                    <p class="mt-1 flex items-center gap-2 text-sm font-semibold text-slate-800">
                                                        <svg class="h-4 w-4 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                                d="M12 14l4-4m-4 4a2 2 0 100-4 2 2 0 000 4zm0 7a9 9 0 100-18 9 9 0 000 18z" />
                                                        </svg>
                                                        {{ number_format($reminder->target_odometer, 0, ',', '.') }} km
                                                    </p>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Aksi --}}
                                    <div class="flex flex-wrap items-center gap-2 border-t border-slate-100 pt-4 lg:w-52 lg:shrink-0 lg:flex-col lg:items-stretch lg:border-l lg:border-t-0 lg:pl-5 lg:pt-0">

                                        <a href="{{ route('service-reminders.show', $reminder->id) }}"
                                           class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-slate-200 px-3 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700 lg:w-full">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                                <circle cx="12" cy="12" r="3" stroke-width="1.8" />
                                            </svg>
                                            Detail
                                        </a>

                                        <a href="{{ route('service-reminders.edit', $reminder->id) }}"
                                           class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-blue-200 bg-blue-50 px-3 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100 lg:w-full">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M16 4l4 4M4 20l4-.8L19 8a2.8 2.8 0 00-4-4L4 15l-.8 5z" />
                                            </svg>
                                            Edit
                                        </a>

                                        @if (!$isCompleted)
                                            <form action="{{ route('service-reminders.complete', $reminder->id) }}"
                                                  method="POST"
                                                  class="flex-1 lg:w-full"
                                                  onsubmit="return confirm('Tandai pengingat ini sebagai selesai?')">
                                                @csrf
                                                <button type="submit"
                                                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-3 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-100">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M5 13l4 4L19 7" />
                                                    </svg>
                                                    Selesaikan
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('service-reminders.destroy', $reminder->id) }}"
                                              method="POST"
                                              class="flex-1 lg:w-full"
                                              onsubmit="return confirm('Yakin ingin menghapus pengingat ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                        d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                                </svg>
                                                Hapus
                                            </button>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-6 rounded-2xl border border-slate-200 bg-white px-5 py-4 shadow-sm">
                    {{ $reminders->links() }}
                </div>

            @else

                {{-- Empty state --}}
                <div class="rounded-3xl border border-slate-200 bg-white px-6 py-14 text-center shadow-sm">
                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-blue-50 text-blue-500">
                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>

                    <h3 class="mt-5 text-xl font-bold text-slate-800">
                        Belum Ada Pengingat Servis
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-slate-500">
                        Anda belum memiliki pengingat perawatan kendaraan. Buat pengingat pertama agar jadwal servis kendaraan lebih teratur.
                    </p>

                    <a href="{{ route('service-reminders.create') }}"
                       class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Buat Pengingat
                    </a>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
