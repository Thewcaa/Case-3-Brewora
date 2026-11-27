<div class="space-y-6">
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Create Token Card -->
        <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-2xs lg:col-span-5">
            <h3 class="font-display text-lg font-bold text-espresso-900">Buat Token Baru</h3>
            <p class="mt-1 text-xs text-espresso-500">Gunakan token ini sebagai header <code class="rounded bg-cream-100 px-1.5 py-0.5 text-espresso-900">Authorization: Bearer &lt;token&gt;</code>.</p>

            <form wire:submit="createToken" class="mt-4 space-y-4">
                <div>
                    <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Nama Token *</label>
                    <input
                        type="text"
                        wire:model="tokenName"
                        placeholder="Contoh: Mobile Barista App"
                        class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                    />
                    @error('tokenName') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="w-full rounded-xl bg-terracotta-500 px-4 py-2.5 text-sm font-semibold text-white hover:bg-terracotta-600">
                    Generate Token API
                </button>
            </form>

            @if ($plainTextToken)
                <div class="mt-5 rounded-2xl border border-sage-200 bg-sage-50 p-4">
                    <div class="text-xs font-semibold text-sage-800">Salin Token Sekarang (hanya tampil sekali):</div>
                    <code class="mt-1.5 block break-all rounded-lg bg-white p-2.5 text-xs font-semibold text-espresso-900 ring-1 ring-sage-200">{{ $plainTextToken }}</code>
                </div>
            @endif
        </div>

        <!-- Token List & Endpoint Guide -->
        <div class="space-y-6 lg:col-span-7">
            <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-2xs">
                <h3 class="font-display text-lg font-bold text-espresso-900">Token Aktif</h3>
                <div class="mt-4 divide-y divide-cream-100">
                    @forelse ($tokens as $token)
                        <div wire:key="tok-{{ $token->id }}" class="flex items-center justify-between py-3">
                            <div>
                                <div class="text-sm font-semibold text-espresso-900">{{ $token->name }}</div>
                                <div class="text-xs text-espresso-500">
                                    Dibuat {{ $token->created_at?->diffForHumans() }}
                                    @if ($token->last_used_at)
                                        &middot; Terakhir dipakai {{ $token->last_used_at->diffForHumans() }}
                                    @endif
                                </div>
                            </div>
                            <button
                                type="button"
                                wire:click="revokeToken({{ $token->id }})"
                                class="rounded-lg border border-terracotta-500/30 bg-terracotta-50 px-3 py-1.5 text-xs font-semibold text-terracotta-700 hover:bg-terracotta-100"
                            >
                                Cabut
                            </button>
                        </div>
                    @empty
                        <p class="py-6 text-center text-sm text-espresso-500">Belum ada token API yang dibuat.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-2xs">
                <h3 class="font-display text-lg font-bold text-espresso-900">Ringkasan Endpoint API</h3>
                <ul class="mt-3 space-y-1.5 text-xs text-espresso-700">
                    <li><code class="font-semibold text-sage-700">POST /api/auth/token</code> &mdash; Login API untuk mendapatkan Sanctum token</li>
                    <li><code class="font-semibold text-sage-700">GET|POST /api/products</code> &amp; <code class="font-semibold text-sage-700">GET|PUT|DELETE /api/products/{id}</code></li>
                    <li><code class="font-semibold text-sage-700">GET|POST /api/ingredients</code> &amp; <code class="font-semibold text-sage-700">GET|PUT|DELETE /api/ingredients/{id}</code></li>
                </ul>
            </div>
        </div>
    </div>
</div>
