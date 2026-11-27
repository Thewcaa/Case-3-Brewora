<div
    class="space-y-6"
    x-data="{
        confirmOpen: false,
        deleteId: null,
        deleteName: '',
        askDelete(id, name) {
            this.deleteId = id;
            this.deleteName = name;
            this.confirmOpen = true;
        }
    }"
>
    <!-- Header Actions -->
    <div class="flex flex-col justify-between gap-4 rounded-3xl border border-cream-200 bg-white p-5 shadow-2xs sm:flex-row sm:items-center">
        <div class="relative w-full sm:max-w-sm">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari kategori menu..."
                class="w-full rounded-xl border border-cream-300 bg-cream-50 px-4 py-2.5 text-sm text-espresso-900 placeholder-espresso-500 focus:border-sage-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sage-500/20"
            />
        </div>

        <div class="flex items-center gap-3">
            <span class="rounded-full bg-sage-50 px-3 py-1.5 text-xs font-semibold text-sage-700">
                {{ $totalCached }} Kategori (Cached)
            </span>
            <button
                type="button"
                wire:click="openCreate"
                class="inline-flex items-center gap-2 rounded-xl bg-terracotta-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-terracotta-600"
            >
                + Tambah Kategori
            </button>
        </div>
    </div>

    <!-- Categories Table -->
    <div class="overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-cream-200 bg-cream-50 text-xs uppercase tracking-wider text-espresso-500">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Nama Kategori</th>
                        <th class="px-6 py-3.5 font-semibold">Deskripsi</th>
                        <th class="px-6 py-3.5 font-semibold">Jumlah Menu</th>
                        <th class="px-6 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cream-100">
                    @forelse ($categories as $category)
                        <tr wire:key="cat-{{ $category['id'] }}" class="hover:bg-cream-50/70">
                            <td class="px-6 py-4 font-semibold text-espresso-900">{{ $category['name'] }}</td>
                            <td class="max-w-md px-6 py-4 text-xs text-espresso-500">
                                {{ $category['description'] ?: '—' }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full bg-sage-100 px-2.5 py-0.5 text-xs font-semibold text-sage-700">
                                    {{ $category['products_count'] }} menu
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button
                                        type="button"
                                        wire:click="openEdit({{ $category['id'] }})"
                                        class="rounded-lg border border-sage-200 bg-sage-50 px-3 py-1.5 text-xs font-semibold text-sage-700 hover:bg-sage-100"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        @click="askDelete({{ $category['id'] }}, @js($category['name']))"
                                        class="rounded-lg border border-terracotta-500/30 bg-terracotta-50 px-3 py-1.5 text-xs font-semibold text-terracotta-700 hover:bg-terracotta-100"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-sm text-espresso-500">
                                Tidak ada kategori yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="border-t border-cream-200 px-6 py-4">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    <!-- Form Modal Create / Edit -->
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-espresso-900/45 p-4 backdrop-blur-xs">
            <div class="w-full max-w-lg rounded-3xl border border-cream-200 bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-cream-200 pb-3">
                    <h3 class="font-display text-xl font-bold text-espresso-900">
                        {{ $editingId ? 'Edit Kategori' : 'Tambah Kategori Baru' }}
                    </h3>
                    <button type="button" wire:click="$set('showFormModal', false)" class="text-xl text-espresso-500 hover:text-espresso-900">&times;</button>
                </div>

                <form wire:submit="save" class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Nama Kategori *</label>
                        <input
                            type="text"
                            wire:model="name"
                            placeholder="Contoh: Signature Coffee"
                            class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                        />
                        @error('name') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Deskripsi</label>
                        <textarea
                            wire:model="description"
                            rows="3"
                            placeholder="Keterangan singkat kategori..."
                            class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                        ></textarea>
                        @error('description') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2.5 border-t border-cream-200 pt-4">
                        <button
                            type="button"
                            wire:click="$set('showFormModal', false)"
                            class="rounded-xl border border-cream-300 px-4 py-2 text-sm font-semibold text-espresso-700 hover:bg-cream-100"
                        >
                            Batal
                        </button>
                        <button
                            type="submit"
                            class="rounded-xl bg-terracotta-500 px-5 py-2 text-sm font-semibold text-white hover:bg-terracotta-600"
                        >
                            Simpan Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Alpine.js Delete Confirmation Modal -->
    <div
        x-cloak
        x-show="confirmOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-espresso-900/50 p-4 backdrop-blur-xs"
    >
        <div @click.outside="confirmOpen = false" class="w-full max-w-md rounded-3xl border border-cream-200 bg-white p-6 shadow-xl">
            <h3 class="font-display text-lg font-bold text-espresso-900">Hapus Kategori?</h3>
            <p class="mt-2 text-sm text-espresso-500">
                Anda akan menghapus kategori <span class="font-semibold text-espresso-900" x-text="deleteName"></span>. Tindakan ini tidak dapat dibatalkan.
            </p>
            <div class="mt-5 flex justify-end gap-2.5">
                <button type="button" @click="confirmOpen = false" class="rounded-xl border border-cream-300 px-4 py-2 text-sm font-semibold text-espresso-700 hover:bg-cream-100">
                    Batal
                </button>
                <button
                    type="button"
                    @click="$wire.delete(deleteId); confirmOpen = false"
                    class="rounded-xl bg-terracotta-500 px-4 py-2 text-sm font-semibold text-white hover:bg-terracotta-600"
                >
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
