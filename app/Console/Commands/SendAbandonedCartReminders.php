<?php

namespace App\Console\Commands;

use App\Mail\AbandonedCartReminderMail;
use App\Models\CartItem;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class SendAbandonedCartReminders extends Command
{
    protected $signature = 'hadeyati:send-cart-reminders {--hours=2 : Minimum hours since item was left unpaid}';
    protected $description = 'Send remarketing reminder emails to logged-in customers with unpaid cart items';

    public function handle(): int
    {
        if (!Schema::hasTable('cart_items')) {
            $this->warn('cart_items table does not exist yet.');
            return self::SUCCESS;
        }

        $hours = max(0, (int) $this->option('hours'));
        $cutoff = now()->subHours($hours);

        $items = CartItem::query()
            ->with(['user', 'item'])
            ->where('status', CartItem::STATUS_UNPAID)
            ->where('updated_at', '<=', $cutoff)
            ->where('reminder_count', '<', 3)
            ->where(function ($q) {
                $q->whereNull('reminder_sent_at')
                    ->orWhere('reminder_sent_at', '<=', now()->subHours(24));
            })
            ->get();

        $sent = 0;
        foreach ($items as $cartItem) {
            $email = trim((string) ($cartItem->customer_email ?: $cartItem->user?->email));
            if ($email === '' || !$cartItem->item) {
                continue;
            }

            Mail::to($email)->send(new AbandonedCartReminderMail($cartItem));
            $cartItem->update([
                'reminder_sent_at' => now(),
                'reminder_count' => ((int) $cartItem->reminder_count) + 1,
            ]);
            $sent++;
        }

        $this->info("Sent {$sent} abandoned cart reminder email(s).");
        return self::SUCCESS;
    }
}
