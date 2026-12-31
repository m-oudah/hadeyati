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
        'assigned_beneficiary_ids',
        'governorate_id',
        'city_id',
        'recipient_neighborhood',
        'recipient_nearest_landmark',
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
        'wallet_used_usd',
        'total_charged',
        'payment_gateway',
        'payment_reference',
        'payment_status',
        'paid_at',
        'refunded_at',
        'wallet_refunded_at',
        'orders_counted_at',
        'delivery_status',
        'preparation_step',
        'delivery_method',
        'delivery_courier_name',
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
        'assigned_beneficiary_ids' => 'array',
        'fx_rate_snapshot' => 'decimal:6',
        'subtotal_usd' => 'decimal:2',
        'packaging_fee_usd' => 'decimal:2',
        'delivery_fee_usd' => 'decimal:2',
        'total_usd' => 'decimal:2',
        'wallet_used_usd' => 'decimal:4',
        'total_charged' => 'decimal:2',
        'paid_at' => 'datetime',
        'refunded_at' => 'datetime',
        'wallet_refunded_at' => 'datetime',
        'orders_counted_at' => 'datetime',
        'delivered_at' => 'datetime',
        'preparation_step' => 'integer',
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

    public function fullFormattedRecipientAddress(): string
    {
        $parts = array_filter([
            $this->governorate?->localized('name'),
            $this->city?->localized('name'),
            trim((string) ($this->recipient_neighborhood ?? '')),
            trim((string) ($this->recipient_nearest_landmark ?? '')) !== ''
                ? ((app()->getLocale() === 'ar' ? 'قرب ' : 'Near ') . trim((string) $this->recipient_nearest_landmark))
                : '',
            trim((string) ($this->recipient_address_encrypted ?? '')),
        ], fn ($v) => $v !== null && $v !== '');

        return implode(' — ', $parts);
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
     * Resolve all assigned Blind Pool families (supports multiple families per order).
     *
     * @return \Illuminate\Support\Collection<int, BeneficiaryPool>
     */
    public function assignedBeneficiaries(): \Illuminate\Support\Collection
    {
        $ids = is_array($this->assigned_beneficiary_ids) ? array_values(array_filter(array_map('intval', $this->assigned_beneficiary_ids))) : [];
        if (empty($ids) && $this->beneficiary_pool_id) {
            $ids = [(int) $this->beneficiary_pool_id];
        }
        if (empty($ids)) {
            return collect();
        }

        $loaded = BeneficiaryPool::query()
            ->with(['governorate', 'city'])
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        return collect($ids)->map(fn (int $id) => $loaded->get($id))->filter()->values();
    }

    /**
     * Increment linked platform beneficiaries' benefits_count and last_served_at
     * when a Blind Pool OR Organization Campaign (or any linked) order is delivered.
     */
    public function recordBeneficiaryBenefitIfBlind(): void
    {
        $this->recordBeneficiaryBenefitOnDelivery();
    }

    public function recordBeneficiaryBenefitOnDelivery(): void
    {
        $families = collect();

        if ($this->isBlindPool()) {
            $families = $this->assignedBeneficiaries();
        } else {
            // Link organization campaign child orders (or specific recipient orders) to BeneficiaryPool
            if (!$this->beneficiary_pool_id && $this->organization_batch_id) {
                $resolved = BeneficiaryPool::findOrRegisterFromRecipient(
                    (string) ($this->recipient_name_encrypted ?? ''),
                    $this->recipient_phone_encrypted,
                    $this->governorate_id,
                    null,
                    $this->recipient_address_encrypted
                );
                if ($resolved) {
                    $this->beneficiary_pool_id = $resolved->id;
                    $this->saveQuietly();
                    $families = collect([$resolved]);
                }
            } elseif ($this->beneficiary_pool_id) {
                $ben = BeneficiaryPool::query()->find($this->beneficiary_pool_id);
                if ($ben) {
                    $families = collect([$ben]);
                }
            }
        }

        if ($families->isEmpty()) {
            return;
        }

        $hasBenefitsCol = \Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'benefits_count');
        foreach ($families as $ben) {
            $ben->last_served_at = now();
            if ($hasBenefitsCol) {
                $ben->benefits_count = ((int) $ben->benefits_count) + 1;
            }
            $ben->save();
        }
    }

    public function resolveRecipientPhoneForSms(): ?string
    {
        if ($this->isBlindPool()) {
            return $this->beneficiary?->phone_encrypted;
        }

        return $this->recipient_phone_encrypted;
    }

    /**
     * Resolve all recipient SMS phone numbers (supports multi-family Blind Pool orders).
     *
     * @return array<int, string>
     */
    public function resolveAllRecipientPhonesForSms(): array
    {
        if ($this->isBlindPool()) {
            return $this->assignedBeneficiaries()
                ->map(fn (BeneficiaryPool $b) => trim((string) $b->phone_encrypted))
                ->filter()
                ->unique()
                ->values()
                ->all();
        }

        $phone = trim((string) $this->recipient_phone_encrypted);
        return $phone !== '' ? [$phone] : [];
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

    /**
     * Atomically refund this paid order's total_usd to the donor's wallet balance once upon cancellation.
     * Returns the USD amount refunded (0.0 if not eligible or already refunded).
     */
    public function refundToDonorWalletIfEligible(): float
    {
        if (!$this->donor_id || $this->organization_batch_id !== null || $this->payment_status !== 'paid') {
            return 0.0;
        }
        if (
            !\Illuminate\Support\Facades\Schema::hasColumn('users', 'wallet_balance_usd')
            || !\Illuminate\Support\Facades\Schema::hasColumn('orders', 'wallet_refunded_at')
        ) {
            return 0.0;
        }

        return (float) \Illuminate\Support\Facades\DB::transaction(function () {
            $lockedOrder = static::query()->whereKey($this->id)->lockForUpdate()->first();
            if (!$lockedOrder || !$lockedOrder->donor_id || $lockedOrder->payment_status !== 'paid' || $lockedOrder->wallet_refunded_at !== null) {
                return 0.0;
            }

            $refundUsd = round(max(0.0, (float) $lockedOrder->total_usd), 4);
            if ($refundUsd <= 0) {
                return 0.0;
            }

            $donor = User::query()->whereKey($lockedOrder->donor_id)->lockForUpdate()->first();
            if (!$donor) {
                return 0.0;
            }

            $donor->wallet_balance_usd = round(((float) $donor->wallet_balance_usd) + $refundUsd, 4);
            $donor->save();

            $lockedOrder->wallet_refunded_at = now();
            $lockedOrder->refunded_at = $lockedOrder->refunded_at ?? now();
            $lockedOrder->save();

            return $refundUsd;
        });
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
