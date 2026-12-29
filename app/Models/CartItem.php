<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CartItem extends Model
{
    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_PAID = 'paid';
    public const STATUS_REMOVED = 'removed';

    protected $fillable = [
        'user_id',
        'item_id',
        'quantity',
        'custom_components_json',
        'unit_price_usd',
        'subtotal_usd',
        'current_step',
        'checkout_state_json',
        'status',
        'order_id',
        'customer_email',
        'reminder_sent_at',
        'reminder_count',
    ];

    protected $casts = [
        'custom_components_json' => 'array',
        'checkout_state_json' => 'array',
        'current_step' => 'integer',
        'quantity' => 'integer',
        'unit_price_usd' => 'decimal:2',
        'subtotal_usd' => 'decimal:2',
        'reminder_sent_at' => 'datetime',
        'reminder_count' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(Item::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_UNPAID);
    }
}
