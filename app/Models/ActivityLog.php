<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'actor_name',
        'actor_role',
        'category',
        'action',
        'description_ar',
        'description_en',
        'subject_type',
        'subject_id',
        'meta_json',
        'ip_address',
        'created_at',
    ];

    protected $casts = [
        'meta_json' => 'array',
        'created_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function localizedDescription(): string
    {
        if (app()->getLocale() === 'en' && $this->description_en) {
            return $this->description_en;
        }
        return $this->description_ar;
    }

    /**
     * Safely record a platform activity event without ever disrupting business flow.
     */
    public static function record(
        string $category,
        string $action,
        string $descriptionAr,
        ?string $descriptionEn = null,
        ?Model $subject = null,
        array $meta = []
    ): ?self {
        try {
            if (!Schema::hasTable('activity_logs')) {
                return null;
            }

            $user = auth()->user();

            return self::create([
                'user_id' => $user?->id,
                'actor_name' => $user?->name ?? ($meta['actor_name'] ?? 'زائر / ضيف'),
                'actor_role' => $user?->role ?? ($meta['actor_role'] ?? 'guest'),
                'category' => $category,
                'action' => $action,
                'description_ar' => $descriptionAr,
                'description_en' => $descriptionEn,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'meta_json' => empty($meta) ? null : $meta,
                'ip_address' => request()?->ip(),
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            return null;
        }
    }
}
