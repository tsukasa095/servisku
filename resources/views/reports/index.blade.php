
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M9 12h6m-6 4h6M9 8h6m-9 13h12a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
            </div>
            <div>
                <h2 class="text-lg font-bold text-slate-800">Laporan Servis</h2>
                <p class="text-xs text-slate-500">Ringkasan perawatan dan pengeluaran kendaraan</p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Header laporan --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 p-6 shadow-xl sm:p-8">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-blue-400/10 blur-3xl"></div>

                <div class="relative flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-3 py-1 text-xs font-semibold text-cyan-200">
                            <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                            SERVICE ANALYTICS
                        </div>

                        <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            Laporan Servis Kendaraan
                        </h1>

                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-blue-100/80">
                            Pantau riwayat perawatan dan pengeluaran servis kendaraan Anda melalui satu ringkasan.
                        </p>
                    </div>

                    <div class="hidden h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-white/10 bg-white/10 text-cyan-200 sm:flex">
                        <svg class="h-10 w-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 19V5m0 14h17M8 15l3-4 3 2 5-7" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Ringkasan laporan --}}
            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- Total riwayat servis --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">
                                Total Riwayat Servis
                            </p>
                            <h3 class="mt-3 text-3xl font-bold tracking-tight text-slate-800">
                                {{ $totalRecords }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-400">
                                Jumlah catatan servis kendaraan
                            </p>
                        </div>

                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M9 12h6m-6 4h6m-9 5h12a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-blue-50">
                        <div class="h-full w-full rounded-full bg-blue-500"></div>
                    </div>
                </div>

                {{-- Total biaya servis --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-500">
                                Total Biaya Servis
                            </p>
                            <h3 class="mt-3 break-words text-2xl font-bold tracking-tight text-emerald-600 sm:text-3xl">
                                Rp {{ number_format($totalCost, 0, ',', '.') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-400">
                                Akumulasi biaya seluruh riwayat servis
                            </p>
                        </div>

                        <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                    d="M12 8c-2.2 0-4 .9-4 2s1.8 2 4 2 4 .9 4 2-1.8 2-4 2m0-8V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-5 h-1.5 overflow-hidden rounded-full bg-emerald-50">
                        <div class="h-full w-full rounded-full bg-emerald-500"></div>
                    </div>
                </div>

            </div>

            {{-- Tabel riwayat servis --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                <div class="flex flex-col gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-8">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Riwayat Servis
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Daftar catatan perawatan kendaraan yang tersimpan.
                        </p>
                    </div>

                    <div class="inline-flex w-fit items-center gap-2 rounded-xl bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        Data Servis
                    </div>
                </div>

                @if ($serviceRecords->count() > 0)

                    {{-- Tampilan desktop --}}
                    <div class="hidden overflow-x-auto md:block">
                        <table class="min-w-full divide-y divide-slate-100">

                            <thead class="bg-slate-50/80">
                                <tr>
                                    <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Tanggal
                                    </th>
                                    <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Kendaraan
                                    </th>
                                    <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Jenis Servis
                                    </th>
                                    <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Kilometer
                                    </th>
                                    <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Bengkel
                                    </th>
                                    <th class="whitespace-nowrap px-6 py-4 text-right text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Biaya
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 bg-white">
                                @foreach ($serviceRecords as $record)
                                    <tr class="transition hover:bg-blue-50/40">

                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-700">
                                            {{ $record->service_date->format('d-m-Y') }}
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                            d="M3 13l2-5h14l2 5m-18 0v5h2v-2h14v2h2v-5M5 13h14" />
                                                    </svg>
                                                </div>
                                                <span class="whitespace-nowrap text-sm font-semibold text-slate-800">
                                                    {{ $record->vehicle->name }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <span class="inline-flex rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                                {{ ucwords(str_replace('_', ' ', $record->service_type)) }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                            {{ number_format($record->odometer, 0, ',', '.') }} km
                                        </td>

                                        <td class="px-6 py-4 text-sm text-slate-600">
                                            {{ $record->workshop_name ?? '-' }}
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-right text-sm font-bold text-slate-800">
                                            Rp {{ number_format($record->cost, 0, ',', '.') }}
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>

                    {{-- Tampilan mobile --}}
                    <div class="divide-y divide-slate-100 md:hidden">
                        @foreach ($serviceRecords as $record)
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                    d="M3 13l2-5h14l2 5m-18 0v5h2v-2h14v2h2v-5M5 13h14" />
                                            </svg>
                                        </div>
                                        <div class="min-w-0">
                                            <h3 class="truncate text-sm font-bold text-slate-800">
                                                {{ $record->vehicle->name }}
                                            </h3>
                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $record->service_date->format('d-m-Y') }}
                                            </p>
                                        </div>
                                    </div>

                                    <span class="shrink-0 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                        {{ ucwords(str_replace('_', ' ', $record->service_type)) }}
                                    </span>
                                </div>

                                <div class="mt-4 grid grid-cols-2 gap-4 rounded-xl bg-slate-50 p-4">
                                    <div>
                                        <p class="text-xs text-slate-400">Kilometer</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-700">
                                            {{ number_format($record->odometer, 0, ',', '.') }} km
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-slate-400">Biaya</p>
                                        <p class="mt-1 text-sm font-bold text-emerald-600">
                                            Rp {{ number_format($record->cost, 0, ',', '.') }}
                                        </p>
                                    </div>

                                    <div class="col-span-2">
                                        <p class="text-xs text-slate-400">Bengkel</p>
                                        <p class="mt-1 text-sm font-medium text-slate-700">
                                            {{ $record->workshop_name ?? '-' }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="border-t border-slate-100 px-6 py-5 sm:px-8">
                        {{ $serviceRecords->links() }}
                    </div>

                @else

                    {{-- Data kosong --}}
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-500">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12h6m-6 4h6m-9 5h12a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>

                        <h3 class="mt-5 text-base font-bold text-slate-800">
                            Belum Ada Riwayat Servis
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-slate-500">
                            Riwayat servis kendaraan Anda akan ditampilkan di sini setelah data servis ditambahkan.
                        </p>
                    </div>

                @endif

            </div>

            <p class="text-center text-xs text-slate-400">
                ServisKu — Kelola perawatan kendaraan dengan lebih teratur.
            </p>

        </div>
    </div>
</x-app-layout>
