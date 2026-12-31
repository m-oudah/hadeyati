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

        return min(100, (int) round((($this->delivered_count + $this->exception_count) / $this->total_recipients) * 100));
    }

    /**
     * Authoritatively recalculate delivered_count from child orders and transition
     * status to 'completed' when all recipients have been served.
     */
    public function recalculateProgress(): void
    {
        if ($this->status === 'draft') {
            return;
        }

        $delivered = Order::query()
            ->where('organization_batch_id', $this->id)
            ->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])
            ->count();

        $activeTotal = Order::query()
            ->where('organization_batch_id', $this->id)
            ->where('delivery_status', '!=', 'cancelled')
            ->count();

        $targetTotal = $activeTotal > 0 ? $activeTotal : (int) $this->total_recipients;
        $newStatus = ($targetTotal > 0 && $delivered >= $targetTotal)
            ? 'completed'
            : ($this->payment_status === 'paid' ? 'in_progress' : $this->status);

        $this->update([
            'total_recipients' => $targetTotal,
            'delivered_count' => $delivered,
            'status' => $newStatus,
        ]);
    }

    /**
     * Confirm payment (Admin-only), mark all child orders paid & out_for_delivery,
     * increment item counters, issue fresh 6-digit OTPs, and dispatch SMS (if enabled)
     * at the exact moment the campaign becomes visible to the assigned distributor.
     *
     * @return int Number of SMS notifications dispatched.
     */
    public function activateAfterPayment(
        \App\Services\OrdersCounterService $ordersCounterService,
        \App\Services\SmsService $smsService
    ): int {
        if ($this->status === 'draft' || $this->payment_status === 'paid') {
            return 0;
        }

        $smsConfig = is_array($this->draft_state_json) && isset($this->draft_state_json['sms_config'])
            ? (array) $this->draft_state_json['sms_config']
            : [];

        $shouldSendSms = (bool) ($smsConfig['send_sms'] ?? false);
        $customTemplate = trim((string) ($smsConfig['sms_message'] ?? ''));

        $this->loadMissing(['organization', 'orders.governorate', 'orders.distributor.governorate']);
        $orgName = trim((string) ($this->organization?->organization_name ?: ($this->organization?->name ?? 'المؤسسة')));

        $smsQueue = [];

        \Illuminate\Support\Facades\DB::transaction(function () use ($ordersCounterService, $shouldSendSms, $customTemplate, $orgName, &$smsQueue) {
            $this->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'status' => 'in_progress',
            ]);

            $orders = $this->orders()->where('delivery_status', '!=', 'cancelled')->get();

            foreach ($orders as $order) {
                $paidOrder = $ordersCounterService->markOrderPaidAndIncrementCounters(
                    $order,
                    'organization_wire',
                    $this->batch_code
                );

                if (!in_array($paidOrder->delivery_status, ['delivered_otp', 'delivered_exception'], true)) {
                    $paidOrder->update(['delivery_status' => 'out_for_delivery']);
                }

                // Always issue a fresh 6-digit OTP upon payment confirmation so the distributor can verify handover
                $rawOtp = (string) random_int(100000, 999999);
                OrderVerification::query()->updateOrCreate(
                    ['order_id' => $paidOrder->id],
                    [
                        'otp_hash' => \Illuminate\Support\Facades\Hash::make($rawOtp),
                        'otp_sent_at' => now(),
                        'otp_expires_at' => now()->addHours(72),
                        'attempts_count' => 0,
                        'locked_until' => null,
                        'verification_method' => 'pending',
                    ]
                );

                $phone = $paidOrder->resolveRecipientPhoneForSms();
                if ($shouldSendSms && $phone) {
                    $distModel = $paidOrder->distributor;
                    $distName = $distModel
                        ? trim((string) ($distModel->organization_name ?: $distModel->name))
                        : 'الموزع المعتمد';
                    $distAddress = $distModel?->governorate?->name_ar
                        ?: ($paidOrder->governorate?->name_ar ?? 'غزة');

                    $template = $customTemplate !== ''
                        ? $customTemplate
                        : "توجه لاستلام طرد إغاثي مقدم من [اسم المؤسسة] من [اسم الموزع] - [عنوان الموزع] ، كود الاستلام [كود الاستلام] - مع تحيات منصة هديتي.";

                    $msgBody = str_replace(
                        ['[اسم المؤسسة]', '[اسم الموزع]', '[عنوان الموزع]', '[كود الاستلام]'],
                        [$orgName, $distName, $distAddress, $rawOtp],
                        $template
                    );

                    $smsQueue[] = ['phone' => $phone, 'body' => $msgBody];
                }
            }
        });

        $smsSent = 0;
        foreach ($smsQueue as $entry) {
            try {
                $smsService->send($entry['phone'], $entry['body']);
                $smsSent++;
            } catch (\Throwable) {
                // Do not fail payment activation if SMS gateway is offline
            }
        }

        return $smsSent;
    }
}
