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
    <div class="flex flex-col gap-4 rounded-3xl border border-cream-200 bg-white p-5 shadow-2xs lg:flex-row lg:items-center lg:justify-between">
        <div class="grid flex-1 grid-cols-1 gap-3 sm:grid-cols-3">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama menu..."
                class="rounded-xl border border-cream-300 bg-cream-50 px-4 py-2.5 text-sm text-espresso-900 placeholder-espresso-500 focus:border-sage-500 focus:bg-white focus:outline-none focus:ring-2 focus:ring-sage-500/20"
            />

            <select
                wire:model.live="categoryFilter"
                class="rounded-xl border border-cream-300 bg-cream-50 px-3.5 py-2.5 text-sm text-espresso-900 focus:border-sage-500 focus:bg-white focus:outline-none"
            >
                <option value="">Semua Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                @endforeach
            </select>

            <select
                wire:model.live="statusFilter"
                class="rounded-xl border border-cream-300 bg-cream-50 px-3.5 py-2.5 text-sm text-espresso-900 focus:border-sage-500 focus:bg-white focus:outline-none"
            >
                <option value="">Semua Status</option>
                <option value="available">Available (Tersedia)</option>
                <option value="unavailable">Unavailable (Nonaktif)</option>
            </select>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            @if ($search || $categoryFilter || $statusFilter)
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="rounded-xl border border-cream-300 px-3.5 py-2.5 text-xs font-semibold text-espresso-700 hover:bg-cream-100"
                >
                    Reset Filter
                </button>
            @endif

            <a
                href="{{ route('trash.index') }}"
                class="rounded-xl border border-cream-300 bg-cream-50 px-3.5 py-2.5 text-xs font-semibold text-espresso-700 hover:bg-cream-100"
            >
                Lihat Trash
            </a>

            <button
                type="button"
                wire:click="openCreate"
                class="rounded-xl bg-terracotta-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-terracotta-600"
            >
                + Tambah Menu
            </button>
        </div>
    </div>

    <!-- Products Table -->
    <div class="overflow-hidden rounded-3xl border border-cream-200 bg-white shadow-2xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-cream-200 bg-cream-50 text-xs uppercase tracking-wider text-espresso-500">
                    <tr>
                        <th class="px-6 py-3.5 font-semibold">Menu</th>
                        <th class="px-6 py-3.5 font-semibold">Kategori</th>
                        <th class="px-6 py-3.5 font-semibold">Harga</th>
                        <th class="px-6 py-3.5 font-semibold">Status</th>
                        <th class="px-6 py-3.5 text-right font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-cream-100">
                    @forelse ($products as $product)
                        <tr wire:key="prod-{{ $product->id }}" class="hover:bg-cream-50/70">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    @if ($product->image)
                                        <img
                                            src="{{ asset('storage/'.$product->image) }}"
                                            alt="{{ $product->name }}"
                                            class="h-12 w-12 shrink-0 rounded-xl object-cover ring-1 ring-cream-200"
                                        />
                                    @else
                                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-sage-50 text-xs font-bold text-sage-700 ring-1 ring-sage-200">
                                            {{ strtoupper(substr($product->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-semibold text-espresso-900">{{ $product->name }}</div>
                                        <div class="line-clamp-1 max-w-xs text-xs text-espresso-500">
                                            {{ $product->description ?: 'Tanpa deskripsi' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full bg-cream-100 px-2.5 py-1 text-xs font-semibold text-espresso-700">
                                    {{ $product->category?->name ?? '-' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 font-semibold text-espresso-900">
                                Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                <button
                                    type="button"
                                    wire:click="toggleStatus({{ $product->id }})"
                                    title="Klik untuk ubah status"
                                    class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold transition {{ $product->status === 'available' ? 'bg-sage-100 text-sage-700 hover:bg-sage-200' : 'bg-espresso-200/70 text-espresso-700 hover:bg-espresso-200' }}"
                                >
                                    <span class="h-1.5 w-1.5 rounded-full {{ $product->status === 'available' ? 'bg-sage-600' : 'bg-espresso-500' }}"></span>
                                    {{ $product->status === 'available' ? 'Available' : 'Unavailable' }}
                                </button>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <button
                                        type="button"
                                        wire:click="openEdit({{ $product->id }})"
                                        class="rounded-lg border border-sage-200 bg-sage-50 px-3 py-1.5 text-xs font-semibold text-sage-700 hover:bg-sage-100"
                                    >
                                        Edit
                                    </button>
                                    <button
                                        type="button"
                                        @click="askDelete({{ $product->id }}, @js($product->name))"
                                        class="rounded-lg border border-terracotta-500/30 bg-terracotta-50 px-3 py-1.5 text-xs font-semibold text-terracotta-700 hover:bg-terracotta-100"
                                    >
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-sm text-espresso-500">
                                Tidak ada menu yang ditemukan dengan filter saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($products->hasPages())
            <div class="border-t border-cream-200 px-6 py-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- Form Modal Create / Edit -->
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-espresso-900/45 p-4 backdrop-blur-xs">
            <div class="my-8 w-full max-w-xl rounded-3xl border border-cream-200 bg-white p-6 shadow-xl">
                <div class="flex items-center justify-between border-b border-cream-200 pb-3">
                    <h3 class="font-display text-xl font-bold text-espresso-900">
                        {{ $editingId ? 'Edit Menu' : 'Tambah Menu Baru' }}
                    </h3>
                    <button type="button" wire:click="$set('showFormModal', false)" class="text-xl text-espresso-500 hover:text-espresso-900">&times;</button>
                </div>

                <form wire:submit="save" class="mt-4 space-y-4">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Nama Menu *</label>
                            <input
                                type="text"
                                wire:model="name"
                                placeholder="Contoh: Oat Caramel Latte"
                                class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                            />
                            @error('name') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Kategori *</label>
                            <select
                                wire:model="category_id"
                                class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                            >
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Harga (Rp) *</label>
                            <input
                                type="number"
                                step="100"
                                min="0"
                                wire:model="price"
                                placeholder="32000"
                                class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                            />
                            @error('price') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Status *</label>
                            <select
                                wire:model="status"
                                class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none"
                            >
                                <option value="available">Available (Tersedia)</option>
                                <option value="unavailable">Unavailable (Tidak Aktif)</option>
                            </select>
                            @error('status') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Deskripsi Menu</label>
                        <textarea
                            wire:model="description"
                            rows="3"
                            placeholder="Catatan rasa, penyajian, atau komposisi..."
                            class="w-full rounded-xl border border-cream-300 px-3.5 py-2.5 text-sm focus:border-sage-500 focus:outline-none focus:ring-2 focus:ring-sage-500/20"
                        ></textarea>
                        @error('description') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="mb-1.5 block text-xs font-semibold uppercase tracking-wide text-espresso-700">Gambar Menu (Opsional)</label>
                        <input
                            type="file"
                            wire:model="image"
                            accept="image/*"
                            class="w-full rounded-xl border border-dashed border-cream-300 bg-cream-50 px-3.5 py-2 text-xs text-espresso-700 file:mr-3 file:rounded-lg file:border-0 file:bg-sage-500 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-white hover:file:bg-sage-600"
                        />
                        @error('image') <p class="mt-1 text-xs font-medium text-terracotta-600">{{ $message }}</p> @enderror

                        @if ($image)
                            <img src="{{ $image->temporaryUrl() }}" alt="Preview" class="mt-2 h-20 w-20 rounded-xl object-cover ring-1 ring-cream-200" />
                        @elseif ($existingImage)
                            <img src="{{ asset('storage/'.$existingImage) }}" alt="Current" class="mt-2 h-20 w-20 rounded-xl object-cover ring-1 ring-cream-200" />
                        @endif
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
                            Simpan Menu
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
            <h3 class="font-display text-lg font-bold text-espresso-900">Pindahkan Menu ke Trash?</h3>
            <p class="mt-2 text-sm text-espresso-500">
                Menu <span class="font-semibold text-espresso-900" x-text="deleteName"></span> akan dihapus sementara (Soft Delete) dan masih dapat dipulihkan dari halaman Trash.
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
