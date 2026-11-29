
<section class="space-y-6">
    <header>
        <div class="flex items-center gap-2">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 9v4m0 4h.01M10.3 3.9l-7 12.1A2 2 0 005 19h14a2 2 0 001.7-3l-7-12.1a2 2 0 00-3.4 0z" />
                </svg>
            </span>

            <h2 class="text-lg font-bold text-slate-800">
                Penghapusan Akun
            </h2>
        </div>

        <p class="mt-3 text-sm leading-relaxed text-slate-500">
            Menghapus akun akan menghapus secara permanen data dan seluruh sumber daya yang terkait dengan akun Anda. Pastikan Anda telah menyimpan informasi penting sebelum melanjutkan.
        </p>
    </header>

    {{-- Peringatan penghapusan --}}
    <div class="rounded-xl border border-red-200 bg-red-50 p-4">
        <div class="flex items-start gap-3">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v4m0 4h.01M10.3 3.9l-7 12.1A2 2 0 005 19h14a2 2 0 001.7-3l-7-12.1a2 2 0 00-3.4 0z" />
            </svg>

            <div>
                <p class="text-sm font-semibold text-red-800">
                    Tindakan ini tidak dapat dibatalkan
                </p>
                <p class="mt-1 text-xs leading-relaxed text-red-700">
                    Data akun yang telah dihapus tidak dapat dipulihkan melalui halaman ini.
                </p>
            </div>
        </div>
    </div>

    <x-danger-button
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="rounded-xl px-5 py-3 text-sm font-bold shadow-sm transition"
    >
        <span class="inline-flex items-center gap-2">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3M4 7h16" />
            </svg>
            Hapus Akun
        </span>
    </x-danger-button>

    {{-- Modal konfirmasi --}}
    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6">
            @csrf
            @method('delete')

            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M12 9v4m0 4h.01M10.3 3.9l-7 12.1A2 2 0 005 19h14a2 2 0 001.7-3l-7-12.1a2 2 0 00-3.4 0z" />
                    </svg>
                </span>

                <div>
                    <h2 class="text-lg font-bold text-slate-800">
                        Konfirmasi Penghapusan Akun
                    </h2>
                    <p class="mt-1 text-xs text-red-600 font-medium">
                        Penghapusan akun bersifat permanen.
                    </p>
                </div>
            </div>

            <p class="mt-5 text-sm leading-relaxed text-slate-600">
                Apakah Anda yakin ingin menghapus akun? Seluruh data dan sumber daya yang terkait akan dihapus secara permanen. Masukkan kata sandi untuk mengonfirmasi tindakan ini.
            </p>

            <div class="mt-6">
                <x-input-label
                    for="password"
                    value="Kata Sandi"
                    class="font-semibold text-slate-700"
                />

                <x-text-input
                    id="password"
                    name="password"
                    type="password"
                    class="mt-2 block w-full rounded-xl border-slate-200 px-4 py-3 text-sm shadow-sm transition focus:border-red-500 focus:ring-4 focus:ring-red-500/10"
                    placeholder="Masukkan kata sandi untuk konfirmasi"
                    autocomplete="current-password"
                />

                <x-input-error
                    :messages="$errors->userDeletion->get('password')"
                    class="mt-2"
                />
            </div>

            <div class="mt-7 flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">
                <x-secondary-button
                    x-on:click="$dispatch('close')"
                    class="justify-center rounded-xl px-5 py-3"
                >
                    Batal
                </x-secondary-button>

                <x-danger-button class="justify-center rounded-xl px-5 py-3">
                    Hapus Akun Secara Permanen
                </x-danger-button>
            </div>
        </form>
    </x-modal>
</section>
