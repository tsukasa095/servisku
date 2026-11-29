
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">SERVISKU WORKSPACE</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                Detail Kendaraan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Informasi lengkap, riwayat perawatan, dan pengingat kendaraan.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Vehicle overview --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-blue-950 to-blue-800 p-6 shadow-sm sm:p-8">
                <div class="absolute -right-12 -top-16 h-64 w-64 rounded-full border border-white/10"></div>
                <div class="absolute -right-2 -top-6 h-40 w-40 rounded-full border border-white/10"></div>

                <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-cyan-300">
                            Vehicle Overview
                        </p>

                        <h3 class="mt-3 text-3xl font-bold text-white">
                            {{ $vehicle->name }}
                        </h3>

                        <p class="mt-2 text-base text-blue-100">
                            {{ $vehicle->brand }} {{ $vehicle->model }}
                        </p>

                        <div class="mt-4 flex flex-wrap items-center gap-2">
                            <span class="rounded-lg border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">
                                {{ strtoupper($vehicle->vehicle_type) }}
                            </span>

                            <span class="rounded-lg border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">
                                {{ $vehicle->plate_number ?? 'Nomor polisi belum diisi' }}
                            </span>
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 sm:items-end">
                        <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-white/20 bg-white/10">
                            @if (strtolower($vehicle->vehicle_type) === 'car')
                                <svg class="h-12 w-12 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M3 13l1.5-5h15L21 13M5 13v5m14-5v5M3 13h18M6 18h.01M18 18h.01M5 8l1-3h12l1 3" />
                                </svg>
                            @else
                                <svg class="h-12 w-12 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="6" cy="17" r="3" stroke-width="1.5"/>
                                    <circle cx="18" cy="17" r="3" stroke-width="1.5"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M6 17l4-9h4l4 9M10 8l-2-3m6 3l2-3" />
                                </svg>
                            @endif
                        </div>

                        <a href="{{ route('vehicles.edit', $vehicle) }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-blue-700 shadow-sm transition hover:bg-blue-50">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.5-9.5a2.1 2.1 0 013 3L12 17l-4 1 1-4 9.5-9.5z" />
                            </svg>
                            Edit Kendaraan
                        </a>
                    </div>
                </div>
            </div>

            {{-- Vehicle information --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M13 16h-1v-4h-1m1-4h.01M12 22a10 10 0 110-20 10 10 0 010 20z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-900">Informasi Kendaraan</h3>
                            <p class="text-xs text-slate-500">Data identitas dan penggunaan kendaraan</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                            Jenis Kendaraan
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ ucfirst($vehicle->vehicle_type) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                            Nomor Polisi
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $vehicle->plate_number ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                            Tahun Kendaraan
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $vehicle->year ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                            Merek dan Model
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $vehicle->brand }} {{ $vehicle->model }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                            Kilometer Saat Ini
                        </p>
                        <p class="mt-2 text-lg font-bold text-blue-600">
                            {{ number_format($vehicle->current_odometer, 0, ',', '.') }}
                            <span class="text-sm font-medium text-slate-500">km</span>
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-slate-400">
                            Tanggal Pembelian
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $vehicle->purchase_date?->format('d-m-Y') ?? '-' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Service history --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-900">Riwayat Servis</h3>
                            <p class="text-xs text-slate-500">Catatan perawatan kendaraan</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @forelse ($vehicle->serviceRecords as $record)
                        <div class="relative mb-5 border-b border-slate-100 pb-5 last:mb-0 last:border-0 last:pb-0">
                            <div class="flex flex-col justify-between gap-4 sm:flex-row">
                                <div class="flex gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M9 12l2 2 4-4m5-3v5a9 9 0 11-18 0V7l9-4 9 4z" />
                                        </svg>
                                    </div>

                                    <div>
                                        <h4 class="font-semibold text-slate-900">
                                            {{ ucwords(str_replace('_', ' ', $record->service_type)) }}
                                        </h4>

                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $record->service_date->format('d-m-Y') }}
                                        </p>

                                        <div class="mt-3 space-y-1.5 text-sm text-slate-600">
                                            <p>
                                                Kilometer:
                                                <span class="font-medium text-slate-800">
                                                    {{ number_format($record->odometer, 0, ',', '.') }} km
                                                </span>
                                            </p>

                                            <p>
                                                Bengkel:
                                                <span class="font-medium text-slate-800">
                                                    {{ $record->workshop_name ?? '-' }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                </div>

                                <div class="sm:text-right">
                                    <p class="text-xs text-slate-400">Biaya Servis</p>
                                    <p class="mt-1 text-lg font-bold text-slate-900">
                                        Rp {{ number_format($record->cost, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            @if ($record->description)
                                <div class="mt-4 rounded-xl bg-slate-50 p-4">
                                    <p class="text-xs font-semibold text-slate-500">
                                        Keterangan
                                    </p>
                                    <p class="mt-1 text-sm leading-6 text-slate-600">
                                        {{ $record->description }}
                                    </p>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                        d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="mt-3 font-semibold text-slate-700">
                                Belum Ada Riwayat Servis
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Riwayat perawatan kendaraan akan ditampilkan di sini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Service reminders --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-900">Pengingat Servis</h3>
                            <p class="text-xs text-slate-500">Jadwal dan target perawatan kendaraan</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    @forelse ($vehicle->serviceReminders as $reminder)
                        <div class="mb-5 border-b border-slate-100 pb-5 last:mb-0 last:border-0 last:pb-0">

                            <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                                <div>
                                    <h4 class="font-semibold text-slate-900">
                                        {{ $reminder->title }}
                                    </h4>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Jenis pengingat:
                                        {{ ucfirst($reminder->reminder_type) }}
                                    </p>
                                </div>

                                <div>
                                    @if ($reminder->completed_at)
                                        <span class="inline-flex rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                            Selesai
                                        </span>
                                    @elseif (!$reminder->is_active)
                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-600">
                                            Tidak Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                            Aktif
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                                @if ($reminder->target_date)
                                    <div class="rounded-xl bg-slate-50 p-4">
                                        <p class="text-xs text-slate-400">Target Tanggal</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-800">
                                            {{ $reminder->target_date->format('d-m-Y') }}
                                        </p>
                                    </div>
                                @endif

                                @if ($reminder->target_odometer !== null)
                                    <div class="rounded-xl bg-slate-50 p-4">
                                        <p class="text-xs text-slate-400">Target Kilometer</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-800">
                                            {{ number_format($reminder->target_odometer, 0, ',', '.') }} km
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="py-8 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                        d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-12 0v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 01-6 0" />
                                </svg>
                            </div>
                            <p class="mt-3 font-semibold text-slate-700">
                                Belum Ada Pengingat Servis
                            </p>
                            <p class="mt-1 text-sm text-slate-500">
                                Pengingat perawatan kendaraan akan ditampilkan di sini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Back navigation --}}
            <div class="flex justify-start">
                <a href="{{ route('vehicles.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-100">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Daftar Kendaraan
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
