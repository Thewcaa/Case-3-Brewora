<x-layouts::guest title="Daftar Akun — BREWORA">
    <div class="space-y-6">
        <div class="space-y-1.5">
            <h2 class="font-display text-2xl font-bold text-espresso-900">Buat Akun Baru</h2>
            <p class="text-sm text-espresso-500">Daftarkan akses pengelola atau barista untuk sistem BREWORA.</p>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Nama Lengkap</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Raka Pratama"
                    required
                    autofocus
                    class="w-full rounded-xl border border-cream-300 bg-cream-50/50 px-3.5 py-2.5 text-sm text-espresso-900 placeholder-espresso-500/70 focus:border-sage-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                />
                @error('name')
                    <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Alamat Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="nama@brewora.test"
                    required
                    class="w-full rounded-xl border border-cream-300 bg-cream-50/50 px-3.5 py-2.5 text-sm text-espresso-900 placeholder-espresso-500/70 focus:border-sage-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                />
                @error('email')
                    <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Kata Sandi</label>
                <input
                    id="password"
                    type="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                    class="w-full rounded-xl border border-cream-300 bg-cream-50/50 px-3.5 py-2.5 text-sm text-espresso-900 placeholder-espresso-500/70 focus:border-sage-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                />
                @error('password')
                    <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Konfirmasi Kata Sandi</label>
                <input
                    id="password_confirmation"
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi kata sandi"
                    required
                    class="w-full rounded-xl border border-cream-300 bg-cream-50/50 px-3.5 py-2.5 text-sm text-espresso-900 placeholder-espresso-500/70 focus:border-sage-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                />
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-sage-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sage-600 focus:outline-none focus:ring-2 focus:ring-sage-500 focus:ring-offset-2"
            >
                Daftar &amp; Masuk
            </button>
        </form>

        <div class="border-t border-cream-200 pt-5 text-center text-sm text-espresso-500">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-terracotta-600 hover:text-terracotta-700">
                Masuk di sini
            </a>
        </div>
    </div>
</x-layouts::guest>
