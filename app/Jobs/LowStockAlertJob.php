<?php

namespace App\Jobs;

use App\Models\Ingredient;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class LowStockAlertJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public Ingredient $ingredient) {}

    public function handle(): void
    {
        if (! $this->ingredient->isLowStock()) {
            return;
        }

        Log::warning('BREWORA Low Stock Alert', [
            'ingredient_id' => $this->ingredient->id,
            'name' => $this->ingredient->name,
            'category' => $this->ingredient->category,
            'stock' => (float) $this->ingredient->stock,
            'unit' => $this->ingredient->unit,
            'threshold' => Ingredient::LOW_STOCK_THRESHOLD,
        ]);
    }
}
