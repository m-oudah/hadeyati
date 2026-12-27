<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'donor_id',
        'organization_batch_id',
        'distributor_id',
        'order_type',
        'fulfillment_mode',
        'beneficiary_pool_id',
        'governorate_id',
        'city_id',
        'pickup_point_id',
        'recipient_name_encrypted',
        'recipient_phone_encrypted',
        'recipient_address_encrypted',
        'donor_name',
        'donor_email',
        'hide_sender',
        'gift_message',
        'currency',
        'fx_rate_snapshot',
        'subtotal_usd',
        'packaging_fee_usd',
        'delivery_fee_usd',
        'total_usd',
        'total_charged',
        'payment_gateway',
        'payment_reference',
        'payment_status',
        'paid_at',
        'refunded_at',
        'orders_counted_at',
        'delivery_status',
        'delivered_at',
        'delivery_proof_photo',
        'delivery_proof_note',
    ];

    protected $hidden = [
        'recipient_name_encrypted',
        'recipient_phone_encrypted',
        'recipient_address_encrypted',
    ];

    protected $casts = [
        'recipient_name_encrypted' => 'encrypted',
        'recipient_phone_encrypted' => 'encrypted',
        'recipient_address_encrypted' => 'encrypted',
        'hide_sender' => 'boolean',
        'fx_rate_snapshot' => 'decimal:6',
        'subtotal_usd' => 'decimal:2',
        'packaging_fee_usd' => 'decimal:2',
        'delivery_fee_usd' => 'decimal:2',
        'total_usd' => 'decimal:2',
        'total_charged' => 'decimal:2',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
        'orders_counted_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function distributor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'distributor_id');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(OrganizationBatch::class, 'organization_batch_id');
    }

    public function beneficiary(): BelongsTo
    {
        return $this->belongsTo(BeneficiaryPool::class, 'beneficiary_pool_id');
    }

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function pickupPoint(): BelongsTo
    {
        return $this->belongsTo(PickupPoint::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function packaging(): HasOne
    {
        return $this->hasOne(OrderPackaging::class);
    }

    public function verification(): HasOne
    {
        return $this->hasOne(OrderVerification::class);
    }

    public function isBlindPool(): bool
    {
        return $this->fulfillment_mode === 'blind_pool';
    }

    /**
     * Increment nominated family's benefits_count when a Blind Pool order is actually delivered.
     */
    public function recordBeneficiaryBenefitIfBlind(): void
    {
        if (!$this->isBlindPool() || !$this->beneficiary_pool_id) {
            return;
        }

        $ben = BeneficiaryPool::query()->find($this->beneficiary_pool_id);
        if (!$ben) {
            return;
        }

        $ben->last_served_at = now();
        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'benefits_count')) {
            $ben->benefits_count = ((int) $ben->benefits_count) + 1;
        }
        $ben->save();
    }

    public function resolveRecipientPhoneForSms(): ?string
    {
        if ($this->isBlindPool()) {
            return $this->beneficiary?->phone_encrypted;
        }

        return $this->recipient_phone_encrypted;
    }

    /**
     * Privacy-safe recipient label for donor views (never exposes blind pool PII).
     */
    public function donorSafeRecipientLabel(): string
    {
        if ($this->isBlindPool()) {
            if (!$this->beneficiary) {
                return app()->getLocale() === 'ar'
                    ? 'أسرة موثقة (بانتظار التعيين من الإدارة)'
                    : 'Verified Family (Pending Admin Assignment)';
            }

            return app()->getLocale() === 'ar'
                ? 'أسرة موثقة (محمية الخصوصية — ' . $this->beneficiary->code . ')'
                : 'Verified Family (Privacy Protected — ' . $this->beneficiary->code . ')';
        }

        return (string) $this->recipient_name_encrypted;
    }

    public static function generateOrderNumber(): string
    {
        $prefix = now()->format('Ym');

        $latest = static::query()
            ->where('order_number', 'like', $prefix . '%')
            ->whereRaw("order_number REGEXP '^[0-9]{10}$'")
            ->orderByRaw('CAST(order_number AS UNSIGNED) DESC')
            ->value('order_number');

        $seq = $latest ? ((int) substr((string) $latest, 6)) + 1 : 1;
        $candidate = $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);

        while (static::query()->where('order_number', $candidate)->exists()) {
            $seq++;
            $candidate = $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
        }

        return $candidate;
    }
}
