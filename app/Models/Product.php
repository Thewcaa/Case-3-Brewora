<?php

namespace App\Models;

use App\Support\BreworaCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'category_id',
        'price',
        'description',
        'image',
        'status',
    ];

    protected function casts(): array
    {
        return [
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

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
