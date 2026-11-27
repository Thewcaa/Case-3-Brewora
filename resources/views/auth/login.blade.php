<x-layouts::guest title="Masuk — BREWORA">
    <div class="space-y-6">
        <div class="space-y-1.5">
            <h2 class="font-display text-2xl font-bold text-espresso-900">Masuk ke BREWORA</h2>
            <p class="text-sm text-espresso-500">Kelola operasional kedai kopi, menu, dan persediaan bahan baku.</p>
        </div>

        @if (session('toast'))
            <div class="rounded-2xl border border-sage-200 bg-sage-50 px-4 py-3 text-xs font-medium text-sage-700">
                {{ session('toast.message') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="admin@brewora.test"
                    required
                    autofocus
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
                    placeholder="Masukkan kata sandi"
                    required
                    class="w-full rounded-xl border border-cream-300 bg-cream-50/50 px-3.5 py-2.5 text-sm text-espresso-900 placeholder-espresso-500/70 focus:border-sage-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                />
                @error('password')
                    <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between">
                <label class="inline-flex items-center gap-2 text-xs text-espresso-700">
                    <input type="checkbox" name="remember" class="rounded border-cream-300 text-terracotta-500 focus:ring-terracotta-500" />
                    <span>Ingat sesi saya</span>
                </label>
                <span class="text-xs text-espresso-500">Demo: admin@brewora.test / password</span>
            </div>

            <button
                type="submit"
                class="w-full rounded-xl bg-terracotta-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-terracotta-600 focus:outline-none focus:ring-2 focus:ring-terracotta-500 focus:ring-offset-2"
            >
                Masuk Sekarang
            </button>
        </form>

        <div class="border-t border-cream-200 pt-5 text-center text-sm text-espresso-500">
            Belum memiliki akun tim?
            <a href="{{ route('register') }}" class="font-semibold text-sage-600 hover:text-sage-700">
                Daftar Akun Baru
            </a>
        </div>
    </div>
</x-layouts::guest>
