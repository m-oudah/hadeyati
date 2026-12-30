<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Services\CurrencyService;
use App\Services\SimpleXlsxService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class AdminIncompleteOrdersController extends Controller
{
    public function export(Request $request, SimpleXlsxService $xlsx, CurrencyService $currencyService): Response
    {
        abort_unless($request->user()?->hasPermission('admin.orders'), 403);

        $nisRate = max(0.01, (float) $currencyService->getRate('ILS')->rate_from_usd);

        $rows = [
            [
                'رقم السجل',
                'اسم الزبون',
                'البريد الإلكتروني',
                'رقم الجوال',
                'الصنف / السلة',
                'الكمية',
                'القيمة (شيكل ₪)',
                'الخطوة المتوقف عندها',
                'عدد رسائل التذكير',
                'آخر تذكير',
                'تاريخ الإضافة',
            ],
        ];

        if (Schema::hasTable('cart_items')) {
            $items = CartItem::query()
                ->with(['user', 'item'])
                ->where('status', CartItem::STATUS_UNPAID)
                ->latest('updated_at')
                ->get();

            foreach ($items as $cart) {
                $step = max(1, min(5, (int) ($cart->current_step ?? 1)));
                $stepLabel = match ($step) {
                    1 => '1: تخصيص السلة',
                    2 => '2: بيانات المستفيد',
                    3 => '3: عنوان التسليم',
                    4 => '4: طريقة التغليف',
                    5 => '5: الدفع والتأكيد',
                    default => "الخطوة {$step}",
                };

                $rows[] = [
                    (string) $cart->id,
                    (string) ($cart->user?->name ?? '—'),
                    (string) ($cart->customer_email ?: ($cart->user?->email ?? '—')),
                    (string) ($cart->user?->phone ?? '—'),
                    (string) ($cart->item?->name_ar ?? '—'),
                    (string) $cart->quantity,
                    number_format(round((float) $cart->subtotal_usd * $nisRate, 2), 2, '.', ''),
                    $stepLabel,
                    (string) ((int) $cart->reminder_count),
                    $cart->reminder_sent_at?->format('Y-m-d H:i') ?? 'لم يُرسل بعد',
                    $cart->updated_at?->format('Y-m-d H:i') ?? '—',
                ];
            }
        }

        $binary = $xlsx->generateXlsxBinary($rows, 'الطلبات غير المكتملة');
        $filename = 'hadeyati-incomplete-orders-' . now()->format('Y-m-d') . '.xlsx';

        return response($binary, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
