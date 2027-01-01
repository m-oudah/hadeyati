<?php

namespace App\Livewire;

use App\Mail\ContactTicketConfirmationMail;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class ContactPage extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $inquiryType = 'individual';
    public string $orderNumber = '';
    public string $subject = '';
    public string $message = '';
    public string $recaptchaToken = '';

    public ?string $submittedTicket = null;
    public bool $confirmationEmailed = false;

    public function mount(): void
    {
        if (auth()->check()) {
            $this->name = auth()->user()->name;
            $this->email = auth()->user()->email;
            $this->phone = (string) (auth()->user()->phone ?? '');
        }
    }

    public function submit(): void
    {
        $rules = [
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150',
            'phone' => 'nullable|string|max:32',
            'inquiryType' => 'required|in:individual,organization,order_support,partnership,other',
            'orderNumber' => 'nullable|string|max:32',
            'subject' => 'required|string|max:180',
            'message' => 'required|string|min:10|max:2000',
        ];

        if (!app()->runningUnitTests()) {
            $rules['recaptchaToken'] = 'required|string';
        }

        $isAr = app()->getLocale() === 'ar';

        $this->validate($rules, $isAr ? [
            'name.required' => 'يرجى إدخال الاسم الكامل.',
            'name.max' => 'الاسم الكامل طويل جداً.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'phone.max' => 'رقم الجوال طويل جداً.',
            'inquiryType.required' => 'يرجى اختيار نوع الاستفسار.',
            'inquiryType.in' => 'نوع الاستفسار المختار غير صالح.',
            'subject.required' => 'يرجى إدخال موضوع الرسالة.',
            'subject.max' => 'موضوع الرسالة طويل جداً.',
            'message.required' => 'يرجى كتابة نص الرسالة.',
            'message.min' => 'نص الرسالة يجب أن يحتوي على 10 أحرف على الأقل.',
            'message.max' => 'نص الرسالة يجب ألا يتجاوز 2000 حرف.',
            'recaptchaToken.required' => 'يرجى إتمام التحقق الأمني (أنا لست برنامج روبوت) قبل الإرسال.',
        ] : [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'subject.required' => 'Please enter a message subject.',
            'message.required' => 'Please write your message.',
            'message.min' => 'Your message must be at least 10 characters long.',
            'recaptchaToken.required' => 'Please complete the Google reCAPTCHA verification before sending.',
        ]);

        if (!app()->runningUnitTests()) {
            $verified = false;
            try {
                $response = Http::asForm()->timeout(8)->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => config('services.recaptcha.secret_key'),
                    'response' => $this->recaptchaToken,
                    'remoteip' => request()->ip(),
                ]);
                $verified = (bool) data_get($response->json(), 'success', false);
            } catch (\Throwable $e) {
                $verified = false;
            }

            if (!$verified) {
                $this->recaptchaToken = '';
                $this->dispatch('reset-recaptcha');
                $this->addError('recaptchaToken', app()->getLocale() === 'ar'
                    ? 'فشل التحقق من Google reCAPTCHA، يرجى المحاولة مرة أخرى.'
                    : 'Google reCAPTCHA verification failed. Please try again.');
                return;
            }
        }

        $ticket = ContactMessage::create([
            'ticket_number' => ContactMessage::generateTicketNumber(),
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone ?: null,
            'inquiry_type' => $this->inquiryType,
            'order_number' => $this->orderNumber ?: null,
            'subject' => $this->subject,
            'message' => $this->message,
            'status' => 'new',
        ]);

        $this->confirmationEmailed = false;
        try {
            Mail::to($ticket->email)->send(new ContactTicketConfirmationMail($ticket));
            $this->confirmationEmailed = true;
        } catch (\Throwable) {
            // Do not interrupt user confirmation if SMTP server is unavailable
        }

        $this->submittedTicket = $ticket->ticket_number;
        $this->reset(['subject', 'message', 'orderNumber', 'recaptchaToken']);
        $this->dispatch('reset-recaptcha');
    }

    public function render()
    {
        return view('livewire.contact-page', [
            'recaptchaSiteKey' => config('services.recaptcha.site_key'),
        ]);
    }
}
