
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-blue-600">SERVISKU WORKSPACE</p>
            <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                Tambah Kendaraan
            </h2>
            <p class="mt-1 text-sm text-slate-500">
                Daftarkan kendaraan untuk mulai mengelola perawatan dan riwayat servis.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Introduction --}}
            <div class="overflow-hidden rounded-2xl bg-gradient-to-r from-slate-900 via-blue-950 to-blue-800 p-6 shadow-sm sm:p-8">
                <div class="flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-center">
                    <div class="max-w-xl">
                        <p class="text-xs font-semibold uppercase tracking-widest text-cyan-300">
                            Vehicle Management
                        </p>
                        <h3 class="mt-2 text-2xl font-bold text-white">
                            Mulai Kelola Kendaraanmu
                        </h3>
                        <p class="mt-2 text-sm leading-6 text-blue-100">
                            Lengkapi informasi kendaraan dengan benar agar ServisKu dapat membantu mengelola data dan kebutuhan perawatannya.
                        </p>
                    </div>

                    <div class="hidden h-20 w-20 shrink-0 items-center justify-center rounded-2xl border border-white/20 bg-white/10 sm:flex">
                        <svg class="h-11 w-11 text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M5 17h14l1-5-2-5H6l-2 5 1 5zm0 0v2m14-2v2M7 12h.01M17 12h.01M8 17v-2h8v2" />
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Form --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5 sm:px-8">
                    <h3 class="text-lg font-bold text-slate-900">
                        Informasi Kendaraan
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Isi informasi berikut sesuai dengan kendaraan yang akan didaftarkan.
                    </p>
                </div>

                <form action="{{ route('vehicles.store') }}" method="POST">
                    @csrf

                    <div class="space-y-8 p-6 sm:p-8">

                        {{-- Basic information --}}
                        <section>
                            <div class="mb-5 flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-slate-900">Identitas Kendaraan</h4>
                                    <p class="text-xs text-slate-500">Informasi dasar kendaraan</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                                {{-- Name --}}
                                <div>
                                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Nama Kendaraan <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="name" name="name"
                                        value="{{ old('name') }}"
                                        class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500"
                                        placeholder="Contoh: Motor Harian" required>
                                    @error('name')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Brand --}}
                                <div>
                                    <label for="brand" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Merek <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="brand" name="brand"
                                        value="{{ old('brand') }}"
                                        class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500"
                                        placeholder="Contoh: Honda" required>
                                    @error('brand')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Model --}}
                                <div>
                                    <label for="model" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Model <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="model" name="model"
                                        value="{{ old('model') }}"
                                        class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500"
                                        placeholder="Contoh: Vario 160" required>
                                    @error('model')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Vehicle type --}}
                                <div>
                                    <label for="vehicle_type" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Jenis Kendaraan <span class="text-red-500">*</span>
                                    </label>
                                    <select id="vehicle_type" name="vehicle_type"
                                        class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        required>
                                        <option value="">Pilih jenis kendaraan</option>
                                        <option value="motor" @selected(old('vehicle_type') == 'motor')>Motor</option>
                                        <option value="car" @selected(old('vehicle_type') == 'car')>Mobil</option>
                                        <option value="other" @selected(old('vehicle_type') == 'other')>Lainnya</option>
                                    </select>
                                    @error('vehicle_type')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Plate number --}}
                                <div>
                                    <label for="plate_number" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Nomor Polisi <span class="font-normal text-slate-400">(Opsional)</span>
                                    </label>
                                    <input type="text" id="plate_number" name="plate_number"
                                        value="{{ old('plate_number') }}"
                                        class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500"
                                        placeholder="Contoh: B 1234 ABC">
                                    @error('plate_number')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Year --}}
                                <div>
                                    <label for="year" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Tahun Kendaraan <span class="font-normal text-slate-400">(Opsional)</span>
                                    </label>
                                    <input type="number" id="year" name="year"
                                        value="{{ old('year') }}"
                                        min="1900" max="{{ date('Y') + 1 }}"
                                        class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm placeholder:text-slate-400 focus:border-blue-500 focus:ring-blue-500"
                                        placeholder="Contoh: 2024">
                                    @error('year')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                        <div class="border-t border-slate-100"></div>

                        {{-- Usage information --}}
                        <section>
                            <div class="mb-5 flex items-center gap-3">
                                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                            d="M12 8v4l3 2m6-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-slate-900">Informasi Penggunaan</h4>
                                    <p class="text-xs text-slate-500">Data awal penggunaan kendaraan</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                                {{-- Odometer --}}
                                <div>
                                    <label for="current_odometer" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Kilometer Saat Ini <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="number" id="current_odometer" name="current_odometer"
                                            value="{{ old('current_odometer', 0) }}"
                                            min="0"
                                            class="block w-full rounded-xl border-slate-300 px-4 py-3 pr-14 text-sm text-slate-800 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                            placeholder="0" required>
                                        <span class="absolute right-4 top-1/2 -translate-y-1/2 text-sm font-medium text-slate-400">
                                            km
                                        </span>
                                    </div>
                                    @error('current_odometer')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                    <p class="mt-1.5 text-xs text-slate-400">
                                        Masukkan angka kilometer terakhir pada odometer.
                                    </p>
                                </div>

                                {{-- Purchase date --}}
                                <div>
                                    <label for="purchase_date" class="mb-2 block text-sm font-semibold text-slate-700">
                                        Tanggal Pembelian <span class="font-normal text-slate-400">(Opsional)</span>
                                    </label>
                                    <input type="date" id="purchase_date" name="purchase_date"
                                        value="{{ old('purchase_date') }}"
                                        max="{{ date('Y-m-d') }}"
                                        class="block w-full rounded-xl border-slate-300 px-4 py-3 text-sm text-slate-800 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    @error('purchase_date')
                                        <p class="mt-1.5 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </section>

                    </div>

                    {{-- Form actions --}}
                    <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50 px-6 py-5 sm:flex-row sm:justify-end sm:px-8">
                        <a href="{{ route('vehicles.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                            Batal
                        </a>

                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 hover:shadow-md">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Simpan Kendaraan
                        </button>
                    </div>
                </form>
            </div>

            <p class="text-center text-xs text-slate-400">
                <span class="text-red-500">*</span> Wajib diisi
            </p>
        </div>
    </div>
</x-app-layout>
