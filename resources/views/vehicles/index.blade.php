
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-sm font-medium text-blue-600">SERVISKU WORKSPACE</p>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                Kendaraan Saya
            </h2>
            <p class="text-sm text-slate-500">
                Kelola dan pantau seluruh kendaraan yang kamu miliki.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Success notification --}}
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-700">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-green-100">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 13l4 4L19 7" />
                        </svg>
                    </span>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Page introduction --}}
            <div class="flex flex-col justify-between gap-4 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">
                        Daftar Kendaraan
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Semua informasi kendaraan tersimpan dalam satu tempat.
                    </p>
                </div>

                <a href="{{ route('vehicles.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Kendaraan
                </a>
            </div>

            {{-- Vehicle list --}}
            @if ($vehicles->count())
                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">

                    @foreach ($vehicles as $vehicle)
                        <div class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                            {{-- Vehicle header --}}
                            <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-blue-950 to-blue-800 px-6 py-7">
                                <div class="absolute -right-8 -top-10 h-36 w-36 rounded-full border border-white/10"></div>
                                <div class="absolute -right-2 -top-4 h-24 w-24 rounded-full border border-white/10"></div>

                                <div class="relative flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-medium uppercase tracking-widest text-blue-200">
                                            {{ ucfirst($vehicle->vehicle_type) }}
                                        </p>

                                        <h3 class="mt-2 text-xl font-bold text-white">
                                            {{ $vehicle->name }}
                                        </h3>

                                        <p class="mt-1 text-sm text-blue-100">
                                            {{ $vehicle->brand }} {{ $vehicle->model }}
                                        </p>
                                    </div>

                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white">
                                        @if (strtolower($vehicle->vehicle_type) === 'mobil')
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                                    d="M3 13l1.5-5h15L21 13M5 13v5m14-5v5M3 13h18M6 18h.01M18 18h.01M5 8l1-3h12l1 3" />
                                            </svg>
                                        @else
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <circle cx="6" cy="17" r="3" stroke-width="1.6"/>
                                                <circle cx="18" cy="17" r="3" stroke-width="1.6"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                                    d="M6 17l4-9h4l4 9M10 8l-2-3m6 3l2-3" />
                                            </svg>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            {{-- Vehicle information --}}
                            <div class="space-y-4 p-6">
                                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                                    <div>
                                        <p class="text-xs text-slate-400">Nomor Polisi</p>
                                        <p class="mt-1 font-semibold text-slate-800">
                                            {{ $vehicle->plate_number ?? '-' }}
                                        </p>
                                    </div>

                                    <div class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                                        {{ strtoupper($vehicle->vehicle_type) }}
                                    </div>
                                </div>

                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-xs text-slate-400">Kilometer Saat Ini</p>
                                        <p class="mt-1 text-lg font-bold text-slate-900">
                                            {{ number_format($vehicle->current_odometer, 0, ',', '.') }}
                                            <span class="text-sm font-medium text-slate-500">km</span>
                                        </p>
                                    </div>

                                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                </div>

                                {{-- Actions --}}
                                <div class="grid grid-cols-3 gap-2 border-t border-slate-100 pt-4">
                                    <a href="{{ route('vehicles.show', $vehicle) }}"
                                       class="inline-flex items-center justify-center rounded-lg bg-blue-50 px-3 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                                        Detail
                                    </a>

                                    <a href="{{ route('vehicles.edit', $vehicle) }}"
                                       class="inline-flex items-center justify-center rounded-lg bg-amber-50 px-3 py-2.5 text-sm font-semibold text-amber-700 transition hover:bg-amber-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('vehicles.destroy', $vehicle) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus kendaraan ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full rounded-lg bg-red-50 px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>

                {{-- Pagination --}}
                <div class="rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                    {{ $vehicles->links() }}
                </div>

            @else
                {{-- Empty state --}}
                <div class="rounded-2xl border border-dashed border-slate-300 bg-white px-6 py-12 text-center shadow-sm">
                    <img src="{{ asset('assets/images/empty-vehicle.png') }}"
                         alt="Belum ada kendaraan"
                         class="mx-auto mb-6 h-48 w-auto object-contain">

                    <h3 class="text-xl font-bold text-slate-900">
                        Belum Ada Kendaraan
                    </h3>

                    <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                        Kamu belum menambahkan kendaraan. Mulai dengan mendaftarkan kendaraan agar riwayat servis dan pengingat dapat dikelola melalui ServisKu.
                    </p>

                    <a href="{{ route('vehicles.create') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v16m8-8H4" />
                        </svg>
                        Tambahkan Kendaraan Pertama
                    </a>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
