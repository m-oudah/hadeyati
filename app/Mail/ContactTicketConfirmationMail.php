<?php

namespace App\Mail;

use App\Models\ContactMessage;
use App\Models\Order;
use App\Services\CurrencyService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactTicketConfirmationMail extends Mailable
{
    use Queueable, SerializesModels;

    public ?Order $relatedOrder = null;

    public function __construct(public ContactMessage $ticket)
    {
        $cleanOrderNo = ltrim(trim((string) ($ticket->order_number ?? '')), '#');
        if ($cleanOrderNo !== '') {
            $this->relatedOrder = Order::query()
                ->with(['governorate', 'items', 'packaging'])
                ->where('order_number', $cleanOrderNo)
                ->first();
        }
    }

    public function envelope(): Envelope
    {
        $isAr = app()->getLocale() === 'ar';
        $subject = $isAr
            ? "تم استلام رسالتك بنجاح — تذكرة رقم {$this->ticket->ticket_number} | منصة هديتي"
            : "Message Received — Ticket #{$this->ticket->ticket_number} | Hadeyati";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        $isAr = app()->getLocale() === 'ar';
        $inquiryLabels = [
            'individual' => $isAr ? 'إهداء أفراد' : 'Individual Gifting',
            'organization' => $isAr ? 'مؤسسات وكميات' : 'Organizations & Bulk',
            'order_support' => $isAr ? 'متابعة طلب' : 'Order Support',
            'partnership' => $isAr ? 'شراكة وتعاون' : 'Partnership',
            'other' => $isAr ? 'استفسار عام' : 'General Inquiry',
        ];

        $orderSummary = null;
        if ($this->relatedOrder) {
            $ord = $this->relatedOrder;
            $statusLabel = match (true) {
                $ord->delivery_status === 'cancelled' => $isAr ? 'ملغي' : 'Cancelled',
                in_array($ord->delivery_status, ['delivered_otp', 'delivered_exception'], true) => $isAr ? 'تم التسليم للمستفيد بنجاح' : 'Delivered Successfully',
                $ord->delivery_status === 'out_for_delivery' => $isAr ? 'لدى الموزع المعتمد / جاهز للاستلام' : 'With Accredited Distributor',
                $ord->delivery_status === 'assigned' => $isAr ? 'تم التجهيز والتغليف' : 'Prepared & Packaged',
                $ord->payment_status === 'paid' => $isAr ? 'مدفوع — قيد التجهيز' : 'Paid — Preparing',
                default => $isAr ? 'بانتظار تأكيد الدفع' : 'Pending Payment',
            };

            $orderSummary = [
                'order_number' => $ord->order_number,
                'status_label' => $statusLabel,
                'created_at' => $ord->created_at?->format('Y-m-d H:i'),
                'governorate' => $ord->governorate?->localized('name') ?? '—',
                'packaging' => $ord->packaging
                    ? ($isAr ? $ord->packaging->packaging_name_ar_snapshot : $ord->packaging->packaging_name_en_snapshot)
                    : ($isAr ? 'تغليف إهداء كريم' : 'Dignified Gift Wrap'),
                'total_nis' => number_format(round((float) $ord->total_usd * CurrencyService::ILS_RATE, 2), 2),
                'items' => $ord->items->map(fn ($oi) => [
                    'name' => $oi->localizedSnapshotName(),
                    'quantity' => (int) $oi->quantity,
                ])->all(),
                'track_url' => route('orders.track', ['order' => $ord->order_number]),
            ];
        }

        return new Content(
            view: 'emails.contact-ticket-confirmation',
            with: [
                'ticket' => $this->ticket,
                'inquiryTypeLabel' => $inquiryLabels[$this->ticket->inquiry_type] ?? $this->ticket->inquiry_type,
                'orderSummary' => $orderSummary,
                'isAr' => $isAr,
            ],
        );
    }
}
