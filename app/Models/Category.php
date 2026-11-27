<?php

namespace App\Models;

use App\Support\BreworaCache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => BreworaCache::forgetAll());
        static::deleted(fn () => BreworaCache::forgetAll());
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
