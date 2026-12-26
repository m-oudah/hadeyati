<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order->loadMissing([
            'items',
            'packaging',
            'governorate',
            'city',
            'pickupPoint',
            'beneficiary',
        ]);
    }

    public function envelope(): Envelope
    {
        $isAr = app()->getLocale() === 'ar';

        return new Envelope(
            subject: $isAr
                ? "وصل فاتورة إهداء كريم — {$this->order->order_number} | منصة هديتي"
                : "Dignified Gift Invoice Receipt — {$this->order->order_number} | Hadeyati",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'orders.invoice',
            with: [
                'order' => $this->order,
                'isDownload' => true,
            ],
        );
    }

    /**
     * Attach the exact HTML invoice receipt file so the donor can save or print it offline.
     *
     * @return array<int, Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(
                fn () => view('orders.invoice', [
                    'order' => $this->order,
                    'isDownload' => true,
                ])->render(),
                'hadeyati-invoice-' . $this->order->order_number . '.html'
            )->withMime('text/html'),
        ];
    }
}
