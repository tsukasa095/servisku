<section>
    <header>
        <h2 class="text-lg font-bold text-slate-800">
            Informasi Profil
        </h2>

        <p class="mt-1 text-sm leading-relaxed text-slate-500">
            Perbarui nama dan alamat email yang digunakan pada akun ServisKu.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        {{-- Nama --}}
        <div>
            <x-input-label for="name" value="Nama Lengkap" class="font-semibold text-slate-700" />

            <x-text-input
                id="name"
                name="name"
                type="text"
                class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                :value="old('name', $user->name)"
                required
                autofocus
                autocomplete="name"
                placeholder="Masukkan nama lengkap"
            />

            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        {{-- Email --}}
        <div>
            <x-input-label for="email" value="Alamat Email" class="font-semibold text-slate-700" />

            <x-text-input
                id="email"
                name="email"
                type="email"
                class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                :value="old('email', $user->email)"
                required
                autocomplete="username"
                placeholder="nama@email.com"
            />

            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            {{-- Verifikasi email --}}
            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <div class="flex items-start gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M12 9v4m0 4h.01M10.3 3.9L1.8 18a2 2 0 001.7 3h17a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z" />
                        </svg>

                        <div>
                            <p class="text-sm font-semibold text-amber-800">
                                Email Belum Terverifikasi
                            </p>

                            <p class="mt-1 text-xs leading-relaxed text-amber-700">
                                Silakan verifikasi alamat email untuk memastikan akun Anda dapat menggunakan layanan dengan baik.
                            </p>

                            <button
                                form="send-verification"
                                class="mt-3 inline-flex items-center gap-2 text-xs font-bold text-blue-700 underline decoration-blue-300 underline-offset-4 transition hover:text-blue-900"
                            >
                                Kirim Ulang Email Verifikasi
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 17L17 7M7 7h10v10" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    @if (session('status') === 'verification-link-sent')
                        <div class="mt-3 rounded-lg bg-emerald-100 px-3 py-2 text-xs font-semibold text-emerald-700">
                            Email verifikasi baru berhasil dikirim. Silakan periksa kotak masuk email Anda.
                        </div>
                    @endif
                </div>
            @endif
        </div>

        {{-- Tombol simpan --}}
        <div class="flex flex-wrap items-center gap-4 border-t border-slate-100 pt-5">
            <x-primary-button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:ring-blue-500/20">
                Simpan Perubahan
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="inline-flex items-center gap-2 text-sm font-medium text-emerald-600"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 13l4 4L19 7" />
                    </svg>
                    Perubahan berhasil disimpan.
                </p>
            @endif
        </div>
    </form>
</section>
