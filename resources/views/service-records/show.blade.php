
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">
                Vehicle Maintenance
            </p>
            <h2 class="mt-1 text-xl font-bold tracking-tight text-slate-800">
                Detail Riwayat Servis
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Hero Section --}}
            <div class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 px-6 py-8 shadow-xl sm:px-9 sm:py-10">
                <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>
                <div class="absolute -bottom-28 right-1/3 h-64 w-64 rounded-full bg-blue-400/20 blur-3xl"></div>

                <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-cyan-300/30 bg-cyan-300/10 px-3 py-1 text-xs font-semibold tracking-wide text-cyan-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-cyan-300"></span>
                            SERVICE RECORD DETAILS
                        </span>

                        <h3 class="mt-4 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            Informasi
                            <span class="text-cyan-300">Perawatan Kendaraan.</span>
                        </h3>

                        <p class="mt-3 text-sm leading-6 text-blue-100/80 sm:text-base">
                            Lihat informasi lengkap mengenai perawatan dan biaya servis kendaraan Anda.
                        </p>
                    </div>

                    <a href="{{ route('service-records.edit', $serviceRecord->id) }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-cyan-400 px-5 py-3 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-950/20 transition hover:-translate-y-0.5 hover:bg-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300 focus:ring-offset-2 focus:ring-offset-blue-900">
                        <svg class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M16.862 4.487l1.651-1.651a2.121 2.121 0 013 3l-9.193 9.193a4 4 0 01-1.697 1.017l-3.123.936.936-3.123a4 4 0 011.017-1.697l7.409-7.675z"/>
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M19 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h6"/>
                        </svg>
                        Edit Riwayat
                    </a>
                </div>
            </div>

            {{-- Ringkasan Biaya --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-500">
                            Jenis Servis
                        </p>
                    </div>

                    <p class="mt-4 text-lg font-bold text-slate-800">
                        {{ ucwords(str_replace('_', ' ', $serviceRecord->service_type)) }}
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                            <svg class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M12 7v5l3 2"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-slate-500">
                            Tanggal Servis
                        </p>
                    </div>

                    <p class="mt-4 text-lg font-bold text-slate-800">
                        {{ $serviceRecord->service_date->format('d-m-Y') }}
                    </p>
                </div>

                <div class="rounded-2xl border border-emerald-200 bg-gradient-to-br from-emerald-50 to-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">
                            <svg class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2"/>
                                <circle cx="12" cy="12" r="9"/>
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-emerald-700">
                            Total Biaya Servis
                        </p>
                    </div>

                    <p class="mt-4 text-xl font-extrabold tracking-tight text-emerald-800">
                        Rp {{ number_format((float) $serviceRecord->cost, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            {{-- Informasi Kendaraan --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M5 17h14l1-5-2-5H6l-2 5 1 5zm0 0v2m14-2v2M7 12h.01M17 12h.01M4 12h16"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Informasi Kendaraan
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Identitas kendaraan yang mendapatkan perawatan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 sm:p-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Nama Kendaraan
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $serviceRecord->vehicle->name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Merek dan Model
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $serviceRecord->vehicle->brand }}
                            {{ $serviceRecord->vehicle->model }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Jenis Kendaraan
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ ucfirst($serviceRecord->vehicle->vehicle_type) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Nomor Polisi
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $serviceRecord->vehicle->plate_number ?: '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Informasi Servis --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                            <svg class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="1.8"
                                      d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>

                        <div>
                            <h3 class="font-bold text-slate-800">
                                Informasi Servis
                            </h3>
                            <p class="mt-0.5 text-xs text-slate-500">
                                Rincian pelaksanaan perawatan kendaraan.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 sm:p-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Tanggal Servis
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $serviceRecord->service_date->format('d-m-Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Jenis Servis
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ ucwords(str_replace('_', ' ', $serviceRecord->service_type)) }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Odometer
                        </p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ number_format($serviceRecord->odometer, 0, ',', '.') }} km
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                            Biaya Servis
                        </p>
                        <p class="mt-2 font-bold text-emerald-700">
                            Rp {{ number_format((float) $serviceRecord->cost, 0, ',', '.') }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <div class="border-t border-slate-100 pt-5">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Nama Bengkel
                            </p>
                            <p class="mt-2 text-sm font-medium text-slate-700">
                                {{ $serviceRecord->workshop_name ?: '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <div class="rounded-2xl bg-slate-50 p-4 sm:p-5">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Deskripsi Servis
                            </p>
                            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $serviceRecord->description ?: '-' }}</p>
                        </div>
                    </div>

                    <div class="sm:col-span-2">
                        <div class="rounded-2xl bg-slate-50 p-4 sm:p-5">
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                Catatan Tambahan
                            </p>
                            <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-700">{{ $serviceRecord->notes ?: '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informasi Waktu --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex items-center gap-2">
                    <svg class="h-5 w-5 text-slate-400" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="1.8" d="M12 7v5l3 2"/>
                    </svg>
                    <h3 class="text-sm font-bold text-slate-700">
                        Informasi Waktu Pencatatan
                    </h3>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs text-slate-400">Dibuat</p>
                        <p class="mt-1 text-sm font-medium text-slate-700">
                            {{ $serviceRecord->created_at->format('d-m-Y H:i') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Terakhir diperbarui</p>
                        <p class="mt-1 text-sm font-medium text-slate-700">
                            {{ $serviceRecord->updated_at->format('d-m-Y H:i') }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex flex-col-reverse justify-between gap-3 sm:flex-row sm:items-center">
                <a href="{{ route('service-records.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-5 w-5" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Riwayat Servis
                </a>

                <form action="{{ route('service-records.destroy', $serviceRecord->id) }}"
                      method="POST"
                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat servis ini?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-red-50 px-5 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-100 sm:w-auto">
                        <svg class="h-5 w-5" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3m-9 0h14"/>
                        </svg>
                        Hapus Riwayat
                    </button>
                </form>
            </div>

            <div class="flex items-center justify-center gap-2 pb-2 text-xs text-slate-400">
                <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                ServisKu · Vehicle Maintenance Management
            </div>
        </div>
    </div>
</x-app-layout>
