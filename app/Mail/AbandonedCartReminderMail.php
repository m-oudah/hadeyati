<?php

namespace App\Mail;

use App\Models\CartItem;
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
        $itemName = $this->cartItem->item?->name_ar ?? 'سلة الإهداء';

        return new Envelope(
            subject: "لا تنسَ إتمام إهدائك ({$itemName}) عبر منصة هديتي",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.abandoned-cart-reminder',
            with: [
                'cartItem' => $this->cartItem,
                'resumeUrl' => $this->cartItem->item
                    ? route('gift.checkout', ['item' => $this->cartItem->item->slug, 'cart_item' => $this->cartItem->id])
                    : route('cart.index'),
            ],
        );
    }
}
