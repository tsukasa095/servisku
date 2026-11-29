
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
                <h2 class="text-lg font-bold text-slate-800">Tambah Pengingat Servis</h2>
                <p class="text-xs text-slate-500">Buat jadwal perawatan kendaraan</p>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">

            {{-- Header halaman --}}
            <div class="relative mb-8 overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-blue-800 p-6 shadow-xl sm:p-8">
                <div class="absolute -right-16 -top-20 h-64 w-64 rounded-full bg-cyan-400/10 blur-3xl"></div>
                <div class="absolute -bottom-24 right-1/3 h-56 w-56 rounded-full bg-blue-400/10 blur-3xl"></div>

                <div class="relative">
                    <div class="mb-3 inline-flex items-center gap-2 rounded-full border border-cyan-300/20 bg-cyan-300/10 px-3 py-1 text-xs font-semibold text-cyan-200">
                        <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                        VEHICLE MAINTENANCE
                    </div>

                    <h1 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Buat Pengingat Baru
                    </h1>

                    <p class="mt-2 max-w-2xl text-sm leading-relaxed text-blue-100/80 sm:text-base">
                        Atur jadwal perawatan berdasarkan tanggal atau jarak tempuh agar kendaraan selalu dalam kondisi terawat.
                    </p>
                </div>
            </div>

            {{-- Informasi form --}}
            <div class="mb-6 flex items-start gap-3 rounded-2xl border border-blue-100 bg-blue-50 p-4">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 9v3m0 4h.01M10.3 3.9L1.8 18.5A2 2 0 003.5 21h17a2 2 0 001.7-2.5L13.7 3.9a2 2 0 00-3.4 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold text-blue-900">Perhatikan jenis pengingat</p>
                    <p class="mt-1 text-sm leading-relaxed text-blue-800/80">
                        Pilih jenis pengingat sesuai kebutuhan. Anda dapat menggunakan tanggal, odometer, atau keduanya.
                    </p>
                </div>
            </div>

            {{-- Form --}}
            <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <h2 class="text-lg font-bold text-slate-800">Informasi Pengingat</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Lengkapi informasi berikut untuk membuat pengingat servis.
                    </p>
                </div>

                <form action="{{ route('service-reminders.store') }}" method="POST" class="p-6 sm:p-8">
                    @csrf

                    @if ($errors->any())
                        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800">
                            <div class="flex items-center gap-2 font-semibold">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v4m0 4h.01M10.3 3.9L1.8 18.5A2 2 0 003.5 21h17a2 2 0 001.7-2.5L13.7 3.9a2 2 0 00-3.4 0z" />
                                </svg>
                                Periksa kembali data yang dimasukkan
                            </div>
                            <ul class="mt-2 list-inside list-disc space-y-1 text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Identitas pengingat --}}
                    <div class="mb-8">
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M3 7h18M5 7l1 14h12l1-14M9 7V4h6v3" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800">Informasi Dasar</h3>
                                <p class="text-xs text-slate-500">Pilih kendaraan dan tentukan pengingat.</p>
                            </div>
                        </div>

                        <div class="space-y-5">
                            <div>
                                <label for="vehicle_id" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Kendaraan <span class="text-red-500">*</span>
                                </label>
                                <select name="vehicle_id" id="vehicle_id" required
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                    <option value="">-- Pilih Kendaraan --</option>
                                    @foreach ($vehicles as $vehicle)
                                        <option value="{{ $vehicle->id }}" {{ old('vehicle_id') == $vehicle->id ? 'selected' : '' }}>
                                            {{ $vehicle->name }} - {{ $vehicle->brand }} {{ $vehicle->model }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="title" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Judul Pengingat <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" id="title" required maxlength="150"
                                    value="{{ old('title') }}"
                                    placeholder="Contoh: Ganti oli mesin"
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                            </div>

                            <div>
                                <label for="reminder_type" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Jenis Pengingat <span class="text-red-500">*</span>
                                </label>
                                <select name="reminder_type" id="reminder_type" required
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                    <option value="date" {{ old('reminder_type') == 'date' ? 'selected' : '' }}>
                                        Berdasarkan Tanggal
                                    </option>
                                    <option value="odometer" {{ old('reminder_type') == 'odometer' ? 'selected' : '' }}>
                                        Berdasarkan Odometer
                                    </option>
                                    <option value="both" {{ old('reminder_type', 'both') == 'both' ? 'selected' : '' }}>
                                        Tanggal dan Odometer
                                    </option>
                                </select>
                                <p class="mt-2 text-xs text-slate-500">
                                    Tentukan dasar yang digunakan untuk memicu pengingat.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="my-8 border-t border-slate-100"></div>

                    {{-- Target pengingat --}}
                    <div class="mb-8">
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-50 text-cyan-700">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800">Target Pengingat</h3>
                                <p class="text-xs text-slate-500">Atur tanggal dan jarak tempuh tujuan.</p>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="target_date" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Tanggal Target
                                </label>
                                <input type="date" name="target_date" id="target_date"
                                    value="{{ old('target_date') }}"
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                    Isi jika pengingat menggunakan tanggal.
                                </p>
                            </div>

                            <div>
                                <label for="target_odometer" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Target Odometer (km)
                                </label>
                                <input type="number" name="target_odometer" id="target_odometer"
                                    min="0" max="4294967295"
                                    value="{{ old('target_odometer') }}"
                                    placeholder="Contoh: 25000"
                                    class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                <p class="mt-2 text-xs leading-relaxed text-slate-500">
                                    Isi jika pengingat menggunakan odometer.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="my-8 border-t border-slate-100"></div>

                    {{-- Ambang pengingat --}}
                    <div class="mb-8">
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M12 6v6l4 2m5-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800">Ambang Notifikasi</h3>
                                <p class="text-xs text-slate-500">Tentukan kapan pengingat mulai dianggap segera.</p>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="threshold_days" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Batas Pengingat Hari
                                </label>
                                <div class="relative">
                                    <input type="number" name="threshold_days" id="threshold_days"
                                        min="0" max="3650" required
                                        value="{{ old('threshold_days', 7) }}"
                                        class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 pr-16 text-sm text-slate-700 transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-400">
                                        Hari
                                    </span>
                                </div>
                                <p class="mt-2 text-xs text-slate-500">
                                    Default: 7 hari sebelum target.
                                </p>
                            </div>

                            <div>
                                <label for="threshold_km" class="mb-2 block text-sm font-semibold text-slate-700">
                                    Batas Pengingat Kilometer
                                </label>
                                <div class="relative">
                                    <input type="number" name="threshold_km" id="threshold_km"
                                        min="0" max="4294967295" required
                                        value="{{ old('threshold_km', 500) }}"
                                        class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 pr-16 text-sm text-slate-700 transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">
                                    <span class="absolute right-4 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-400">
                                        KM
                                    </span>
                                </div>
                                <p class="mt-2 text-xs text-slate-500">
                                    Default: 500 km sebelum target.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="my-8 border-t border-slate-100"></div>

                    {{-- Pengaturan tambahan --}}
                    <div class="mb-8">
                        <div class="mb-5 flex items-center gap-3">
                            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 12l2 2 4-4m6 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div>
                                <h3 class="font-bold text-slate-800">Pengaturan Tambahan</h3>
                                <p class="text-xs text-slate-500">Atur status dan catatan pengingat.</p>
                            </div>
                        </div>

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <input type="hidden" name="is_active" value="0">
                            <label class="flex cursor-pointer items-center gap-3">
                                <input type="checkbox" name="is_active" value="1"
                                    {{ old('is_active', '1') == '1' ? 'checked' : '' }}
                                    class="h-5 w-5 rounded border-slate-300 text-blue-600 shadow-sm focus:ring-blue-500">
                                <span>
                                    <span class="block text-sm font-semibold text-slate-800">
                                        Aktifkan pengingat
                                    </span>
                                    <span class="mt-0.5 block text-xs text-slate-500">
                                        Pengingat dapat dipantau ketika statusnya aktif.
                                    </span>
                                </span>
                            </label>
                        </div>

                        <div class="mt-5">
                            <label for="notes" class="mb-2 block text-sm font-semibold text-slate-700">
                                Catatan <span class="font-normal text-slate-400">(Opsional)</span>
                            </label>
                            <textarea name="notes" id="notes" rows="4"
                                placeholder="Tambahkan catatan jika diperlukan..."
                                class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">{{ old('notes') }}</textarea>
                        </div>
                    </div>

                    {{-- Tombol --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:justify-end">
                        <a href="{{ route('service-reminders.index') }}"
                            class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Kembali
                        </a>

                        <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Simpan Pengingat
                        </button>
                    </div>

                </form>
            </div>

            <p class="mt-5 text-center text-xs text-slate-400">
                ServisKu — Kelola perawatan kendaraan dengan lebih teratur.
            </p>

        </div>
    </div>
</x-app-layout>
