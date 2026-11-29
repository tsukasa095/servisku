
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-blue-600">
                Vehicle Maintenance
            </p>
            <h2 class="mt-1 text-xl font-bold tracking-tight text-slate-800">
                Tambah Riwayat Servis
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Hero Section --}}
            <div class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 px-6 py-8 shadow-xl sm:px-9 sm:py-10">
                <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>
                <div class="absolute -bottom-28 right-1/3 h-64 w-64 rounded-full bg-blue-400/20 blur-3xl"></div>

                <div class="relative max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-cyan-300/30 bg-cyan-300/10 px-3 py-1 text-xs font-semibold tracking-wide text-cyan-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-cyan-300"></span>
                        SERVICE MANAGEMENT
                    </span>

                    <h3 class="mt-4 text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Dokumentasikan
                        <span class="text-cyan-300">Perawatan Kendaraan.</span>
                    </h3>

                    <p class="mt-3 text-sm leading-6 text-blue-100/80 sm:text-base">
                        Lengkapi informasi servis untuk menyimpan riwayat perawatan dan membantu memantau pengeluaran kendaraan Anda.
                    </p>
                </div>
            </div>

            @if ($vehicles->isEmpty())

                {{-- Empty Vehicle State --}}
                <div class="rounded-3xl border border-amber-200 bg-white p-6 shadow-sm sm:p-10">
                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                        <svg class="h-8 w-8" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="1.8"
                                  d="M5 17h14l1-5-2-5H6l-2 5 1 5zm0 0v2m14-2v2M7 12h.01M17 12h.01M4 12h16"/>
                        </svg>
                    </div>

                    <div class="mt-5 text-center">
                        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">
                            Kendaraan Belum Tersedia
                        </span>

                        <h3 class="mt-4 text-xl font-bold text-slate-800">
                            Tambahkan Kendaraan Terlebih Dahulu
                        </h3>

                        <p class="mx-auto mt-2 max-w-lg text-sm leading-6 text-slate-500">
                            Anda belum memiliki kendaraan. Tambahkan kendaraan terlebih dahulu sebelum mencatat riwayat servis.
                        </p>

                        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                            <a href="{{ route('vehicles.create') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                                <svg class="h-5 w-5" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                Tambah Kendaraan
                            </a>

                            <a href="{{ route('service-records.index') }}"
                               class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                                Kembali
                            </a>
                        </div>
                    </div>
                </div>

            @else

                {{-- Form --}}
                <form action="{{ route('service-records.store') }}" method="POST"
                      class="space-y-6">
                    @csrf

                    {{-- Informasi Kendaraan dan Servis --}}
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
                                        Informasi Kendaraan dan Servis
                                    </h3>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Tentukan kendaraan dan detail pelaksanaan servis.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2 sm:p-8">

                            {{-- Kendaraan --}}
                            <div class="sm:col-span-2">
                                <label for="vehicle_id"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Kendaraan <span class="text-red-500">*</span>
                                </label>

                                <select name="vehicle_id" id="vehicle_id" required
                                        class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    <option value="">Pilih kendaraan</option>

                                    @foreach ($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}"
                                            {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->name }} - {{ $vehicle->brand }} {{ $vehicle->model }}
                                        </option>
                                    @endforeach
                                </select>

                                @error('vehicle_id')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Tanggal Servis --}}
                            <div>
                                <label for="service_date"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Tanggal Servis <span class="text-red-500">*</span>
                                </label>

                                <input type="date" name="service_date" id="service_date"
                                       value="{{ old('service_date') }}"
                                       max="{{ date('Y-m-d') }}"
                                       required
                                       class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">

                                @error('service_date')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Odometer --}}
                            <div>
                                <label for="odometer"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Odometer (km) <span class="text-red-500">*</span>
                                </label>

                                <input type="number" name="odometer" id="odometer"
                                       value="{{ old('odometer') }}"
                                       min="0" max="4294967295"
                                       placeholder="Contoh: 15000"
                                       required
                                       class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">

                                @error('odometer')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Jenis Servis --}}
                            <div class="sm:col-span-2">
                                <label for="service_type"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Jenis Servis <span class="text-red-500">*</span>
                                </label>

                                <select name="service_type" id="service_type" required
                                        class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm transition focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
                                    <option value="">Pilih jenis servis</option>

                                    <option value="oil_change" {{ old('service_type') == 'oil_change' ? 'selected' : '' }}>
                                        Ganti Oli
                                    </option>

                                    <option value="tune_up" {{ old('service_type') == 'tune_up' ? 'selected' : '' }}>
                                        Tune Up
                                    </option>

                                    <option value="routine" {{ old('service_type') == 'routine' ? 'selected' : '' }}>
                                        Servis Rutin
                                    </option>

                                    <option value="tires" {{ old('service_type') == 'tires' ? 'selected' : '' }}>
                                        Ban
                                    </option>

                                    <option value="brakes" {{ old('service_type') == 'brakes' ? 'selected' : '' }}>
                                        Rem
                                    </option>

                                    <option value="other" {{ old('service_type') == 'other' ? 'selected' : '' }}>
                                        Lainnya
                                    </option>
                                </select>

                                @error('service_type')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Detail Pekerjaan --}}
                    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                                    <svg class="h-5 w-5" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              stroke-width="1.8"
                                              d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-bold text-slate-800">
                                        Detail Pekerjaan Servis
                                    </h3>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Tambahkan keterangan pekerjaan dan lokasi servis.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-5 p-6 sm:p-8">

                            {{-- Deskripsi --}}
                            <div>
                                <label for="description"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Deskripsi Servis
                                </label>

                                <textarea name="description" id="description" rows="3"
                                          placeholder="Jelaskan pekerjaan servis yang dilakukan"
                                          class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('description') }}</textarea>

                                @error('description')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Nama Bengkel --}}
                            <div>
                                <label for="workshop_name"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Nama Bengkel
                                </label>

                                <input type="text" name="workshop_name" id="workshop_name"
                                       value="{{ old('workshop_name') }}"
                                       maxlength="150"
                                       placeholder="Nama bengkel tempat servis"
                                       class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">

                                @error('workshop_name')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Catatan --}}
                            <div>
                                <label for="notes"
                                       class="mb-2 block text-sm font-semibold text-slate-700">
                                    Catatan Tambahan
                                </label>

                                <textarea name="notes" id="notes" rows="3"
                                          placeholder="Catatan tambahan jika diperlukan"
                                          class="w-full rounded-xl border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">{{ old('notes') }}</textarea>

                                @error('notes')
                                    <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Biaya Servis --}}
                    <div class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                            <div class="flex items-center gap-3">
                                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                    <svg class="h-5 w-5" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                              stroke-width="1.8"
                                              d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V6m0 2v8m0 0v2m0-2c-1.657 0-3-.895-3-2"/>
                                        <circle cx="12" cy="12" r="9"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="font-bold text-slate-800">
                                        Biaya Servis
                                    </h3>
                                    <p class="mt-0.5 text-xs text-slate-500">
                                        Masukkan total biaya perawatan kendaraan.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 sm:p-8">
                            <label for="cost"
                                   class="mb-2 block text-sm font-semibold text-slate-700">
                                Biaya Servis (Rp) <span class="text-red-500">*</span>
                            </label>

                            <div class="flex overflow-hidden rounded-xl border border-slate-200 shadow-sm transition focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-500/20">
                                <span class="inline-flex items-center border-r border-slate-200 bg-slate-50 px-4 text-sm font-semibold text-slate-500">
                                    Rp
                                </span>

                                <input type="number" name="cost" id="cost"
                                       value="{{ old('cost', 0) }}"
                                       min="0" max="9999999999.99" step="0.01"
                                       placeholder="Contoh: 150000"
                                       required
                                       class="w-full border-0 bg-white px-4 py-3 text-sm text-slate-700 focus:ring-0">
                            </div>

                            @error('cost')
                                <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Tombol Aksi --}}
                    <div class="flex flex-col-reverse justify-between gap-3 sm:flex-row sm:items-center">
                        <a href="{{ route('service-records.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 shadow-sm transition hover:bg-slate-50">
                            Batal
                        </a>

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                            <svg class="h-5 w-5" fill="none"
                                 viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Simpan Riwayat Servis
                        </button>
                    </div>
                </form>

            @endif

            <div class="flex items-center justify-center gap-2 pb-2 text-xs text-slate-400">
                <span class="h-1.5 w-1.5 rounded-full bg-cyan-400"></span>
                ServisKu · Vehicle Maintenance Management
            </div>
        </div>
    </div>
</x-app-layout>
