<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Governorate;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class AdminUserForm extends Component
{
    public ?int $userId = null;
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $passwordConfirmation = '';
    public string $role = User::ROLE_ADMIN;
    public string $phone = '';
    public string $organizationName = '';
    public ?int $governorateId = null;
    public bool $isActive = true;

    /** @var array<int, string> */
    public array $selectedPermissions = [];

    public function mount(?User $user = null): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.users'), 403);

        if ($user && $user->exists) {
            $this->userId = $user->id;
            $this->name = (string) $user->name;
            $this->email = (string) $user->email;
            $this->role = (string) $user->role;
            $this->phone = $user->phone ? SmsService::toLocalPalestinianMobile($user->phone) : '';
            $this->organizationName = (string) ($user->organization_name ?? '');
            $this->governorateId = $user->governorate_id;
            $this->isActive = (bool) $user->is_active;

            $catalogKeys = array_keys(User::permissionCatalogByRole()[$this->role] ?? []);
            if ($user->permissions === null) {
                $this->selectedPermissions = $catalogKeys;
            } else {
                $this->selectedPermissions = array_values(array_intersect($catalogKeys, $user->permissions));
            }
        } else {
            $this->role = User::ROLE_ADMIN;
            $this->selectedPermissions = array_keys(User::permissionCatalogByRole()[$this->role] ?? []);
        }
    }

    public function updatedRole(string $newRole): void
    {
        // When switching role, pre-select all default permissions for that role
        $this->selectedPermissions = array_keys(User::permissionCatalogByRole()[$newRole] ?? []);
    }

    public function selectAllPermissions(): void
    {
        $this->selectedPermissions = array_keys(User::permissionCatalogByRole()[$this->role] ?? []);
    }

    public function clearAllPermissions(): void
    {
        $this->selectedPermissions = [];
    }

    public function save()
    {
        $isEditing = $this->userId !== null;
        $isSelf = $isEditing && $this->userId === auth()->id();

        $this->phone = trim($this->phone) !== '' ? substr(preg_replace('/\D+/', '', $this->phone), 0, 10) : '';

        $rules = [
            'name' => 'required|string|max:120',
            'email' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($this->userId),
            ],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_ORGANIZATION, User::ROLE_DISTRIBUTOR, User::ROLE_CUSTOMER])],
            'phone' => ['nullable', 'regex:' . SmsService::LOCAL_MOBILE_REGEX],
            'organizationName' => 'nullable|string|max:160',
            'governorateId' => 'nullable|exists:governorates,id',
            'isActive' => 'boolean',
            'password' => $isEditing ? 'nullable|string|min:6|max:100|same:passwordConfirmation' : 'required|string|min:6|max:100|same:passwordConfirmation',
            'passwordConfirmation' => $isEditing ? 'nullable|string|min:6|max:100' : 'required|string|min:6|max:100',
        ];

        $this->validate($rules, [
            'name.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال الاسم الكامل.' : 'Full name is required.',
            'email.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال البريد الإلكتروني.' : 'Email is required.',
            'email.unique' => app()->getLocale() === 'ar' ? 'هذا البريد الإلكتروني مستخدم لحساب آخر.' : 'This email is already in use.',
            'phone.regex' => SmsService::mobileValidationMessage(),
            'password.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال كلمة المرور.' : 'Password is required.',
            'password.same' => app()->getLocale() === 'ar' ? 'كلمة المرور وتأكيدها غير متطابقتين.' : 'Password confirmation does not match.',
        ]);

        // Protect currently logged-in admin from locking themselves out
        if ($isSelf) {
            $this->role = User::ROLE_ADMIN;
            $this->isActive = true;
            if (!in_array('admin.users', $this->selectedPermissions, true)) {
                $this->selectedPermissions[] = 'admin.users';
            }
        }

        $allowedRoleKeys = array_keys(User::permissionCatalogByRole()[$this->role] ?? []);
        $cleanPermissions = array_values(array_intersect($allowedRoleKeys, $this->selectedPermissions));

        $payload = [
            'name' => trim($this->name),
            'email' => strtolower(trim($this->email)),
            'role' => $this->role,
            'phone' => trim($this->phone) !== '' ? trim($this->phone) : null,
            'organization_name' => trim($this->organizationName) !== '' ? trim($this->organizationName) : null,
            'governorate_id' => $this->governorateId ?: null,
            'is_active' => $this->isActive,
        ];

        if (Schema::hasColumn('users', 'permissions')) {
            $payload['permissions'] = $cleanPermissions;
        }

        if (trim($this->password) !== '') {
            $payload['password'] = Hash::make($this->password);
        }

        if ($isEditing) {
            $user = User::query()->findOrFail($this->userId);
            $user->update($payload);

            ActivityLog::record(
                'users',
                'user.updated',
                "تعديل بيانات وصلاحيات المستخدم: {$user->name} ({$user->role}) — عدد الصلاحيات: " . count($cleanPermissions),
                "Updated user & permissions: {$user->name} ({$user->role})",
                $user
            );

            session()->flash('status', app()->getLocale() === 'ar'
                ? "تم حفظ تعديلات وصلاحيات المستخدم ({$user->name}) بنجاح."
                : "Updated user ({$user->name}) and permissions successfully.");
        } else {
            $payload['locale'] = app()->getLocale();
            $user = User::query()->create($payload);

            ActivityLog::record(
                'users',
                'user.created',
                "إنشاء حساب مستخدم جديد: {$user->name} ({$user->email}) — الدور: {$user->role} — عدد الصلاحيات: " . count($cleanPermissions),
                "Created user: {$user->name} ({$user->role})",
                $user
            );

            session()->flash('status', app()->getLocale() === 'ar'
                ? "تم إنشاء حساب المستخدم ({$user->name}) وتعيين صلاحياته بنجاح."
                : "Created user ({$user->name}) with custom permissions successfully.");
        }

        return redirect()->route('admin.section', ['section' => 'users']);
    }

    public function render()
    {
        $roleCatalog = User::permissionCatalogByRole()[$this->role] ?? [];

        return view('livewire.admin-user-form', [
            'isEditing' => $this->userId !== null,
            'isSelf' => $this->userId !== null && $this->userId === auth()->id(),
            'governorates' => Governorate::query()->orderBy('sort_order')->get(),
            'rolePermissions' => $roleCatalog,
        ]);
    }
}
