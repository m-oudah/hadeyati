<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganizationBatch extends Model
{
    protected $fillable = [
        'organization_id',
        'batch_code',
        'title',
        'governorate_id',
        'city_id',
        'total_recipients',
        'delivered_count',
        'exception_count',
        'currency',
        'fx_rate_snapshot',
        'total_amount_usd',
        'total_amount_charged',
        'payment_status',
        'status',
        'current_step',
        'draft_state_json',
        'paid_at',
    ];

    protected $casts = [
        'fx_rate_snapshot' => 'decimal:6',
        'total_amount_usd' => 'decimal:2',
        'total_amount_charged' => 'decimal:2',
        'current_step' => 'integer',
        'draft_state_json' => 'array',
        'paid_at' => 'datetime',
    ];

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(User::class, 'organization_id');
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function excelImports(): HasMany
    {
        return $this->hasMany(ExcelImport::class);
    }

    public function completionPercentage(): int
    {
        if ($this->total_recipients <= 0) {
            return 0;
        }

        return (int) round((($this->delivered_count + $this->exception_count) / $this->total_recipients) * 100);
    }
}
