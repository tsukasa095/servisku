
<section>
    <header>
        <h2 class="text-lg font-bold text-slate-800">
            Keamanan Akun
        </h2>

        <p class="mt-1 text-sm leading-relaxed text-slate-500">
            Gunakan kata sandi yang kuat dan unik untuk menjaga keamanan akun ServisKu.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        {{-- Kata sandi saat ini --}}
        <div>
            <x-input-label
                for="update_password_current_password"
                value="Kata Sandi Saat Ini"
                class="font-semibold text-slate-700"
            />

            <x-text-input
                id="update_password_current_password"
                name="current_password"
                type="password"
                class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                autocomplete="current-password"
                placeholder="Masukkan kata sandi saat ini"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('current_password')"
                class="mt-2"
            />
        </div>

        {{-- Kata sandi baru --}}
        <div>
            <x-input-label
                for="update_password_password"
                value="Kata Sandi Baru"
                class="font-semibold text-slate-700"
            />

            <x-text-input
                id="update_password_password"
                name="password"
                type="password"
                class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                autocomplete="new-password"
                placeholder="Masukkan kata sandi baru"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password')"
                class="mt-2"
            />

            <p class="mt-2 text-xs leading-relaxed text-slate-400">
                Gunakan kombinasi kata sandi yang sulit ditebak dan tidak digunakan pada akun lain.
            </p>
        </div>

        {{-- Konfirmasi kata sandi --}}
        <div>
            <x-input-label
                for="update_password_password_confirmation"
                value="Konfirmasi Kata Sandi Baru"
                class="font-semibold text-slate-700"
            />

            <x-text-input
                id="update_password_password_confirmation"
                name="password_confirmation"
                type="password"
                class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm transition focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                autocomplete="new-password"
                placeholder="Ulangi kata sandi baru"
            />

            <x-input-error
                :messages="$errors->updatePassword->get('password_confirmation')"
                class="mt-2"
            />
        </div>

        {{-- Informasi keamanan --}}
        <div class="rounded-xl border border-blue-100 bg-blue-50 p-4">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 15v2m-6 4h12a2 2 0 002-2v-7a2 2 0 00-2-2H6a2 2 0 00-2 2v7a2 2 0 002 2zm2-9V7a4 4 0 118 0v3" />
                </svg>

                <div>
                    <p class="text-sm font-semibold text-blue-800">
                        Tips Keamanan
                    </p>
                    <p class="mt-1 text-xs leading-relaxed text-blue-700">
                        Jangan membagikan kata sandi kepada siapa pun. Pastikan kata sandi baru berbeda dari kata sandi sebelumnya.
                    </p>
                </div>
            </div>
        </div>

        {{-- Tombol simpan --}}
        <div class="flex flex-wrap items-center gap-4 border-t border-slate-100 pt-5">
            <x-primary-button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold shadow-lg shadow-blue-600/20 transition hover:bg-blue-700 focus:ring-blue-500/20">
                Simpan Kata Sandi
            </x-primary-button>

            @if (session('status') === 'password-updated')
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
                    Kata sandi berhasil diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>
