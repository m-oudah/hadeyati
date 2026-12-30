<?php

namespace App\Mail;

use App\Models\CartItem;
use App\Services\CurrencyService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AbandonedCartReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public CartItem $cartItem)
    {
    }

    public function envelope(): Envelope
    {
        $itemName = $this->cartItem->item?->name_ar ?? 'سلة الإهداء الكريم';

        return new Envelope(
            subject: "أكمل صدقتك الخفية وأدخل السرور على أسرة في غزة ({$itemName}) — هديتي",
        );
    }

    public function content(): Content
    {
        $nisRate = max(0.01, (float) app(CurrencyService::class)->getRate('ILS')->rate_from_usd);
        $subtotalNis = round((float) $this->cartItem->subtotal_usd * $nisRate, 2);

        return new Content(
            view: 'emails.abandoned-cart-reminder',
            with: [
                'cartItem' => $this->cartItem,
                'subtotalNis' => $subtotalNis,
                'resumeUrl' => $this->cartItem->item
                    ? route('gift.checkout', ['item' => $this->cartItem->item->slug, 'cart_item' => $this->cartItem->id])
                    : route('cart.index'),
            ],
        );
    }
}
