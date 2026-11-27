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
    <!-- Search & Filter Bar -->
    <div class="space-y-4 rounded-3xl border border-cream-200 bg-white p-5 shadow-2xs">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="grid flex-1 grid-cols-1 gap-3 sm:grid-cols-3">
                <input
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama bahan baku..."
                    class="rounded-xl border border-cream-300 bg-cream-50 px-4 py-2.5 text-sm text-espresso-900 placeholder-espresso-500 focus:border-sage-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                />

                <select
                    wire:model.live="categoryFilter"
                    class="rounded-xl border border-cream-300 bg-cream-50 px-3.5 py-2.5 text-sm text-espresso-900 focus:border-sage-500 focus:bg-white focus:outline-none"
                >
                    <option value="">Semua Kategori Bahan</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>

                <select
                    wire:model.live="statusFilter"
                    class="rounded-xl border border-cream-300 bg-cream-50 px-3.5 py-2.5 text-sm text-espresso-900 focus:border-sage-500 focus:bg-white focus:outline-none"
                >
                    <option value="">Semua Status</option>
                    <option value="available">Available</option>
                    <option value="unavailable">Unavailable</option>
                </select>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <label class="inline-flex cursor-pointer items-center gap-2 rounded-xl border px-3.5 py-2 text-xs font-semibold transition {{ $lowStock ? 'border-terracotta-500 bg-terracotta-50 text-terracotta-700' : 'border-cream-300 bg-cream-50 text-espresso-700' }}">
                    <input type="checkbox" wire:model.live="lowStock" class="rounded border-cream-300 text-terracotta-500 focus:ring-terracotta-500" />
                    <span>Stok Menipis (&le; 10)</span>
                </label>

                @if ($search || $categoryFilter || $statusFilter || $lowStock)
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="rounded-xl border border-cream-300 px-3.5 py-2 text-xs font-semibold text-espresso-700 hover:bg-cream-100"
                    >
                        Reset
                    </button>
                @endif

                <button
                    type="button"
                    wire:click="openCreate"
                    class="rounded-xl bg-terracotta-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-terracotta-600"
                >
                    + Tambah Bahan
                </button>
            </div>
        </div>
    </div>

    <!-- Ingredients Table -->
    <div class="overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-cream-200 bg-cream-50 text-xs uppercase tracking-wider text-espresso-500">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Bahan Baku</th>
                        <th class="px-6 py-3.5 font-semibold">Kategori</th>
                        <th class="px-6 py-3.5 font-semibold">Stok</th>
                        <th class="px-6 py-3.5 font-semibold">Harga / Satuan</th>
                        <th class="px-6 py-3.5 font-semibold">Status</th>
                        <th class="px-6 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cream-100">
                    @forelse ($ingredients as $ingredient)
                        <tr wire:key="ing-{{ $ingredient->id }}" class="hover:bg-cream-50/70">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-espresso-900">{{ $ingredient->name }}</div>
                                <div class="line-clamp-1 max-w-xs text-xs text-espresso-500">
                                    {{ $ingredient->description ?: 'Tanpa catatan' }}
                                </div>
                            </td>
                            <td class="px-6 py-4 text-xs font-medium text-espresso-700">{{ $ingredient->category }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-bold {{ $ingredient->isLowStock() ? 'text-terracotta-600' : 'text-sage-700' }}">
                                        {{ rtrim(rtrim(number_format((float) $ingredient->stock, 2, '.', ''), '0'), '.') }} {{ $ingredient->unit }}
                                    </span>
                                    @if ($ingredient->isLowStock())
                                        <span class="rounded-full bg-terracotta-100 px-2 py-0.5 text-[10px] font-bold uppercase text-terracotta-700">
                                            Menipis
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-espresso-900">
                                Rp {{ number_format((float) $ingredient->price, 0, ',', '.') }}
                                <span class="text-xs text-espresso-500">/ {{ $ingredient->unit }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $ingredient->status === 'available' ? 'bg-sage-100 text-sage-700' : 'bg-espresso-200/70 text-espresso-700' }}">
                                    {{ $ingredient->status === 'available' ? 'Available' : 'Unavailable' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                    <button
                                        type="button"
                                        wire:click="openStockAdjust({{ $ingredient->id }})"
                                        class="rounded-lg border border-cream-300 bg-cream-50 px-2.5 py-1.5 text-xs font-semibold text-espresso-700 hover:bg-cream-100"
                                    >
                                        +/- Stok
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="openEdit({{ $ingredient->id }})"
                                        class="rounded-lg border border-sage-200 bg-sage-50 px-3 py-1.5 text-xs font-semibold text-sage-700 hover:bg-sage-100"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        @click="askDelete({{ $ingredient->id }}, @js($ingredient->name))"
                                        class="rounded-lg border border-terracotta-500/30 bg-terracotta-50 px-3 py-1.5 text-xs font-semibold text-terracotta-700 hover:bg-terracotta-100"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-sm text-espresso-500">
                                Tidak ada bahan baku yang sesuai dengan pencarian atau filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($ingredients->hasPages())
            <div class="border-t border-cream-200 px-6 py-4">
                {{ $ingredients->links() }}
            </div>
        @endif
    </div>

    <!-- Modal Form Create / Edit -->
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-espresso-900/45 p-4 backdrop-blur-xs">
            <div class="my-8 w-full max-w-xl rounded-3xl border border-cream-200 bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-cream-200 pb-3">
                    <h3 class="font-display text-xl font-bold text-espresso-900">
                        {{ $editingId ? 'Edit Bahan Baku' : 'Tambah Bahan Baku Baru' }}
                    </h3>
                    <button type="button" wire:click="$set('showFormModal', false)" class="text-xl text-espresso-500 hover:text-espresso-900">&times;</button>
                </div>

                <form wire:submit="save" class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Nama Bahan *</label>
                            <input
                                type="text"
                                wire:model="name"
                                placeholder="Contoh: Almond Milk"
                                class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                            />
                            @error('name') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Kategori Bahan *</label>
                            <select
                                wire:model="category"
                                class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                            >
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                            @error('category') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Jumlah Stok *</label>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                wire:model="stock"
                                class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                            />
                            @error('stock') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Satuan *</label>
                            <select
                                wire:model="unit"
                                class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                            >
                                @foreach ($units as $u)
                                    <option value="{{ $u }}">{{ $u }}</option>
                                @endforeach
                            </select>
                            @error('unit') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Status *</label>
                            <select
                                wire:model="status"
                                class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                            >
                                <option value="available">Available</option>
                                <option value="unavailable">Unavailable</option>
                            </select>
                            @error('status') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Harga per Satuan (Rp) *</label>
                        <input
                            type="number"
                            step="100"
                            min="0"
                            wire:model="price"
                            class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                        />
                        @error('price') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Deskripsi</label>
                        <textarea
                            wire:model="description"
                            rows="3"
                            placeholder="Catatan supplier atau spesifikasi bahan..."
                            class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                        ></textarea>
                        @error('description') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2.5 border-t border-cream-200 pt-4">
                        <button type="button" wire:click="$set('showFormModal', false)" class="rounded-xl border border-cream-300 px-4 py-2 text-sm font-semibold text-espresso-700 hover:bg-cream-100">
                            Batal
                        </button>
                        <button type="submit" class="rounded-xl bg-terracotta-500 px-5 py-2 text-sm font-semibold text-white hover:bg-terracotta-600">
                            Simpan Bahan Baku
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Modal Penyesuaian Stok -->
    @if ($showStockModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-espresso-900/45 p-4 backdrop-blur-xs">
            <div class="w-full max-w-md rounded-3xl border border-cream-200 bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-cream-200 pb-3">
                    <h3 class="font-display text-lg font-bold text-espresso-900">Mutasi Stok: {{ $adjustIngredientName }}</h3>
                    <button type="button" wire:click="$set('showStockModal', false)" class="text-xl text-espresso-500 hover:text-espresso-900">&times;</button>
                </div>

                <form wire:submit="saveStockAdjust" class="mt-4 space-y-4">
                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Tipe Mutasi *</label>
                        <select wire:model="adjustType" class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none">
                            <option value="in">Stok Masuk (+)</option>
                            <option value="out">Stok Keluar (-)</option>
                        </select>
                        @error('adjustType') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Jumlah *</label>
                        <input
                            type="number"
                            step="0.01"
                            min="0.01"
                            wire:model="adjustQuantity"
                            placeholder="Contoh: 5"
                            class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                        />
                        @error('adjustQuantity') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Keterangan</label>
                        <input
                            type="text"
                            wire:model="adjustDescription"
                            placeholder="Contoh: Pengiriman supplier mingguan"
                            class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                        />
                        @error('adjustDescription') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end gap-2.5 border-t border-cream-200 pt-4">
                        <button type="button" wire:click="$set('showStockModal', false)" class="rounded-xl border border-cream-300 px-4 py-2 text-sm font-semibold text-espresso-700 hover:bg-cream-100">
                            Batal
                        </button>
                        <button type="submit" class="rounded-xl bg-sage-500 px-5 py-2 text-sm font-semibold text-white hover:bg-sage-600">
                            Catat Mutasi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Alpine.js Soft Delete Confirmation Modal -->
    <div
        x-cloak
        x-show="confirmOpen"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-espresso-900/50 p-4 backdrop-blur-xs"
    >
        <div @click.outside="confirmOpen = false" class="w-full max-w-md rounded-3xl border border-cream-200 bg-white p-6 shadow-xl">
            <h3 class="font-display text-lg font-bold text-espresso-900">Pindahkan Bahan Baku ke Trash?</h3>
            <p class="mt-2 text-sm text-espresso-500">
                Bahan <span class="font-semibold text-espresso-900" x-text="deleteName"></span> akan dihapus sementara (Soft Delete) dan dapat dipulihkan kapan saja dari halaman Trash.
            </p>
            <div class="mt-5 flex justify-end gap-2.5">
                <button type="button" @click="confirmOpen = false" class="rounded-xl border border-cream-300 px-4 py-2 text-sm font-semibold text-espresso-700 hover:bg-cream-100">
                    Batal
                </button>
                <button
                    type="button"
                    @click="$wire.softDelete(deleteId); confirmOpen = false"
                    class="rounded-xl bg-terracotta-500 px-4 py-2 text-sm font-semibold text-white hover:bg-terracotta-600"
                >
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>
</div>
