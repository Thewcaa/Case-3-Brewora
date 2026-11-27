<div
    class="space-y-6"
    x-data="{
        confirmOpen: false,
        forceType: '',
        forceId: null,
        forceName: '',
        askForceDelete(type, id, name) {
            this.forceType = type;
            this.forceId = id;
            this.forceName = name;
            this.confirmOpen = true;
        },
        executeForceDelete() {
            if (this.forceType === 'product') {
                $wire.forceDeleteProduct(this.forceId);
            } else {
                $wire.forceDeleteIngredient(this.forceId);
            }
            this.confirmOpen = false;
        }
    }"
>
    <!-- Tabs & Search -->
    <div class="flex flex-col justify-between gap-4 rounded-3xl border border-cream-200 bg-white p-5 shadow-2xs sm:flex-row sm:items-center">
        <div class="inline-flex rounded-2xl bg-cream-100 p-1">
            <button
                type="button"
                wire:click="$set('tab', 'products')"
                class="rounded-xl px-4 py-2 text-xs font-semibold transition {{ $tab === 'products' ? 'bg-terracotta-500 text-white shadow-2xs' : 'text-espresso-700 hover:text-espresso-900' }}"
            >
                Menu Terhapus ({{ $trashedProducts->count() }})
            </button>
            <button
                type="button"
                wire:click="$set('tab', 'ingredients')"
                class="rounded-xl px-4 py-2 text-xs font-semibold transition {{ $tab === 'ingredients' ? 'bg-terracotta-500 text-white shadow-2xs' : 'text-espresso-700 hover:text-espresso-900' }}"
            >
                Bahan Baku Terhapus ({{ $trashedIngredients->count() }})
            </button>
        </div>

        <input
            type="search"
            wire:model.live.debounce.300ms="search"
            placeholder="Cari data di Trash..."
            class="w-full rounded-xl border border-cream-300 bg-cream-50 px-4 py-2.5 text-sm focus:border-sage-500 focus:bg-white focus:outline-none sm:max-w-xs"
        />
    </div>

    <!-- Trash Table -->
    <div class="overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-2xs">
        @if ($tab === 'products')
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-cream-200 bg-cream-50 text-xs uppercase tracking-wider text-espresso-500">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">Menu</th>
                            <th class="px-6 py-3.5 font-semibold">Kategori</th>
                            <th class="px-6 py-3.5 font-semibold">Harga</th>
                            <th class="px-6 py-3.5 font-semibold">Dihapus</th>
                            <th class="px-6 py-3.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-100">
                        @forelse ($trashedProducts as $product)
                            <tr wire:key="trash-prod-{{ $product->id }}" class="hover:bg-cream-50/70">
                                <td class="px-6 py-4 font-semibold text-espresso-900">{{ $product->name }}</td>
                                <td class="px-6 py-4 text-xs text-espresso-700">{{ $product->category?->name ?? '-' }}</td>
                                <td class="px-6 py-4 text-espresso-900">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-xs text-espresso-500">{{ $product->deleted_at?->diffForHumans() }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            wire:click="restoreProduct({{ $product->id }})"
                                            class="rounded-lg border border-sage-200 bg-sage-50 px-3 py-1.5 text-xs font-semibold text-sage-700 hover:bg-sage-100"
                                        >
                                            Restore
                                        </button>
                                        <button
                                            type="button"
                                            @click="askForceDelete('product', {{ $product->id }}, @js($product->name))"
                                            class="rounded-lg border border-terracotta-500/30 bg-terracotta-50 px-3 py-1.5 text-xs font-semibold text-terracotta-700 hover:bg-terracotta-100"
                                        >
                                            Hapus Permanen
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-espresso-500">
                                    Tidak ada menu di dalam Trash.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-cream-200 bg-cream-50 text-xs uppercase tracking-wider text-espresso-500">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">Bahan Baku</th>
                            <th class="px-6 py-3.5 font-semibold">Kategori</th>
                            <th class="px-6 py-3.5 font-semibold">Stok Terakhir</th>
                            <th class="px-6 py-3.5 font-semibold">Dihapus</th>
                            <th class="px-6 py-3.5 text-right font-semibold">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-100">
                        @forelse ($trashedIngredients as $ingredient)
                            <tr wire:key="trash-ing-{{ $ingredient->id }}" class="hover:bg-cream-50/70">
                                <td class="px-6 py-4 font-semibold text-espresso-900">{{ $ingredient->name }}</td>
                                <td class="px-6 py-4 text-xs text-espresso-700">{{ $ingredient->category }}</td>
                                <td class="px-6 py-4 text-espresso-900">
                                    {{ rtrim(rtrim(number_format((float) $ingredient->stock, 2, '.', ''), '0'), '.') }} {{ $ingredient->unit }}
                                </td>
                                <td class="px-6 py-4 text-xs text-espresso-500">{{ $ingredient->deleted_at?->diffForHumans() }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <button
                                            type="button"
                                            wire:click="restoreIngredient({{ $ingredient->id }})"
                                            class="rounded-lg border border-sage-200 bg-sage-50 px-3 py-1.5 text-xs font-semibold text-sage-700 hover:bg-sage-100"
                                        >
                                            Restore
                                        </button>
                                        <button
                                            type="button"
                                            @click="askForceDelete('ingredient', {{ $ingredient->id }}, @js($ingredient->name))"
                                            class="rounded-lg border border-terracotta-500/30 bg-terracotta-50 px-3 py-1.5 text-xs font-semibold text-terracotta-700 hover:bg-terracotta-100"
                                        >
                                            Hapus Permanen
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-espresso-500">
                                    Tidak ada bahan baku di dalam Trash.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Alpine.js Force Delete Confirmation Modal -->
    <div
        x-cloak
        x-show="confirmOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-espresso-900/50 p-4 backdrop-blur-xs"
    >
        <div @click.outside="confirmOpen = false" class="w-full max-w-md rounded-3xl border border-cream-200 bg-white p-6 shadow-xl">
            <h3 class="font-display text-lg font-bold text-terracotta-700">Hapus Permanen?</h3>
            <p class="mt-2 text-sm text-espresso-500">
                Data <span class="font-semibold text-espresso-900" x-text="forceName"></span> akan dihapus secara permanen dari database dan tidak dapat dikembalikan.
            </p>
            <div class="mt-5 flex justify-end gap-2.5">
                <button type="button" @click="confirmOpen = false" class="rounded-xl border border-cream-300 px-4 py-2 text-sm font-semibold text-espresso-700 hover:bg-cream-100">
                    Batal
                </button>
                <button
                    type="button"
                    @click="executeForceDelete()"
                    class="rounded-xl bg-terracotta-600 px-4 py-2 text-sm font-semibold text-white hover:bg-terracotta-700"
                >
                    Hapus Permanen
                </button>
            </div>
        </div>
    </div>
</div>
