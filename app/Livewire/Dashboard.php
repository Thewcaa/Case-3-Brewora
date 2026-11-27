<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\StockLog;
use App\Support\BreworaCache;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Dashboard Admin')]
class Dashboard extends Component
{
    public function refreshCache(): void
    {
        BreworaCache::forgetAll();

        $this->dispatch('toast', [
            'type' => 'success',
            'message' => 'Cache statistik dashboard berhasil diperbarui.',
        ]);
    }

    public function render(): View
    {
        $stats = Cache::remember(BreworaCache::DASHBOARD_STATS_KEY, BreworaCache::TTL_SECONDS, function (): array {
            return [
                'total_products' => Product::count(),
                'available_products' => Product::where('status', 'available')->count(),
                'unavailable_products' => Product::where('status', 'unavailable')->count(),
                'total_categories' => Category::count(),
                'total_ingredients' => Ingredient::count(),
                'total_ingredient_stock' => (float) Ingredient::sum('stock'),
                'low_stock_count' => Ingredient::where('stock', '<=', Ingredient::LOW_STOCK_THRESHOLD)->count(),
            ];
        });

        $inventorySummary = Cache::remember(BreworaCache::DASHBOARD_INVENTORY_SUMMARY_KEY, BreworaCache::TTL_SECONDS, function (): array {
            return Ingredient::query()
                ->select(
                    'category',
                    DB::raw('COUNT(*) as item_count'),
                    DB::raw('SUM(stock) as total_stock'),
                    DB::raw('SUM(CASE WHEN stock <= '.Ingredient::LOW_STOCK_THRESHOLD.' THEN 1 ELSE 0 END) as low_count')
                )
                ->groupBy('category')
                ->orderBy('category')
                ->get()
                ->map(fn ($row): array => [
                    'category' => (string) $row->category,
                    'item_count' => (int) $row->item_count,
                    'total_stock' => (float) $row->total_stock,
                    'low_count' => (int) $row->low_count,
                ])
                ->all();
        });

        $lowStockIngredients = Cache::remember(BreworaCache::DASHBOARD_LOW_STOCK_KEY, BreworaCache::TTL_SECONDS, function (): array {
            return Ingredient::query()
                ->where('stock', '<=', Ingredient::LOW_STOCK_THRESHOLD)
                ->orderBy('stock')
                ->take(8)
                ->get()
                ->map(fn (Ingredient $ingredient): array => [
                    'id' => $ingredient->id,
                    'name' => $ingredient->name,
                    'category' => $ingredient->category,
                    'stock' => (float) $ingredient->stock,
                    'unit' => $ingredient->unit,
                    'status' => $ingredient->status,
                ])
                ->all();
        });

        $recentActivities = Cache::remember(BreworaCache::DASHBOARD_RECENT_ACTIVITIES_KEY, BreworaCache::TTL_SECONDS, function (): array {
            return StockLog::query()
                ->with('ingredient')
                ->latest()
                ->take(8)
                ->get()
                ->map(fn (StockLog $log): array => [
                    'id' => $log->id,
                    'type' => $log->type,
                    'quantity' => (float) $log->quantity,
                    'description' => $log->description,
                    'ingredient_name' => $log->ingredient?->name ?? 'Bahan dihapus',
                    'ingredient_unit' => $log->ingredient?->unit ?? 'unit',
                    'created_at_ts' => $log->created_at?->timestamp,
                ])
                ->all();
        });

        return view('livewire.dashboard', [
            'stats' => $stats,
            'inventorySummary' => $inventorySummary,
            'lowStockIngredients' => $lowStockIngredients,
            'recentActivities' => $recentActivities,
        ])->layoutData([
            'heading' => 'Dashboard Operasional',
            'subheading' => 'Ringkasan menu, persediaan bahan baku, dan aktivitas kedai kopi BREWORA.',
        ]);
    }
}
