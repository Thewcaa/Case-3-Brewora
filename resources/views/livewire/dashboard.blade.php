<div class="space-y-6">
    <!-- Greeting & Quick Action Banner -->
    <div class="flex flex-col justify-between gap-4 rounded-3xl border border-sage-200 bg-gradient-to-r from-sage-700 to-sage-500 p-6 text-white shadow-sm sm:flex-row sm:items-center">
        <div class="space-y-1">
            <div class="text-xs font-semibold uppercase tracking-wider text-sage-100">Ringkasan Harian Kedai</div>
            <h2 class="font-display text-2xl font-bold">Halo, {{ auth()->user()->name }}</h2>
            <p class="text-sm text-sage-50/90">
                Pantau seluruh {{ $stats['total_products'] }} menu dan {{ $stats['total_ingredients'] }} bahan baku yang tersimpan di database.
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-2.5">
            <button
                type="button"
                wire:click="refreshCache"
                class="inline-flex items-center gap-1.5 rounded-xl bg-white/15 px-3.5 py-2 text-xs font-semibold text-white ring-1 ring-white/25 transition hover:bg-white/25"
            >
                Segarkan Cache
            </button>
            <a
                href="{{ route('products.index') }}"
                class="inline-flex items-center gap-1.5 rounded-xl bg-terracotta-500 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-terracotta-600"
            >
                + Kelola Menu
            </a>
        </div>
    </div>

    <!-- 5 Stat Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-5">
        <div class="rounded-2xl border border-sage-200 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wide text-espresso-500">Total Menu</span>
                <span class="rounded-lg bg-sage-50 px-2 py-1 text-xs font-semibold text-sage-700">{{ $stats['total_categories'] }} Kat.</span>
            </div>
            <div class="mt-3 font-display text-3xl font-bold text-espresso-900">{{ $stats['total_products'] }}</div>
            <p class="mt-1 text-xs text-espresso-500">Seluruh item makanan &amp; minuman</p>
        </div>

        <div class="rounded-2xl border border-cream-200 bg-white p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wide text-espresso-500">Total Stok Bahan</span>
                <span class="rounded-lg bg-cream-100 px-2 py-1 text-xs font-semibold text-espresso-700">{{ $stats['total_ingredients'] }} Item</span>
            </div>
            <div class="mt-3 font-display text-3xl font-bold text-espresso-900">{{ number_format($stats['total_ingredient_stock'], 0, ',', '.') }}</div>
            <p class="mt-1 text-xs text-espresso-500">Akumulasi unit bahan baku aktif</p>
        </div>

        <div class="rounded-2xl border border-terracotta-500/30 bg-terracotta-50/70 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wide text-terracotta-700">Stok Menipis</span>
                <span class="rounded-lg bg-terracotta-500 px-2 py-1 text-xs font-semibold text-white">&le; 10</span>
            </div>
            <div class="mt-3 font-display text-3xl font-bold text-terracotta-700">{{ $stats['low_stock_count'] }}</div>
            <p class="mt-1 text-xs text-terracotta-600">Bahan baku perlu restock segera</p>
        </div>

        <div class="rounded-2xl border border-sage-200 bg-sage-50/60 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wide text-sage-700">Menu Tersedia</span>
                <span class="rounded-lg bg-sage-500 px-2 py-1 text-xs font-semibold text-white">Aktif</span>
            </div>
            <div class="mt-3 font-display text-3xl font-bold text-sage-800">{{ $stats['available_products'] }}</div>
            <p class="mt-1 text-xs text-sage-700">Siap dipesan pelanggan hari ini</p>
        </div>

        <div class="rounded-2xl border border-cream-300 bg-cream-50 p-5 shadow-2xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wide text-espresso-500">Menu Nonaktif</span>
                <span class="rounded-lg bg-espresso-200/60 px-2 py-1 text-xs font-semibold text-espresso-700">Off</span>
            </div>
            <div class="mt-3 font-display text-3xl font-bold text-espresso-700">{{ $stats['unavailable_products'] }}</div>
            <p class="mt-1 text-xs text-espresso-500">Menu berstatus unavailable</p>
        </div>
    </div>

    <!-- Main Operational Grid -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
        <!-- Ringkasan Persediaan Bahan Baku -->
        <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-2xs lg:col-span-5">
            <div class="flex items-center justify-between border-b border-cream-200 pb-4">
                <div>
                    <h3 class="font-display text-lg font-bold text-espresso-900">Ringkasan Persediaan</h3>
                    <p class="text-xs text-espresso-500">Distribusi stok bahan baku per kategori</p>
                </div>
                <a href="{{ route('ingredients.index') }}" class="text-xs font-semibold text-sage-600 hover:text-sage-700">
                    Lihat Semua &rarr;
                </a>
            </div>

            <div class="mt-4 space-y-3">
                @forelse ($inventorySummary as $row)
                    <div class="rounded-2xl border border-cream-200/80 bg-cream-50/70 p-3.5">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm font-semibold text-espresso-900">{{ $row['category'] }}</div>
                                <div class="text-xs text-espresso-500">{{ $row['item_count'] }} jenis bahan</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold text-sage-700">{{ number_format($row['total_stock'], 0, ',', '.') }} unit</div>
                                @if ($row['low_count'] > 0)
                                    <span class="inline-block rounded-full bg-terracotta-100 px-2 py-0.5 text-[11px] font-semibold text-terracotta-700">
                                        {{ $row['low_count'] }} menipis
                                    </span>
                                @else
                                    <span class="inline-block rounded-full bg-sage-100 px-2 py-0.5 text-[11px] font-semibold text-sage-700">
                                        Aman
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-espresso-500">Belum ada data bahan baku.</p>
                @endforelse
            </div>
        </div>

        <!-- Daftar Bahan Baku Hampir Habis -->
        <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-2xs lg:col-span-7">
            <div class="flex items-center justify-between border-b border-cream-200 pb-4">
                <div>
                    <h3 class="font-display text-lg font-bold text-espresso-900">Bahan Baku Hampir Habis</h3>
                    <p class="text-xs text-espresso-500">Item dengan jumlah stok &le; 10 yang memerlukan perhatian</p>
                </div>
                <a href="{{ route('ingredients.index', ['lowStock' => 1]) }}" class="rounded-xl bg-terracotta-50 px-3 py-1.5 text-xs font-semibold text-terracotta-700 hover:bg-terracotta-100">
                    Filter Stok Menipis
                </a>
            </div>

            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-cream-200 text-xs uppercase text-espresso-500">
                            <th class="pb-2.5 font-semibold">Bahan</th>
                            <th class="pb-2.5 font-semibold">Kategori</th>
                            <th class="pb-2.5 font-semibold">Stok</th>
                            <th class="pb-2.5 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-cream-100">
                        @forelse ($lowStockIngredients as $ingredient)
                            <tr class="hover:bg-cream-50/70">
                                <td class="py-3 font-semibold text-espresso-900">{{ $ingredient['name'] }}</td>
                                <td class="py-3 text-xs text-espresso-500">{{ $ingredient['category'] }}</td>
                                <td class="py-3 font-bold text-terracotta-600">
                                    {{ rtrim(rtrim(number_format($ingredient['stock'], 2, '.', ''), '0'), '.') }} {{ $ingredient['unit'] }}
                                </td>
                                <td class="py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $ingredient['status'] === 'available' ? 'bg-sage-100 text-sage-700' : 'bg-espresso-200/70 text-espresso-700' }}">
                                        {{ $ingredient['status'] === 'available' ? 'Available' : 'Unavailable' }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-sm text-sage-700">
                                    Semua persediaan bahan baku berada di atas batas minimum!
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Aktivitas Terbaru -->
    <div class="rounded-3xl border border-cream-200 bg-white p-6 shadow-2xs">
        <div class="flex items-center justify-between border-b border-cream-200 pb-4">
            <div>
                <h3 class="font-display text-lg font-bold text-espresso-900">Aktivitas Stok Terbaru</h3>
                <p class="text-xs text-espresso-500">Riwayat mutasi masuk dan keluar bahan baku</p>
            </div>
            <span class="rounded-full bg-cream-100 px-3 py-1 text-xs font-medium text-espresso-700">
                {{ count($recentActivities) }} log terakhir
            </span>
        </div>

        <div class="mt-4 divide-y divide-cream-100">
            @forelse ($recentActivities as $log)
                <div class="flex flex-col justify-between gap-2 py-3 sm:flex-row sm:items-center">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-xl text-xs font-bold {{ $log['type'] === 'in' ? 'bg-sage-100 text-sage-700' : 'bg-terracotta-100 text-terracotta-700' }}">
                            {{ $log['type'] === 'in' ? '+IN' : '-OUT' }}
                        </span>
                        <div>
                            <div class="text-sm font-semibold text-espresso-900">
                                {{ $log['ingredient_name'] }}
                                <span class="font-normal text-espresso-500">
                                    ({{ $log['type'] === 'in' ? '+' : '-' }}{{ rtrim(rtrim(number_format($log['quantity'], 2, '.', ''), '0'), '.') }} {{ $log['ingredient_unit'] }})
                                </span>
                            </div>
                            <p class="text-xs text-espresso-500">{{ $log['description'] ?? 'Pembaruan stok bahan baku' }}</p>
                        </div>
                    </div>
                    <span class="text-xs text-espresso-500">{{ $log['created_at_ts'] ? \Illuminate\Support\Carbon::createFromTimestamp($log['created_at_ts'])->diffForHumans() : '-' }}</span>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-espresso-500">Belum ada aktivitas log stok terbaru.</p>
            @endforelse
        </div>
    </div>
</div>
