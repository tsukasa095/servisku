
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">
                Vehicle Maintenance
            </p>
            <h2 class="mt-1 text-xl font-bold tracking-tight text-slate-800">
                Riwayat Servis Kendaraan
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Pesan berhasil --}}
            @if (session('success'))
                <div class="flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Pesan error --}}
            @if (session('error'))
                <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2"
                              d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Hero Section --}}
            <div class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 px-6 py-8 shadow-xl sm:px-9 sm:py-10">
                <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>
                <div class="absolute -bottom-28 right-1/3 h-64 w-64 rounded-full bg-blue-400/20 blur-3xl"></div>

                <div class="relative flex flex-col justify-between gap-7 sm:flex-row sm:items-center">
                    <div class="max-w-2xl">
                        <span class="inline-flex items-center gap-2 rounded-full border border-cyan-300/30 bg-cyan-300/10 px-3 py-1 text-xs font-semibold tracking-wide text-cyan-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-cyan-300"></span>
                            SERVICE MANAGEMENT
                        </span>

                        <h3 class="mt-4 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                            Semua Perawatan,
                            <span class="text-cyan-300">Tercatat Rapi.</span>
                        </h3>

                        <p class="mt-3 max-w-xl text-sm leading-6 text-blue-100/80 sm:text-base">
                            Pantau riwayat perawatan, biaya servis, dan kondisi kendaraan Anda dalam satu tempat.
                        </p>
                    </div>

                    <a href="{{ route('service-records.create') }}"
                       class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-cyan-400 px-5 py-3 text-sm font-bold text-slate-950 shadow-lg shadow-cyan-950/20 transition hover:-translate-y-0.5 hover:bg-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-300 focus:ring-offset-2 focus:ring-offset-blue-900">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Riwayat Servis
                    </a>
                </div>
            </div>

            {{-- Daftar Riwayat Servis --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                <div class="flex flex-col gap-2 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-800">
                            Daftar Riwayat Servis
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Catatan perawatan dan biaya servis kendaraan Anda.
                        </p>
                    </div>

                    <div class="inline-flex w-fit items-center gap-2 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                             stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Catatan Servis
                    </div>
                </div>

                @if ($serviceRecords->count() > 0)

                    {{-- Tampilan Desktop --}}
                    <div class="hidden overflow-x-auto md:block">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50/80">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Kendaraan
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Tanggal Servis
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Jenis Servis
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Odometer
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Biaya
                                    </th>
                                    <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider text-slate-500">
                                        Aksi
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100">
                                @foreach ($serviceRecords as $record)
                                    <tr class="transition hover:bg-blue-50/40">
                                        <td class="whitespace-nowrap px-6 py-4">
                                            <div class="flex items-center gap-3">
                                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                                    <svg class="h-5 w-5" fill="none"
                                                         viewBox="0 0 24 24"
                                                         stroke="currentColor">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              stroke-width="1.8"
                                                              d="M5 17h14l1-5-2-5H6l-2 5 1 5zm0 0v2m14-2v2M7 12h.01M17 12h.01M4 12h16"/>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p class="font-semibold text-slate-800">
                                                        {{ $record->vehicle->name }}
                                                    </p>
                                                    <p class="mt-0.5 text-xs text-slate-500">
                                                        {{ $record->vehicle->brand }}
                                                        {{ $record->vehicle->model }}
                                                    </p>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-sm text-slate-600">
                                            {{ $record->service_date->format('d-m-Y') }}
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4">
                                            <span class="inline-flex rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700">
                                                {{ ucwords(str_replace('_', ' ', $record->service_type)) }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4 text-sm font-medium text-slate-700">
                                            {{ number_format($record->odometer, 0, ',', '.') }}
                                            <span class="text-xs font-normal text-slate-400">km</span>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4">
                                            <span class="text-sm font-bold text-slate-800">
                                                Rp {{ number_format((float) $record->cost, 0, ',', '.') }}
                                            </span>
                                        </td>

                                        <td class="whitespace-nowrap px-6 py-4">
                                            <div class="flex items-center justify-center gap-2">
                                                <a href="{{ route('service-records.show', $record->id) }}"
                                                   class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                                    Detail
                                                </a>

                                                <a href="{{ route('service-records.edit', $record->id) }}"
                                                   class="rounded-lg bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-700 transition hover:bg-amber-100">
                                                    Edit
                                                </a>

                                                <form action="{{ route('service-records.destroy', $record->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat servis ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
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

                    {{-- Tampilan Mobile --}}
                    <div class="space-y-4 p-4 md:hidden">
                        @foreach ($serviceRecords as $record)
                            <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                                <div class="flex items-start gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                        <svg class="h-5 w-5" fill="none"
                                             viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round"
                                                  stroke-linejoin="round"
                                                  stroke-width="1.8"
                                                  d="M5 17h14l1-5-2-5H6l-2 5 1 5zm0 0v2m14-2v2M7 12h.01M17 12h.01M4 12h16"/>
                                        </svg>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <h4 class="font-bold text-slate-800">
                                            {{ $record->vehicle->name }}
                                        </h4>
                                        <p class="text-xs text-slate-500">
                                            {{ $record->vehicle->brand }}
                                            {{ $record->vehicle->model }}
                                        </p>
                                        <span class="mt-2 inline-flex rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                            {{ ucwords(str_replace('_', ' ', $record->service_type)) }}
                                        </span>
                                    </div>
                                </div>

                                <div class="mt-4 grid grid-cols-2 gap-3 rounded-xl bg-slate-50 p-3">
                                    <div>
                                        <p class="text-xs text-slate-400">Tanggal Servis</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-700">
                                            {{ $record->service_date->format('d-m-Y') }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs text-slate-400">Odometer</p>
                                        <p class="mt-1 text-sm font-semibold text-slate-700">
                                            {{ number_format($record->odometer, 0, ',', '.') }} km
                                        </p>
                                    </div>

                                    <div class="col-span-2 border-t border-slate-200 pt-3">
                                        <p class="text-xs text-slate-400">Biaya Servis</p>
                                        <p class="mt-1 text-base font-bold text-slate-800">
                                            Rp {{ number_format((float) $record->cost, 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-4 flex flex-wrap items-center gap-2">
                                    <a href="{{ route('service-records.show', $record->id) }}"
                                       class="flex-1 rounded-lg bg-blue-50 px-3 py-2.5 text-center text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                        Detail
                                    </a>

                                    <a href="{{ route('service-records.edit', $record->id) }}"
                                       class="flex-1 rounded-lg bg-amber-50 px-3 py-2.5 text-center text-xs font-semibold text-amber-700 transition hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('service-records.destroy', $record->id) }}"
                                          method="POST"
                                          class="flex-1"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus riwayat servis ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full rounded-lg bg-red-50 px-3 py-2.5 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Pagination --}}
                    <div class="border-t border-slate-100 px-6 py-5">
                        {{ $serviceRecords->links() }}
                    </div>

                @else

                    {{-- Empty State --}}
                    <div class="px-6 py-16 text-center">
                        <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-blue-50 text-blue-500">
                            <svg class="h-10 w-10" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="1.5"
                                      d="M5 17h14l1-5-2-5H6l-2 5 1 5zm0 0v2m14-2v2M7 12h.01M17 12h.01M4 12h16"/>
                            </svg>
                        </div>

                        <h4 class="mt-6 text-lg font-bold text-slate-800">
                            Belum Ada Riwayat Servis
                        </h4>

                        <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                            Anda belum memiliki catatan servis kendaraan. Mulai dokumentasikan perawatan kendaraan agar riwayat dan pengeluaran lebih mudah dipantau.
                        </p>

                        <a href="{{ route('service-records.create') }}"
                           class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                            <svg class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Tambahkan Riwayat Servis
                        </a>
                    </div>

                @endif
            </div>

            <div class="flex items-center justify-center gap-2 pb-2 text-xs text-slate-400">
                <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                ServisKu · Vehicle Maintenance Management
            </div>
        </div>
    </div>
</x-app-layout>
