<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MerchantAccount extends Model
{
    public const TYPE_WHOLESALER = 'wholesaler';
    public const TYPE_DISTRIBUTOR = 'distributor';

    protected $fillable = [
        'name',
        'type',
        'user_id',
        'phone',
        'governorate_id',
        'address',
        'opening_balance_nis',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'opening_balance_nis' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(MerchantTransaction::class);
    }

    public function typeLabel(?bool $isAr = null): string
    {
        $isAr = $isAr ?? (app()->getLocale() === 'ar');
        return $this->type === self::TYPE_DISTRIBUTOR
            ? ($isAr ? 'موزع معتمد (نقطة توزيع / سوبرماركت)' : 'Accredited Distributor (Supermarket)')
            : ($isAr ? 'تاجر جملة' : 'Wholesaler');
    }

    public function shortTypeLabel(?bool $isAr = null): string
    {
        $isAr = $isAr ?? (app()->getLocale() === 'ar');
        return $this->type === self::TYPE_DISTRIBUTOR
            ? ($isAr ? 'موزع معتمد' : 'Distributor')
            : ($isAr ? 'تاجر جملة' : 'Wholesaler');
    }

    public function totalChargesNis(): float
    {
        $charges = array_key_exists('charges_sum', $this->attributes)
            ? (float) ($this->attributes['charges_sum'] ?? 0)
            : (float) $this->transactions()->where('type', MerchantTransaction::TYPE_CHARGE)->sum('amount_nis');

        return round((float) $this->opening_balance_nis + $charges, 2);
    }

    public function totalPaymentsNis(): float
    {
        $payments = array_key_exists('payments_sum', $this->attributes)
            ? (float) ($this->attributes['payments_sum'] ?? 0)
            : (float) $this->transactions()->where('type', MerchantTransaction::TYPE_PAYMENT)->sum('amount_nis');

        return round($payments, 2);
    }

    public function remainingBalanceNis(): float
    {
        return round($this->totalChargesNis() - $this->totalPaymentsNis(), 2);
    }
}
