<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request): RedirectResponse
    {
        $isAr = app()->getLocale() === 'ar';

        $request->validate([
            'email' => 'required|email',
        ], $isAr ? [
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
        ] : [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        try {
            $status = Password::sendResetLink($request->only('email'));
        } catch (\Throwable) {
            return back()->withErrors([
                'email' => $isAr
                    ? 'تعذر إرسال رابط إعادة التعيين حالياً، يرجى التحقق من إعدادات البريد الإلكتروني أو المحاولة لاحقاً.'
                    : 'Unable to send the reset link right now. Please try again later.',
            ])->onlyInput('email');
        }

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', $isAr
                ? 'تم إرسال رابط إعادة تعيين كلمة المرور إلى بريدك الإلكتروني بنجاح.'
                : 'We have emailed your password reset link.');
        }

        return back()->withErrors([
            'email' => $isAr
                ? 'لم يتم العثور على حساب مسجل بهذا البريد الإلكتروني.'
                : 'We could not find a user with that email address.',
        ])->onlyInput('email');
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $isAr = app()->getLocale() === 'ar';

        $request->validate([
            'token' => 'required|string',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], $isAr ? [
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'password.required' => 'يرجى إدخال كلمة المرور الجديدة.',
            'password.min' => 'كلمة المرور يجب أن تتكون من 8 أحرف على الأقل.',
            'password.confirmed' => 'كلمة المرور وتأكيد كلمة المرور غير متطابقتين.',
        ] : [
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password and confirmation do not match.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', $isAr
                ? 'تمت إعادة تعيين كلمة المرور بنجاح، يمكنك الآن تسجيل الدخول بكلمة المرور الجديدة.'
                : 'Your password has been reset. You can now sign in.');
        }

        return back()->withErrors([
            'email' => $isAr
                ? 'رابط إعادة تعيين كلمة المرور غير صالح أو منتهي الصلاحية.'
                : 'This password reset link is invalid or has expired.',
        ])->onlyInput('email');
    }

    public function register(Request $request): RedirectResponse
    {
        $isAr = app()->getLocale() === 'ar';

        if ($request->filled('phone')) {
            $request->merge(['phone' => preg_replace('/\D+/', '', (string) $request->input('phone'))]);
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => ['nullable', 'regex:' . \App\Services\SmsService::LOCAL_MOBILE_REGEX],
            'password' => 'required|string|min:8|confirmed',
            'accept_terms' => 'accepted',
        ], $isAr ? [
            'name.required' => 'يرجى إدخال الاسم الكامل.',
            'name.max' => 'الاسم الكامل يجب ألا يتجاوز 120 حرفاً.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح (مثال: name@example.com).',
            'email.max' => 'البريد الإلكتروني طويل جداً.',
            'email.unique' => 'هذا البريد الإلكتروني مسجّل مسبقاً، يمكنك تسجيل الدخول مباشرة.',
            'phone.regex' => \App\Services\SmsService::mobileValidationMessage(true),
            'password.required' => 'يرجى إدخال كلمة المرور.',
            'password.min' => 'كلمة المرور يجب أن تتكون من 8 أحرف على الأقل.',
            'password.confirmed' => 'كلمة المرور وتأكيد كلمة المرور غير متطابقتين.',
            'accept_terms.accepted' => 'يرجى الموافقة على شروط الاستخدام للمتابعة.',
        ] : [
            'name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered. You can sign in instead.',
            'phone.regex' => \App\Services\SmsService::mobileValidationMessage(false),
            'password.required' => 'Please enter a password.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Password and confirmation do not match.',
            'accept_terms.accepted' => 'Please accept the Terms of Use to continue.',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?: null,
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_CUSTOMER,
            'locale' => app()->getLocale(),
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $this->syncGuestCartToUser($user);

        ActivityLog::record(
            'auth',
            'auth.registered',
            "تسجيل حساب زبون جديد: {$user->name} ({$user->email})",
            "New customer registered: {$user->name} ({$user->email})",
            $user
        );

        return redirect()->route('customer.orders')->with('status', app()->getLocale() === 'ar'
            ? 'مرحباً بك! تم إنشاء حسابك بنجاح ويمكنك الآن تتبع جميع مشترياتك والمستفيدين.'
            : 'Welcome! Your account is ready to track all your purchases and recipients.');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $throttleKey = 'login:' . Str::lower(trim($credentials['email'])) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => app()->getLocale() === 'ar'
                    ? "تم تجاوز عدد محاولات تسجيل الدخول المسموحة. يرجى الانتظار {$seconds} ثانية."
                    : "Too many login attempts. Please wait {$seconds} seconds.",
            ])->onlyInput('email');
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);
            return back()->withErrors([
                'email' => app()->getLocale() === 'ar'
                    ? 'بيانات الدخول غير صحيحة.'
                    : 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();
        /** @var User $user */
        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => app()->getLocale() === 'ar'
                    ? 'تم إيقاف هذا الحساب من قِبل إدارة المنصة.'
                    : 'This account has been deactivated by the platform administrator.',
            ])->onlyInput('email');
        }

        $this->syncGuestCartToUser($user);

        ActivityLog::record(
            'auth',
            'auth.login',
            "تسجيل دخول المستخدم: {$user->name} ({$user->role})",
            "User signed in: {$user->name} ({$user->role})",
            $user
        );

        return match ($user->role) {
            User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_ORGANIZATION => redirect()->route('organization.batches'),
            User::ROLE_DISTRIBUTOR => redirect()->route('distributor.portal'),
            User::ROLE_CUSTOMER => redirect()->route('customer.orders'),
            default => redirect()->route('home'),
        };
    }

    protected function syncGuestCartToUser(User $user): void
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('cart_items')) {
            return;
        }

        $hasStep = \Illuminate\Support\Facades\Schema::hasColumn('cart_items', 'current_step');
        $hasState = \Illuminate\Support\Facades\Schema::hasColumn('cart_items', 'checkout_state_json');

        // 1. Merge guest Gift Bag items (from navbar / "أضف للهدية") into user's unified cart_items
        $guestBag = session()->pull(\App\Services\GiftBagService::SESSION_KEY, []);
        if (is_array($guestBag) && !empty($guestBag)) {
            $bagItems = \App\Models\Item::query()
                ->whereIn('id', array_map('intval', array_keys($guestBag)))
                ->where('is_active', true)
                ->get()
                ->keyBy('id');

            foreach ($guestBag as $itemId => $qty) {
                $item = $bagItems->get((int) $itemId);
                $addQty = max(1, (int) $qty);
                if (!$item) {
                    continue;
                }
                $unitUsd = round((float) $item->effectivePriceUsd(null), 2);
                $existing = CartItem::query()
                    ->where('user_id', $user->id)
                    ->where('item_id', $item->id)
                    ->where('status', CartItem::STATUS_UNPAID)
                    ->latest('updated_at')
                    ->first();

                if ($existing) {
                    $newQty = min(50, max(1, (int) $existing->quantity) + $addQty);
                    $effectiveUnit = ((float) $existing->unit_price_usd) > 0 ? (float) $existing->unit_price_usd : $unitUsd;
                    $existing->update([
                        'quantity' => $newQty,
                        'subtotal_usd' => round($effectiveUnit * $newQty, 2),
                    ]);
                } else {
                    $payload = [
                        'user_id' => $user->id,
                        'item_id' => $item->id,
                        'quantity' => min(50, $addQty),
                        'unit_price_usd' => $unitUsd,
                        'subtotal_usd' => round($unitUsd * min(50, $addQty), 2),
                        'status' => CartItem::STATUS_UNPAID,
                        'customer_email' => $user->email,
                    ];
                    if ($hasStep) {
                        $payload['current_step'] = 1;
                    }
                    CartItem::query()->create($payload);
                }
            }

            // Preserve any saved guest Gift Bag checkout progress onto the user's cart_items
            $bagProgress = session(\App\Services\GiftBagService::CHECKOUT_STATE_KEY);
            if (is_array($bagProgress) && !empty($bagProgress['state'])) {
                $progressUpdate = [];
                if ($hasStep) {
                    $progressUpdate['current_step'] = max(1, min(5, (int) ($bagProgress['current_step'] ?? 1)));
                }
                if ($hasState) {
                    $progressUpdate['checkout_state_json'] = array_merge(
                        is_array($bagProgress['state']) ? $bagProgress['state'] : [],
                        ['bagQuantity' => max(1, (int) ($bagProgress['quantity'] ?? 1))]
                    );
                }
                if (!empty($progressUpdate)) {
                    $rows = CartItem::query()
                        ->where('user_id', $user->id)
                        ->where('status', CartItem::STATUS_UNPAID)
                        ->get();
                    foreach ($rows as $row) {
                        $row->update($progressUpdate);
                    }
                }
            }
        }

        // 2. Merge guest checkout drafts (if any)
        $guestCart = session()->pull('guest_cart_items', []);
        if (empty($guestCart)) {
            return;
        }

        foreach ($guestCart as $draft) {
            if (empty($draft['item_id'])) {
                continue;
            }
            $payload = [
                'quantity' => max(1, (int) ($draft['quantity'] ?? 1)),
                'custom_components_json' => $draft['custom_components_json'] ?? null,
                'unit_price_usd' => (float) ($draft['unit_price_usd'] ?? 0),
                'subtotal_usd' => (float) ($draft['subtotal_usd'] ?? 0),
                'customer_email' => $user->email,
            ];
            if ($hasStep) {
                $payload['current_step'] = (int) ($draft['current_step'] ?? 1);
            }
            if ($hasState) {
                $payload['checkout_state_json'] = $draft['checkout_state_json'] ?? null;
            }

            CartItem::query()->updateOrCreate(
                [
                    'user_id' => $user->id,
                    'item_id' => (int) $draft['item_id'],
                    'status' => CartItem::STATUS_UNPAID,
                ],
                $payload
            );
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        if ($user = Auth::user()) {
            ActivityLog::record(
                'auth',
                'auth.logout',
                "تسجيل خروج المستخدم: {$user->name}",
                "User signed out: {$user->name}",
                $user
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
