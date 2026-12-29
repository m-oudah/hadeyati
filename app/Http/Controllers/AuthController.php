<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'phone' => 'nullable|string|max:32',
            'password' => 'required|string|min:8|confirmed',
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

        ActivityLog::record(
            'auth',
            'auth.registered',
            "تسجيل حساب زبون جديد: {$user->name} ({$user->email})",
            "New customer registered: {$user->name} ({$user->email})",
            $user
        );

        return redirect()->route('customer.dashboard')->with('status', app()->getLocale() === 'ar'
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

        ActivityLog::record(
            'auth',
            'auth.login',
            "تسجيل دخول المستخدم: {$user->name} ({$user->role})",
            "User signed in: {$user->name} ({$user->role})",
            $user
        );

        return match ($user->role) {
            User::ROLE_ADMIN => redirect()->route('admin.dashboard'),
            User::ROLE_ORGANIZATION => redirect()->route('organization.dashboard'),
            User::ROLE_DISTRIBUTOR => redirect()->route('distributor.portal'),
            User::ROLE_CUSTOMER => redirect()->route('customer.dashboard'),
            default => redirect()->route('home'),
        };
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
