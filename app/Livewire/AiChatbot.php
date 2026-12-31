<?php

namespace App\Livewire;

use App\Services\SanadAiAssistantService;
use Livewire\Attributes\On;
use Livewire\Component;

class AiChatbot extends Component
{
    public bool $isOpen = false;
    public string $input = '';
    public array $messages = [];

    public function mount(): void
    {
        $isAr = app()->getLocale() === 'ar';
        $this->messages = [
            [
                'role' => 'assistant',
                'text' => $isAr
                    ? 'السلام عليكم! أنا مساعد هديتي الذكي 🎁 اسألني عن السلال والأسعار، تتبع طلبك (أو أرسل رقم الطلب مباشرة)، ميزة «لا أعرف عائلة معينة»، طرق الدفع، الإلغاء والرصيد، أو حملات المؤسسات والموزعين.'
                    : 'Hello! I am the Hadeyati AI Assistant 🎁 Ask me about baskets & prices, tracking an order (or paste your order #), Blind Pool, payments, cancellations & wallet balance, or organization campaigns.',
                'time' => now()->format('H:i'),
            ],
        ];
    }

    public function toggle(): void
    {
        $this->isOpen = !$this->isOpen;
        if ($this->isOpen) {
            $this->dispatch('chatbot-scroll-bottom');
        }
    }

    #[On('open-ai-chatbot')]
    public function openChatbot(): void
    {
        $this->isOpen = true;
        $this->dispatch('chatbot-scroll-bottom');
    }

    public function askQuick(string $prompt, SanadAiAssistantService $assistant): void
    {
        $this->input = $prompt;
        $this->sendMessage($assistant);
    }

    public function sendMessage(SanadAiAssistantService $assistant): void
    {
        $text = trim($this->input);
        if ($text === '') {
            return;
        }

        $this->messages[] = [
            'role' => 'user',
            'text' => $text,
            'time' => now()->format('H:i'),
        ];

        $this->input = '';

        $reply = $assistant->reply($text, app()->getLocale(), session('currency', 'ILS'));

        $this->messages[] = [
            'role' => 'assistant',
            'text' => $reply,
            'time' => now()->format('H:i'),
        ];

        $this->dispatch('chatbot-scroll-bottom');
    }

    /**
     * Safely escape message text and convert known Hadeyati page routes, email,
     * and WhatsApp support number into clickable styled links.
     */
    public function formatMessageHtml(string $text): string
    {
        $isAr = app()->getLocale() === 'ar';
        $safe = e($text);

        $routeLinks = [
            '/for-organizations' => [route('services.organizations'), $isAr ? 'بوابة المؤسسات ↗' : 'For Organizations ↗'],
            '/for-distributors'  => [route('services.distributors'),  $isAr ? 'بوابة الموزعين ↗' : 'For Distributors ↗'],
            '/forgot-password'   => [route('password.request'),       $isAr ? 'استعادة كلمة المرور ↗' : 'Reset Password ↗'],
            '/my-gifts/orders'   => [route('customer.orders'),        $isAr ? 'طلباتي ↗' : 'My Orders ↗'],
            '/my-cart'           => [route('cart.index'),             $isAr ? 'سلة المشتريات ↗' : 'Shopping Cart ↗'],
            '/contact'           => [route('contact'),                $isAr ? 'صفحة تواصل معنا ↗' : 'Contact Us ↗'],
            '/register'          => [route('register'),               $isAr ? 'إنشاء حساب ↗' : 'Create Account ↗'],
            '/login'             => [route('login'),                  $isAr ? 'تسجيل الدخول ↗' : 'Sign In ↗'],
            '/track'             => [route('orders.track'),           $isAr ? 'صفحة تتبع الطلب ↗' : 'Track Order ↗'],
            '/gifts'             => [route('gifts.index'),            $isAr ? 'تصفح الهدايا والسلال ↗' : 'Browse Gifts ↗'],
        ];

        $linkClass = 'inline-flex items-center px-2 py-0.5 mx-0.5 rounded-lg bg-sanad-primaryLight text-sanad-primary hover:bg-sanad-primary hover:text-white font-extrabold underline-offset-2 transition';

        foreach ($routeLinks as $path => [$url, $label]) {
            $anchor = '<a href="' . e($url) . '" class="' . $linkClass . '">' . e($label) . '</a>';
            $quoted = preg_quote($path, '/');
            $safe = preg_replace('/\(' . $quoted . '\)|(?<![A-Za-z0-9_\/])' . $quoted . '(?![A-Za-z0-9_\/\-])/', $anchor, $safe);
        }

        // Clickable email
        $safe = str_replace(
            'info@hadeyati.com',
            '<a href="mailto:info@hadeyati.com" class="font-extrabold text-sanad-primary underline hover:text-sanad-gold ltr-num">info@hadeyati.com</a>',
            $safe
        );

        // Clickable WhatsApp support number
        $safe = str_replace(
            '+970 599 000 001',
            '<a href="https://wa.me/970599000001" target="_blank" rel="noopener noreferrer" class="font-extrabold text-sanad-emerald underline hover:text-sanad-primary ltr-num">+970 599 000 001</a>',
            $safe
        );

        return $safe;
    }

    public function render()
    {
        return view('livewire.ai-chatbot');
    }
}
