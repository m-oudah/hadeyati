@php $isAr = app()->getLocale() === 'ar'; @endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isAr ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-hadeyati.png') }}?v=4">
    <title>{{ $isAr ? 'استعادة كلمة المرور — هديتي' : 'Forgot Password — Hadeyati' }}</title>

    @if(file_exists(public_path('vendor/fonts/cairo.css')))
        <link rel="stylesheet" href="{{ asset('vendor/fonts/cairo.css') }}">
    @else
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @endif

    @if(file_exists(public_path('vendor/tailwindcss.min.js')))
        <script src="{{ asset('vendor/tailwindcss.min.js') }}"></script>
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sanad: {
                            surface: '#F8FAFC',
                            border: '#E2E8F0',
                            primary: '#0F6A5F',
                            primaryDark: '#0A4D45',
                            primaryLight: '#E6F4F1',
                            slate: '#1E293B',
                            gold: '#EA7226',
                            goldDark: '#C95B16',
                            goldLight: '#FFF4EC',
                        }
                    },
                    fontFamily: { sans: ['Cairo', 'sans-serif'] }
                }
            }
        }
    </script>
    <style>
        *, *::before, *::after { font-family: 'Cairo', sans-serif; }
    </style>
</head>
<body class="h-screen w-screen overflow-hidden bg-white text-sanad-slate antialiased">
    <div class="h-full w-full grid grid-cols-1 lg:grid-cols-12">
        <!-- Brand Visual Side -->
        <div class="hidden lg:flex lg:col-span-6 relative bg-[#083D37] text-white flex-col justify-between p-10 overflow-hidden">
            <img src="{{ asset('images/hero-gifting.jpg') }}?v=7" alt=""
                 class="absolute inset-0 w-full h-full object-cover object-center pointer-events-none">
            <div aria-hidden="true" class="pointer-events-none absolute inset-0 bg-gradient-to-b from-[#083D37]/80 via-[#083D37]/30 to-[#083D37]/90"></div>
            <div class="relative z-10"><x-brand-logo variant="dark" /></div>
            <div class="relative z-10 space-y-3 max-w-md">
                <h2 class="text-3xl font-black leading-snug">
                    {{ $isAr ? 'استعادة الوصول الآمن إلى حسابك' : 'Secure Account Recovery' }}
                </h2>
                <p class="text-sm text-white/80 leading-relaxed font-medium">
                    {{ $isAr ? 'أدخل بريدك الإلكتروني المسجّل وسنرسل لك رابطاً آمناً لإعادة تعيين كلمة المرور خلال لحظات.' : 'Enter your registered email and we will send you a secure password reset link.' }}
                </p>
            </div>
            <div class="relative z-10 text-xs text-white/80 font-bold">
                <span class="px-3 py-1 rounded-full bg-white/10 border border-white/15">{{ $isAr ? 'تسجيل دخول آمن' : 'Secure Sign In' }}</span>
            </div>
        </div>

        <!-- Form Side -->
        <div class="lg:col-span-6 h-full flex flex-col justify-between p-6 sm:p-10 bg-sanad-surface overflow-y-auto">
            <div class="flex items-center justify-between text-xs font-bold">
                <a href="{{ route('login') }}" class="text-sanad-primary hover:text-sanad-gold transition flex items-center gap-1.5">
                    <span>{{ $isAr ? '→' : '←' }}</span>
                    <span>{{ $isAr ? 'العودة لتسجيل الدخول' : 'Back to Sign In' }}</span>
                </a>
                <a href="{{ route('home') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'الرئيسية' : 'Home' }}
                </a>
            </div>

            <div class="w-full max-w-md mx-auto bg-white rounded-3xl border border-sanad-border p-7 shadow-xl shadow-sanad-primary/5 space-y-5 my-auto">
                <div class="text-center">
                    <h1 class="text-2xl font-black text-sanad-primary">
                        {{ $isAr ? 'نسيت كلمة المرور؟' : 'Forgot Password?' }}
                    </h1>
                    <p class="text-xs text-slate-500 mt-1 font-semibold">
                        {{ $isAr ? 'أدخل بريدك الإلكتروني لاستلام رابط إعادة تعيين كلمة المرور' : 'Enter your email to receive a password reset link' }}
                    </p>
                </div>

                @if(session('status'))
                    <div class="rounded-xl bg-sanad-primaryLight border border-sanad-primary/30 text-sanad-primary px-4 py-3 text-xs font-bold">
                        ✓ {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">{{ $isAr ? 'البريد الإلكتروني' : 'Email Address' }}</label>
                        <input type="email" name="email" value="{{ old('email') }}" required dir="ltr" autofocus
                               class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:border-sanad-primary focus:ring-2 focus:ring-sanad-primary/15 transition">
                        @error('email') <span class="text-xs text-red-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit"
                            class="w-full py-3 rounded-xl bg-sanad-gold hover:bg-sanad-goldDark text-white font-extrabold text-sm shadow-md transition">
                        {{ $isAr ? 'إرسال رابط إعادة التعيين' : 'Send Password Reset Link' }}
                    </button>
                </form>
            </div>

            <div class="text-center text-[11px] text-slate-400 font-semibold">
                &copy; {{ date('Y') }} Hadeyati
            </div>
        </div>
    </div>
</body>
</html>
