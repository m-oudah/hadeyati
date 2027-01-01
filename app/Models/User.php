<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    public const ROLE_CUSTOMER = 'customer';         // زبون / مشتري (اختياري لحفظ المشتريات)
    public const ROLE_ORGANIZATION = 'organization'; // المؤسسة أو المبادر
    public const ROLE_DISTRIBUTOR = 'distributor';
    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'permissions',
        'phone',
        'organization_name',
        'governorate_id',
        'locale',
        'is_active',
        'wallet_balance_usd',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'permissions' => 'array',
        'wallet_balance_usd' => 'decimal:4',
    ];

    public function governorate(): BelongsTo
    {
        return $this->belongsTo(Governorate::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'donor_id');
    }

    public function assignedDeliveries(): HasMany
    {
        return $this->hasMany(Order::class, 'distributor_id');
    }

    public function organizationBatches(): HasMany
    {
        return $this->hasMany(OrganizationBatch::class, 'organization_id');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function unpaidCartCount(): int
    {
        if (!\Illuminate\Support\Facades\Schema::hasTable('cart_items')) {
            return 0;
        }

        return (int) $this->cartItems()->where('status', CartItem::STATUS_UNPAID)->sum('quantity');
    }

    public function walletBalanceUsd(): float
    {
        if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'wallet_balance_usd')) {
            return 0.0;
        }

        return round(max(0.0, (float) ($this->wallet_balance_usd ?? 0)), 4);
    }

    public function walletBalanceNis(?float $nisRate = null): float
    {
        $rate = $nisRate ?? max(0.01, (float) app(\App\Services\CurrencyService::class)->getRate('ILS')->rate_from_usd);
        return round($this->walletBalanceUsd() * $rate, 2);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isOrganization(): bool
    {
        return $this->role === self::ROLE_ORGANIZATION;
    }

    public function isDistributor(): bool
    {
        return $this->role === self::ROLE_DISTRIBUTOR;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER;
    }

    /**
     * Granular permissions catalog grouped by user role.
     *
     * @return array<string, array<string, array{ar: string, en: string, desc_ar: string, desc_en: string}>>
     */
    public static function permissionCatalogByRole(): array
    {
        return [
            self::ROLE_ADMIN => [
                'admin.orders'        => ['ar' => 'إدارة الطلبات', 'en' => 'Manage Orders', 'desc_ar' => 'عرض الطلبات وتنفيذ مراحل التسليم والإلغاء', 'desc_en' => 'View orders, advance stages & cancel'],
                'admin.blind_orders'  => ['ar' => 'إدارة طلبات لا أعرف عائلة', 'en' => 'Blind Pool Orders', 'desc_ar' => 'تعيين الأسر المرشحة للطلبات الخفية ومتابعتها', 'desc_en' => 'Assign nominated families to Blind Pool orders'],
                'admin.beneficiaries' => ['ar' => 'إدارة الأسر المرشحة (المنصة)', 'en' => 'Platform Nominated Families', 'desc_ar' => 'إضافة وتعديل واستيراد وتصدير سجل أسر المنصة', 'desc_en' => 'Manage, import & export platform families registry'],
                'admin.baskets'       => ['ar' => 'إدارة السلال', 'en' => 'Manage Baskets', 'desc_ar' => 'إنشاء وتعديل السلال الغذائية ومكوناتها', 'desc_en' => 'Create and edit food baskets and components'],
                'admin.catalog'       => ['ar' => 'إدارة الأصناف الفردية', 'en' => 'Manage Items', 'desc_ar' => 'إضافة وتعديل وإخفاء وحذف الأصناف الفردية', 'desc_en' => 'Add, edit, hide and delete individual items'],
                'admin.categories'    => ['ar' => 'إدارة التصنيفات', 'en' => 'Manage Categories', 'desc_ar' => 'إدارة تصنيفات الأصناف الفردية وتصنيفات السلال', 'desc_en' => 'Manage item and basket categories'],
                'admin.pricing'       => ['ar' => 'تسعيرة المحافظات', 'en' => 'Governorate Pricing', 'desc_ar' => 'تعديل رسوم التوصيل لمحافظات قطاع غزة', 'desc_en' => 'Configure governorate delivery fees'],
                'admin.accounts'      => ['ar' => 'إدارة الحسابات والدفعات', 'en' => 'Accounts & Settlements', 'desc_ar' => 'إدارة حسابات ودفعات تجار الجملة والموزعين المعتمدين وطباعة كشوف الحساب', 'desc_en' => 'Manage wholesaler & distributor payments, balances, and statements'],
                'admin.users'         => ['ar' => 'إدارة المستخدمين والصلاحيات', 'en' => 'Users & Permissions', 'desc_ar' => 'إنشاء وتعديل حسابات المستخدمين وتخصيص صلاحياتهم', 'desc_en' => 'Manage user accounts and granular permissions'],
                'admin.contacts'      => ['ar' => 'رسائل التواصل', 'en' => 'Contact Messages', 'desc_ar' => 'عرض وإغلاق تذاكر ورسائل الزوار والمؤسسات', 'desc_en' => 'View and resolve contact tickets'],
                'admin.sms_settings'  => ['ar' => 'قوالب SMS والإعدادات', 'en' => 'SMS & Settings', 'desc_ar' => 'تعديل قوالب الرسائل وإعدادات النظام العامة', 'desc_en' => 'Edit SMS templates and global settings'],
                'admin.activity_logs' => ['ar' => 'سجل الحركات', 'en' => 'Activity Logs', 'desc_ar' => 'مراجعة سجل الحركات والتدقيق الكامل على النظام', 'desc_en' => 'Audit full system activity history'],
                'admin.backups'       => ['ar' => 'النسخ الاحتياطي', 'en' => 'Database Backups', 'desc_ar' => 'إنشاء وتحميل وحذف نسخ قاعدة البيانات', 'desc_en' => 'Create, download and manage DB backups'],
            ],
            self::ROLE_ORGANIZATION => [
                'org.campaigns'    => ['ar' => 'إنشاء وإدارة الحملات والدفعات', 'en' => 'Campaigns & Batches', 'desc_ar' => 'إنشاء حملات توزيع جديدة ومتابعة الدفعات والدفع', 'desc_en' => 'Create distribution campaigns and manage batches'],
                'org.families'     => ['ar' => 'إدارة وإضافة بيانات الأسر الخاصة بالمؤسسة', 'en' => 'Organization Own Families', 'desc_ar' => 'إضافة وتعديل مرشحي ومستفيدي المؤسسة (مستقلة تماماً عن أسر إدارة المنصة)', 'desc_en' => 'Manage organization-private families isolated from platform pool'],
                'org.excel_import' => ['ar' => 'استيراد ومطابقة كشوف Excel', 'en' => 'Excel Import & Matching', 'desc_ar' => 'رفع كشوف المستفيدين ومطابقتها لمنع التكرار', 'desc_en' => 'Upload Excel lists and deduplicate beneficiaries'],
                'org.sms_service'  => ['ar' => 'الوصول لخدمة رسائل SMS', 'en' => 'SMS Service Access', 'desc_ar' => 'إرسال إشعارات الاستلام ورموز التحقق للمستفيدين عبر SMS', 'desc_en' => 'Send delivery notifications and OTPs via SMS'],
                'org.reports'      => ['ar' => 'تقارير الإغلاق والتصدير', 'en' => 'Closure Reports & Export', 'desc_ar' => 'تصدير كشوف التسليم وتقارير إغلاق الحملات', 'desc_en' => 'Export campaign closure and handover reports'],
            ],
            self::ROLE_DISTRIBUTOR => [
                'dist.handover'     => ['ar' => 'عرض مهام التسليم المسندة', 'en' => 'View Assigned Deliveries', 'desc_ar' => 'استعراض قائمة الطلبات المسندة للمتجر / الموزع', 'desc_en' => 'View orders assigned to this store/distributor'],
                'dist.verify_otp'   => ['ar' => 'التحقق عبر Blind OTP وتسليم الطرود', 'en' => 'Blind OTP Verification', 'desc_ar' => 'إدخال رمز المستفيد وتأكيد تسليم الطرد ميدانياً', 'desc_en' => 'Verify recipient OTP and confirm handover'],
                'dist.upload_proof' => ['ar' => 'إرفاق صور وملاحظات التسليم', 'en' => 'Upload Delivery Proof', 'desc_ar' => 'رفع صورة إثبات التسليم وتسجيل ملاحظات الاستلام', 'desc_en' => 'Attach optional delivery proof photos and notes'],
            ],
            self::ROLE_CUSTOMER => [
                'cust.orders'     => ['ar' => 'مشترياتي وتتبع الحالة', 'en' => 'My Purchases & Tracking', 'desc_ar' => 'متابعة حالة الطلبات وطباعة الفواتير', 'desc_en' => 'Track gift orders and print invoices'],
                'cust.recipients' => ['ar' => 'سجل المستفيدين الخاص', 'en' => 'Saved Recipients', 'desc_ar' => 'عرض قائمة المستفيدين الذين تم الإهداء لهم سابقاً', 'desc_en' => 'View previously gifted recipients'],
            ],
        ];
    }

    /**
     * Check whether the user holds a specific granular permission.
     * Legacy accounts with NULL permissions retain full access for their role.
     */
    public function hasPermission(string $key): bool
    {
        $roleCatalog = self::permissionCatalogByRole()[$this->role] ?? [];
        if (!array_key_exists($key, $roleCatalog)) {
            return false;
        }

        if ($this->permissions === null) {
            return true;
        }

        return in_array($key, $this->permissions, true);
    }
}
