
<x-guest-layout>

    <div class="mb-8">
        <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold tracking-wide text-blue-600">
            WELCOME BACK
        </span>

        <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-[#101828]">
            Selamat Datang!
        </h2>

        <p class="mt-3 text-sm leading-6 text-slate-500">
            Masuk ke akun ServisKu untuk mengelola kendaraan dan memantau perawatannya.
        </p>
    </div>

    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <!-- Email -->
        <div>
            <label for="email" class="mb-2 block text-sm font-semibold text-[#344054]">
                Alamat Email
            </label>

            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                placeholder="nama@email.com"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-[#101828] shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-blue-100"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <div class="mb-2 flex items-center justify-between">
                <label for="password" class="block text-sm font-semibold text-[#344054]">
                    Password
                </label>

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        class="text-xs font-semibold text-[#2563EB] transition hover:text-blue-800"
                    >
                        Lupa password?
                    </a>
                @endif
            </div>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="current-password"
                placeholder="Masukkan password"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-[#101828] shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-blue-100"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <label for="remember_me" class="inline-flex cursor-pointer items-center gap-2.5">
                <input
                    id="remember_me"
                    type="checkbox"
                    name="remember"
                    class="h-4 w-4 rounded border-slate-300 text-[#2563EB] shadow-sm focus:ring-[#2563EB]"
                >

                <span class="text-sm text-slate-600">
                    Ingat saya
                </span>
            </label>
        </div>

        <!-- Submit -->
        <button
            type="submit"
            class="flex w-full items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-blue-600/30 focus:outline-none focus:ring-4 focus:ring-blue-200"
        >
            Masuk ke Akun
            <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </button>
    </form>

    <!-- Register Link -->
    <div class="mt-8 border-t border-slate-200 pt-6 text-center">
        <p class="text-sm text-slate-500">
            Belum memiliki akun?
            <a
                href="{{ route('register') }}"
                class="font-bold text-[#2563EB] transition hover:text-blue-800"
            >
                Daftar sekarang
            </a>
        </p>
    </div>

    <p class="mt-8 text-center text-xs leading-5 text-slate-400">
        Dengan masuk, Anda dapat mengelola informasi kendaraan dan riwayat perawatan melalui ServisKu.
    </p>

</x-guest-layout>
