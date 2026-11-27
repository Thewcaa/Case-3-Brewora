<?php

namespace App\Models;

use App\Support\BreworaCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ingredient extends Model
{
    use HasFactory, SoftDeletes;

    public const UNITS = ['gram', 'kilogram', 'ml', 'liter', 'pcs'];

    public const CATEGORIES = [
        'Coffee & Beans',
        'Dairy & Milk',
        'Syrup & Sweetener',
        'Powder & Tea',
        'Topping & Ice',
    ];

    public const LOW_STOCK_THRESHOLD = 10;

    protected $fillable = [
        'name',
        'category',
        'stock',
        'unit',
        'price',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'stock' => 'decimal:2',
            'price' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => BreworaCache::forgetDashboard());
        static::deleted(fn () => BreworaCache::forgetDashboard());
        static::restored(fn () => BreworaCache::forgetDashboard());
        static::forceDeleted(fn () => BreworaCache::forgetDashboard());
    }

    public function stockLogs(): HasMany
    {
        return $this->hasMany(StockLog::class);
    }

    public function isLowStock(): bool
    {
        return (float) $this->stock <= self::LOW_STOCK_THRESHOLD;
    }
}
