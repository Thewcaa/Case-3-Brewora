<?php

namespace App\Console\Commands;

use App\Jobs\LowStockAlertJob;
use App\Models\Ingredient;
use Illuminate\Console\Command;

class CheckLowStockCommand extends Command
{
    protected $signature = 'brewora:check-low-stock';

    protected $description = 'Periksa bahan baku dengan stok menipis (<= 10) dan kirim job notifikasi.';

    public function handle(): int
    {
        $lowStockItems = Ingredient::query()
            ->where('stock', '<=', Ingredient::LOW_STOCK_THRESHOLD)
            ->get();

        foreach ($lowStockItems as $ingredient) {
            LowStockAlertJob::dispatch($ingredient);
        }

        $this->info("Pemeriksaan selesai: {$lowStockItems->count()} bahan baku stok menipis diproses.");

        return self::SUCCESS;
    }
}
