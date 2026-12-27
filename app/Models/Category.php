<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualAttributes;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class Category extends Model
{
    use HasBilingualAttributes;

    public const SCOPE_SINGLE_ITEM = 'single_item';
    public const SCOPE_BASKET = 'basket';
    public const SCOPE_BOTH = 'both';

    protected $fillable = [
        'slug',
        'scope',
        'name_ar',
        'name_en',
        'description_ar',
        'description_en',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(Item::class);
    }

    public function scopeForSingleItems(Builder $query): Builder
    {
        if (Schema::hasColumn('categories', 'scope')) {
            return $query->whereIn('scope', [self::SCOPE_SINGLE_ITEM, self::SCOPE_BOTH]);
        }
        return $query;
    }

    public function scopeForBaskets(Builder $query): Builder
    {
        if (Schema::hasColumn('categories', 'scope')) {
            return $query->whereIn('scope', [self::SCOPE_BASKET, self::SCOPE_BOTH]);
        }
        return $query;
    }
}
