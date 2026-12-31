<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Governorate;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class UserProfile extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $organizationName = '';
    public ?int $governorateId = null;

    public string $currentPassword = '';
    public string $newPassword = '';
    public string $newPasswordConfirmation = '';

    public ?string $notice = null;
    public ?string $passwordNotice = null;

    public function mount(): void
    {
        /** @var User $user */
        $user = auth()->user();
        $this->name = (string) $user->name;
        $this->email = (string) $user->email;
        $this->phone = $user->phone ? SmsService::toLocalPalestinianMobile($user->phone) : '';
        $this->organizationName = (string) ($user->organization_name ?? '');
        $this->governorateId = $user->governorate_id;
    }

    public function saveProfile(): void
    {
        /** @var User $user */
        $user = auth()->user();

        $this->phone = trim($this->phone) !== '' ? substr(preg_replace('/\D+/', '', $this->phone), 0, 10) : '';

        $this->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'regex:' . SmsService::LOCAL_MOBILE_REGEX],
            'organizationName' => 'nullable|string|max:160',
            'governorateId' => 'nullable|exists:governorates,id',
        ], [
            'phone.regex' => SmsService::mobileValidationMessage(),
        ]);

        $user->update([
            'name' => trim($this->name),
            'email' => strtolower(trim($this->email)),
            'phone' => trim($this->phone) !== '' ? trim($this->phone) : null,
            'organization_name' => trim($this->organizationName) !== '' ? trim($this->organizationName) : null,
            'governorate_id' => $this->governorateId ?: null,
        ]);

        ActivityLog::record(
            'users',
            'profile.updated',
            "تحديث بيانات الملف الشخصي للمستخدم: {$user->name}",
            "Updated profile details for user: {$user->name}",
            $user
        );

        $this->notice = app()->getLocale() === 'ar'
            ? 'تم حفظ تعديلات الملف الشخصي بنجاح.'
            : 'Profile details updated successfully.';
    }

    public function updatePassword(): void
    {
        /** @var User $user */
        $user = auth()->user();

        $this->validate([
            'currentPassword' => 'required|string',
            'newPassword' => 'required|string|min:6|max:100|same:newPasswordConfirmation',
            'newPasswordConfirmation' => 'required|string|min:6|max:100',
        ]);

        if (!Hash::check($this->currentPassword, $user->password)) {
            $this->addError('currentPassword', app()->getLocale() === 'ar'
                ? 'كلمة المرور الحالية غير صحيحة.'
                : 'The current password is incorrect.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->newPassword),
        ]);

        ActivityLog::record(
            'auth',
            'profile.password_changed',
            "تغيير كلمة المرور للحساب: {$user->name}",
            "Password changed for account: {$user->name}",
            $user
        );

        $this->currentPassword = '';
        $this->newPassword = '';
        $this->newPasswordConfirmation = '';
        $this->passwordNotice = app()->getLocale() === 'ar'
            ? 'تم تحديث كلمة المرور بنجاح.'
            : 'Password updated successfully.';
    }

    public function render()
    {
        return view('livewire.user-profile', [
            'user' => auth()->user(),
            'governorates' => Governorate::query()->orderBy('sort_order')->get(),
        ]);
    }
}
