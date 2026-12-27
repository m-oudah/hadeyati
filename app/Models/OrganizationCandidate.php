<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrganizationCandidate extends Model
{
    protected $fillable = [
        'organization_id',
        'governorate_id',
        'city_id',
        'full_name_encrypted',
        'national_id_encrypted',
        'national_id_hash',
        'phone_encrypted',
        'phone_hash',
        'address_encrypted',
        'family_size',
        'priority',
        'proposed_item_id',
        'vulnerability_note',
        'status',
        'reviewed_at',
    ];

    protected $hidden = [
        'full_name_encrypted',
        'national_id_encrypted',
        'national_id_hash',
        'phone_encrypted',
        'address_encrypted',
        'phone_hash',
    ];

    protected $casts = [
        'full_name_encrypted' => 'encrypted',
        'national_id_encrypted' => 'encrypted',
        'phone_encrypted' => 'encrypted',
        'address_encrypted' => 'encrypted',
        'family_size' => 'integer',
        'reviewed_at' => 'datetime',
    ];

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

    public function proposedItem(): BelongsTo
    {
        return $this->belongsTo(Item::class, 'proposed_item_id');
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

    public static function existsForOrganizationByNationalId(int $organizationId, string $nationalId): bool
    {
        $digits = preg_replace('/\D+/', '', trim($nationalId));
        if ($digits === '') {
            return false;
        }
        $hash = static::hashNationalId($digits);
        if (\Illuminate\Support\Facades\Schema::hasColumn('organization_candidates', 'national_id_hash')) {
            if (static::query()->where('organization_id', $organizationId)->where('national_id_hash', $hash)->exists()) {
                return true;
            }
        }
        return false;
    }
}
