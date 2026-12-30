<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BeneficiaryPool extends Model
{
    protected $table = 'beneficiary_pool';

    protected $fillable = [
        'code',
        'governorate_id',
        'city_id',
        'neighborhood',
        'nearest_landmark',
        'full_name_encrypted',
        'phone_encrypted',
        'phone_hash',
        'national_id_encrypted',
        'national_id_hash',
        'address_encrypted',
        'family_size',
        'benefits_count',
        'priority_score',
        'last_served_at',
        'cooldown_days',
        'is_verified',
        'is_active',
        'notes',
    ];

    protected $hidden = [
        'full_name_encrypted',
        'phone_encrypted',
        'national_id_encrypted',
        'address_encrypted',
        'phone_hash',
        'national_id_hash',
    ];

    protected $casts = [
        'full_name_encrypted' => 'encrypted',
        'phone_encrypted' => 'encrypted',
        'national_id_encrypted' => 'encrypted',
        'address_encrypted' => 'encrypted',
        'last_served_at' => 'datetime',
        'is_verified' => 'boolean',
        'is_active' => 'boolean',
        'family_size' => 'integer',
        'benefits_count' => 'integer',
        'priority_score' => 'integer',
        'cooldown_days' => 'integer',
    ];

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function fullFormattedAddress(): string
    {
        $parts = array_filter([
            $this->governorate?->localized('name'),
            $this->city?->localized('name'),
            trim((string) ($this->neighborhood ?? '')),
            trim((string) ($this->nearest_landmark ?? '')) !== ''
                ? ((app()->getLocale() === 'ar' ? 'قرب ' : 'Near ') . trim((string) $this->nearest_landmark))
                : '',
            trim((string) ($this->address_encrypted ?? '')),
        ], fn ($v) => $v !== null && $v !== '');

        return implode(' — ', $parts);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'beneficiary_pool_id');
    }

    /**
     * All platform orders (individual, blind pool, or organization campaign) linked to this beneficiary.
     */
    public function benefitHistoryOrders(): \Illuminate\Support\Collection
    {
        $id = (int) $this->id;

        return Order::query()
            ->with(['batch.organization', 'items.item', 'governorate'])
            ->where(function ($q) use ($id) {
                $q->where('beneficiary_pool_id', $id);
                if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'assigned_beneficiary_ids')) {
                    $q->orWhereJsonContains('assigned_beneficiary_ids', $id)
                      ->orWhereJsonContains('assigned_beneficiary_ids', (string) $id);
                }
            })
            ->where('delivery_status', '!=', 'cancelled')
            ->latest()
            ->get();
    }

    /**
     * Find an existing platform beneficiary by National ID or normalized phone,
     * or register a new BeneficiaryPool record so campaign deliveries are tracked per beneficiary.
     */
    public static function findOrRegisterFromRecipient(
        string $fullName,
        ?string $rawPhone,
        ?int $governorateId = null,
        ?string $nationalId = null,
        ?string $address = null
    ): ?self {
        $cleanName = trim($fullName);
        $normalizedPhone = $rawPhone ? (\App\Services\SmsService::normalizePalestinianPhone($rawPhone) ?: preg_replace('/\D+/', '', trim($rawPhone))) : '';
        $cleanNid = $nationalId ? preg_replace('/\D+/', '', trim($nationalId)) : '';

        if ($cleanName === '' && $normalizedPhone === '' && $cleanNid === '') {
            return null;
        }

        // 1. Match by National ID hash
        if ($cleanNid !== '' && \Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'national_id_hash')) {
            $byNid = static::query()->where('national_id_hash', static::hashNationalId($cleanNid))->first();
            if ($byNid) {
                return $byNid;
            }
        }

        // 2. Match by Phone hash
        if ($normalizedPhone !== '') {
            $byPhone = static::query()->where('phone_hash', static::hashPhone($normalizedPhone))->first();
            if ($byPhone) {
                return $byPhone;
            }
        }

        // 3. Auto-register in beneficiary_pool so every campaign recipient is tracked in the platform
        $govId = $governorateId ?: (int) (Governorate::query()->orderBy('sort_order')->value('id') ?? 1);
        $data = [
            'code' => 'BEN-' . strtoupper(\Illuminate\Support\Str::random(6)),
            'governorate_id' => $govId,
            'full_name_encrypted' => $cleanName !== '' ? $cleanName : 'مستفيد حملة',
            'phone_encrypted' => $normalizedPhone !== '' ? $normalizedPhone : null,
            'phone_hash' => $normalizedPhone !== '' ? static::hashPhone($normalizedPhone) : static::hashPhone('anon-' . \Illuminate\Support\Str::random(10)),
            'address_encrypted' => $address && trim($address) !== '' ? trim($address) : null,
            'family_size' => 5,
            'is_verified' => true,
            'is_active' => true,
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'benefits_count')) {
            $data['benefits_count'] = 0;
        }
        if ($cleanNid !== '' && \Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'national_id_encrypted')) {
            $data['national_id_encrypted'] = $cleanNid;
            if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'national_id_hash')) {
                $data['national_id_hash'] = static::hashNationalId($cleanNid);
            }
        }

        return static::create($data);
    }

    /**
     * Fairness-based eligibility ordered by fewest benefits_count first (no cooldown blocking).
     */
    public function scopeEligibleForGovernorate(Builder $query, int $governorateId): Builder
    {
        return $query
            ->where('governorate_id', $governorateId)
            ->where('is_verified', true)
            ->where('is_active', true)
            ->orderBy('benefits_count', 'asc')
            ->orderByDesc('priority_score')
            ->orderByRaw('last_served_at IS NOT NULL, last_served_at ASC');
    }

    public function isInCooldown(): bool
    {
        return false;
    }

    public static function hashPhone(string $normalizedPhone): string
    {
        return hash_hmac('sha256', $normalizedPhone, (string) config('app.key'));
    }

    public static function hashNationalId(string $nationalId): string
    {
        $digits = preg_replace('/\D+/', '', trim($nationalId));
        return hash_hmac('sha256', $digits, (string) config('app.key'));
    }

    public static function existsByNationalId(string $nationalId, ?int $ignoreId = null): bool
    {
        $digits = preg_replace('/\D+/', '', trim($nationalId));
        if ($digits === '') {
            return false;
        }

        $hash = static::hashNationalId($digits);
        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'national_id_hash')) {
            $q = static::query()->where('national_id_hash', $hash);
            if ($ignoreId) {
                $q->where('id', '!=', $ignoreId);
            }
            if ($q->exists()) {
                return true;
            }
        }

        // Fallback check for older records created before national_id_hash existed
        return static::query()
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->whereNotNull('national_id_encrypted')
            ->get(['id', 'national_id_encrypted'])
            ->contains(fn (self $b) => preg_replace('/\D+/', '', (string) $b->national_id_encrypted) === $digits);
    }
}
