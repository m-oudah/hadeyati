<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MerchantTransaction extends Model
{
    public const TYPE_CHARGE = 'charge';   // فاتورة / مستحق للتاجر
    public const TYPE_PAYMENT = 'payment'; // دفعة مالية مسدّدة للتاجر

    protected $fillable = [
        'merchant_account_id',
        'type',
        'amount_nis',
        'payment_method',
        'reference_no',
        'transaction_date',
        'description',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'amount_nis' => 'decimal:2',
        'transaction_date' => 'date',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(MerchantAccount::class, 'merchant_account_id');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public static function paymentMethodOptions(?bool $isAr = null): array
    {
        $isAr = $isAr ?? (app()->getLocale() === 'ar');
        return [
            'cash' => $isAr ? 'نقدي (كاش)' : 'Cash',
            'bank_transfer' => $isAr ? 'تحويل بنكي' : 'Bank Transfer',
            'jawwal_pay' => $isAr ? 'جوال بي (Jawwal Pay)' : 'Jawwal Pay',
            'check' => $isAr ? 'شيك بنكي' : 'Bank Check',
            'other' => $isAr ? 'طريقة أخرى' : 'Other',
        ];
    }

    public function paymentMethodLabel(?bool $isAr = null): string
    {
        if (!$this->payment_method) {
            return '—';
        }
        return self::paymentMethodOptions($isAr)[$this->payment_method] ?? $this->payment_method;
    }
}
