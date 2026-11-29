
<x-guest-layout>

    <!-- Heading -->
    <div class="mb-7">
        <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1.5 text-xs font-semibold tracking-wide text-blue-600">
            CREATE YOUR ACCOUNT
        </span>

        <h2 class="mt-5 text-3xl font-extrabold tracking-tight text-[#101828]">
            Buat Akun Baru
        </h2>

        <p class="mt-3 text-sm leading-6 text-slate-500">
            Bergabung dengan ServisKu dan mulai kelola kendaraan serta riwayat perawatannya dengan lebih mudah.
        </p>
    </div>

    <!-- Register Form -->
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <label for="name" class="mb-2 block text-sm font-semibold text-[#344054]">
                Nama Lengkap
            </label>

            <input
                id="name"
                type="text"
                name="name"
                value="{{ old('name') }}"
                required
                autofocus
                autocomplete="name"
                placeholder="Masukkan nama lengkap"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-[#101828] shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-blue-100"
            >

            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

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
                autocomplete="username"
                placeholder="nama@email.com"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-[#101828] shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-blue-100"
            >

            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="mb-2 block text-sm font-semibold text-[#344054]">
                Password
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Buat password"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-[#101828] shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-blue-100"
            >

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-[#344054]">
                Konfirmasi Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Masukkan ulang password"
                class="block w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-[#101828] shadow-sm outline-none transition placeholder:text-slate-400 focus:border-[#2563EB] focus:ring-4 focus:ring-blue-100"
            >

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Submit -->
        <button
            type="submit"
            class="mt-2 flex w-full items-center justify-center rounded-xl bg-[#2563EB] px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition duration-200 hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-blue-600/30 focus:outline-none focus:ring-4 focus:ring-blue-200"
        >
            Buat Akun ServisKu

            <svg class="ml-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </button>
    </form>

    <!-- Login Link -->
    <div class="mt-7 border-t border-slate-200 pt-6 text-center">
        <p class="text-sm text-slate-500">
            Sudah memiliki akun?

            <a
                href="{{ route('login') }}"
                class="font-bold text-[#2563EB] transition hover:text-blue-800"
            >
                Masuk sekarang
            </a>
        </p>
    </div>

</x-guest-layout>
