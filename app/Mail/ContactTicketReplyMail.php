<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactTicketReplyMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ContactMessage $ticket,
        public string $replyMessage,
        public ?string $adminName = null
    ) {
    }

    public function envelope(): Envelope
    {
        $isAr = app()->getLocale() === 'ar';
        $subject = $isAr
            ? "رد منصة هديتي على تذكرتك رقم {$this->ticket->ticket_number} — {$this->ticket->subject}"
            : "Reply from Hadeyati — Ticket #{$this->ticket->ticket_number}: {$this->ticket->subject}";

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

        return new Content(
            view: 'emails.contact-ticket-reply',
            with: [
                'ticket' => $this->ticket,
                'replyMessage' => $this->replyMessage,
                'adminName' => $this->adminName ?: ($isAr ? 'فريق دعم منصة هديتي' : 'Hadeyati Support Team'),
                'inquiryTypeLabel' => $inquiryLabels[$this->ticket->inquiry_type] ?? $this->ticket->inquiry_type,
                'isAr' => $isAr,
            ],
        );
    }
}
