<?php

namespace App\Livewire;

use App\Mail\AbandonedCartReminderMail;
use App\Mail\ContactTicketReplyMail;
use App\Models\ActivityLog;
use App\Models\BasketItem;
use App\Models\BeneficiaryPool;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\City;
use App\Models\ContactMessage;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\ItemGovernorateStock;
use App\Models\Order;
use App\Models\OrganizationBatch;
use App\Models\Setting;
use App\Models\SmsTemplate;
use App\Models\User;
use App\Services\BlindOtpService;
use App\Services\CurrencyService;
use App\Services\DatabaseBackupService;
use App\Services\OrdersCounterService;
use App\Services\SimpleXlsxService;
use App\Services\SmsService;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class AdminDashboard extends Component
{
    use WithFileUploads, WithPagination;
    public string $activeTab = 'overview'; // overview | baskets | catalog | pricing | beneficiaries | orders | sms-settings | contacts | backups
    public bool $showCounterGlobally = true;
    public ?string $notice = null;
    public string $backupNote = '';
    public string $logSearch = '';
    public string $logCategory = 'all';
    public string $logRole = 'all';

    // Contact Messages Management (Filters, Details Modal & Email Reply)
    public string $contactSearch = '';
    public string $contactFilterType = 'all'; // all | individual | organization | order_support | partnership | other
    public ?int $viewingContactId = null;
    public string $contactReplyBody = '';

    // Basket Management Filters & Popup Modal
    public bool $showBasketModal = false;
    public string $basketSearch = '';
    public ?int $basketFilterCategoryId = null;
    public string $basketFilterPrice = 'all'; // all | under_150 | 150_250 | over_250 (NIS)

    // Basket Builder (Create / Edit Basket & Select Components from Pre-entered Items)
    public ?int $editingBasketId = null;
    public string $basketNameAr = '';
    public string $basketNameEn = '';
    public string $basketShortDescAr = '';
    public ?int $basketCategoryId = null;
    public string $basketPriceNis = '200.00';
    /** @var array<int, array{component_item_id: ?int, label_ar: string, label_en: string, qty: int, unit_price_nis: float}> */
    public array $basketComponentRows = [];
    public ?int $selectedPresetItemId = null;

    // Individual Items Management (Add / Edit / Delete + Availability Toggle, No Stock)
    public bool $showItemModal = false;
    public ?int $editingItemId = null;
    public string $itemSearch = '';
    public ?int $itemFilterCategoryId = null;
    /** @var array<int, int|string> */
    public array $itemFilterCategoryIds = [];
    public string $itemFilterStatus = 'all'; // all | available | hidden
    public string $itemNameAr = '';
    public string $itemNameEn = '';
    public string $itemUnitSizeAr = '';
    public string $itemUnitSizeEn = '';
    public ?int $itemCategoryId = null;
    public string $itemPriceNis = '25.00';
    public bool $itemIsActive = true;
    public $itemImageUpload = null;
    public ?string $itemExistingImage = null;

    // Inline Governorate Fee Edits: [gov_id => fee]
    public array $govFeeEdits = [];

    // Beneficiary Pool Table Filters, Sort & Bulk Status
    public string $benSearch = '';
    public ?int $benFilterGovernorateId = null;
    public string $benFilterStatus = 'all'; // all | active | paused
    public string $benSortBy = 'least_benefited'; // least_benefited | most_benefited | newest | largest_family
    public array $selectedBeneficiaryIds = [];
    public string $bulkBenStatus = '';

    // Edit Nominated Family Modal
    public bool $showEditBeneficiaryModal = false;
    public ?int $editingBeneficiaryId = null;
    public string $editBenName = '';
    public string $editBenNationalId = '';
    public string $editBenPhone = '';
    public ?int $editBenGovernorateId = null;
    public ?int $editBenCityId = null;
    public string $editBenNeighborhood = '';
    public string $editBenNearestLandmark = '';
    public string $editBenAddress = '';
    public int $editBenFamilySize = 5;
    public int $editBenBenefitsCount = 0;
    public string $editBenNotes = '';
    public bool $editBenIsActive = true;

    // Import Nominated Families from Excel Modal
    public bool $showImportBeneficiaryModal = false;
    public $benImportFile = null;
    public ?int $historyBeneficiaryId = null;

    // Legacy Beneficiary Pool Form fields (kept for compatibility)
    public string $benName = '';
    public string $benPhone = '';
    public ?int $benGovernorateId = null;
    public int $benFamilySize = 5;
    public int $benCooldownDays = 0;

    // Order Assignment, Blind Family Assignment, Filters & Exception Reason
    public array $orderDistributor = [];
    public array $orderBeneficiary = [];
    public array $exceptionReasons = [];
    public ?int $viewingOrderId = null;
    public string $orderSearch = '';
    public string $orderFilterStatus = 'all'; // all | pending | with_distributor | delivered
    public ?int $orderFilterGovernorateId = null;
    public string $orderSortBy = 'newest'; // newest | oldest | total_desc | total_asc
    public array $selectedOrderIds = [];
    public string $bulkOrderStatus = '';
    public ?int $bulkDistributorId = null;

    // Incomplete Orders (Abandoned Carts)
    public string $incSearch = '';
    public ?int $viewingIncompleteId = null;

    // Organization Campaigns Management
    public ?int $selectedCampaignOrgId = null;
    public string $campOrgSearch = '';
    public string $campSearch = '';
    public string $campFilterStatus = 'all'; // all | draft | pending_payment | in_progress | completed

    // Campaign Beneficiaries Tab
    public string $campBenSearch = '';
    public $campBenFilterBatchId = '';
    public string $campBenFilterStatus = 'all'; // all | delivered | pending

    // SMS Template Edit
    public array $smsBodiesAr = [];
    public int $otpMaxAttempts = 5;
    public int $defaultCooldownDays = 14;

    // Categories Management (Single Items & Baskets Categories)
    public string $catSearch = '';
    public string $catFilterScope = 'all'; // all | single_item | basket | both
    public bool $showCategoryModal = false;
    public ?int $editingCategoryId = null;
    public string $catNameAr = '';
    public string $catNameEn = '';
    public string $catScope = Category::SCOPE_SINGLE_ITEM;
    public string $catIcon = '📦';
    public int $catSortOrder = 10;
    public bool $catIsActive = true;

    // Users & Permissions Management
    public string $userSearch = '';
    public string $userFilterRole = 'all'; // all | admin | organization | distributor | customer
    public string $userFilterStatus = 'all'; // all | active | inactive
    public array $selectedUserIds = [];
    public string $bulkUserStatus = '';
    public bool $showUserModal = false;
    public ?int $editingUserId = null;
    public string $userName = '';
    public string $userEmail = '';
    public string $userPassword = '';
    public string $userRole = User::ROLE_DISTRIBUTOR;
    public string $userPhone = '';
    public string $userOrgName = '';
    public ?int $userGovernorateId = null;
    public bool $userIsActive = true;

    protected function nisRate(): float
    {
        return max(0.01, (float) app(CurrencyService::class)->getRate('ILS')->rate_from_usd);
    }

    public function mount(string $section = 'overview'): void
    {
        if ($section === 'blind-orders') {
            $section = 'orders';
        }
        $allowed = ['overview', 'baskets', 'catalog', 'categories', 'pricing', 'beneficiaries', 'orders', 'incomplete-orders', 'campaigns', 'campaign-beneficiaries', 'users', 'sms-settings', 'contacts', 'backups', 'activity-logs'];
        $this->activeTab = in_array($section, $allowed, true) ? $section : 'overview';

        $sectionPermissionMap = [
            'orders' => 'admin.orders',
            'incomplete-orders' => 'admin.orders',
            'campaigns' => 'admin.orders',
            'campaign-beneficiaries' => 'admin.orders',
            'blind-orders' => 'admin.blind_orders',
            'beneficiaries' => 'admin.beneficiaries',
            'baskets' => 'admin.baskets',
            'catalog' => 'admin.catalog',
            'categories' => 'admin.categories',
            'pricing' => 'admin.pricing',
            'users' => 'admin.users',
            'contacts' => 'admin.contacts',
            'sms-settings' => 'admin.sms_settings',
            'activity-logs' => 'admin.activity_logs',
            'backups' => 'admin.backups',
        ];
        if (isset($sectionPermissionMap[$this->activeTab]) && auth()->user() && !auth()->user()->hasPermission($sectionPermissionMap[$this->activeTab])) {
            abort(403, app()->getLocale() === 'ar' ? 'ليس لديك صلاحية للوصول إلى هذا القسم.' : 'You do not have permission to access this section.');
        }

        $this->showCounterGlobally = (bool) Setting::getValue('show_orders_counter_globally', true);
        $this->otpMaxAttempts = (int) Setting::getValue('otp_max_attempts', 5);
        $this->defaultCooldownDays = (int) Setting::getValue('blind_pool_default_cooldown_days', 14);
        $this->itemCategoryId = Category::query()->orderBy('sort_order')->value('id');
        $this->basketCategoryId = $this->itemCategoryId;
        $this->benGovernorateId = Governorate::query()->orderBy('sort_order')->value('id');

        $rate = $this->nisRate();
        foreach (Governorate::all() as $g) {
            $this->govFeeEdits[$g->id] = number_format(round((float) $g->base_delivery_fee_usd * $rate, 2), 2, '.', '');
        }
        foreach (SmsTemplate::all() as $tpl) {
            $this->smsBodiesAr[$tpl->id] = $tpl->body_ar;
        }
    }

    public function addPresetComponentToBasket(): void
    {
        if (!$this->selectedPresetItemId) {
            return;
        }
        $preset = Item::query()->find($this->selectedPresetItemId);
        if (!$preset) {
            return;
        }

        foreach ($this->basketComponentRows as $idx => $row) {
            if (($row['component_item_id'] ?? null) === $preset->id) {
                $this->basketComponentRows[$idx]['qty'] = min(50, ((int) $row['qty']) + 1);
                $this->selectedPresetItemId = null;
                $this->recalculateBasketPriceNis();
                return;
            }
        }

        $unitPriceNis = round((float) $preset->price_usd * $this->nisRate(), 2);

        $this->basketComponentRows[] = [
            'component_item_id' => $preset->id,
            'label_ar' => $preset->name_ar,
            'label_en' => $preset->name_en,
            'qty' => 1,
            'unit_price_nis' => $unitPriceNis,
        ];

        $this->selectedPresetItemId = null;
        $this->recalculateBasketPriceNis();
    }

    public function incrementBasketComponent(int $index): void
    {
        if (isset($this->basketComponentRows[$index])) {
            $this->basketComponentRows[$index]['qty'] = min(50, ((int) $this->basketComponentRows[$index]['qty']) + 1);
            $this->recalculateBasketPriceNis();
        }
    }

    public function decrementBasketComponent(int $index): void
    {
        if (isset($this->basketComponentRows[$index])) {
            $this->basketComponentRows[$index]['qty'] = max(1, ((int) $this->basketComponentRows[$index]['qty']) - 1);
            $this->recalculateBasketPriceNis();
        }
    }

    public function removeBasketComponentRow(int $index): void
    {
        if (isset($this->basketComponentRows[$index])) {
            unset($this->basketComponentRows[$index]);
            $this->basketComponentRows = array_values($this->basketComponentRows);
            $this->recalculateBasketPriceNis();
        }
    }

    protected function recalculateBasketPriceNis(): void
    {
        $total = 0.0;
        foreach ($this->basketComponentRows as $row) {
            $total += ((float) ($row['unit_price_nis'] ?? 0)) * max(1, (int) ($row['qty'] ?? 1));
        }
        if ($total > 0) {
            $this->basketPriceNis = number_format(round($total, 2), 2, '.', '');
        }
    }

    public function openCreateBasketModal(): void
    {
        $this->resetBasketForm();
        $this->showBasketModal = true;
        $this->notice = null;
    }

    public function closeBasketModal(): void
    {
        $this->showBasketModal = false;
    }

    public function resetBasketFilters(): void
    {
        $this->basketSearch = '';
        $this->basketFilterCategoryId = null;
        $this->basketFilterPrice = 'all';
    }

    public function editBasket(int $basketId): void
    {
        $basket = Item::query()->with('basketItems')->findOrFail($basketId);
        $rate = $this->nisRate();
        $basketTotalNis = round((float) $basket->price_usd * $rate, 2);

        $this->editingBasketId = $basket->id;
        $this->basketNameAr = $basket->name_ar;
        $this->basketNameEn = $basket->name_en;
        $this->basketShortDescAr = (string) ($basket->short_desc_ar ?? '');
        $this->basketCategoryId = $basket->category_id;
        $this->basketPriceNis = number_format($basketTotalNis, 2, '.', '');

        $componentIds = $basket->basketItems->pluck('component_item_id')->filter()->unique()->all();
        $componentPrices = Item::query()->whereIn('id', $componentIds)->pluck('price_usd', 'id');
        $count = max(1, $basket->basketItems->count());
        $fallbackUnitNis = round($basketTotalNis / $count, 2);

        $this->basketComponentRows = $basket->basketItems->map(function (BasketItem $bi) use ($componentPrices, $rate, $fallbackUnitNis) {
            $qty = 1;
            if (preg_match('/^(\d+)/', trim((string) ($bi->quantity_label_en ?: $bi->quantity_label_ar)), $m)) {
                $qty = max(1, min(50, (int) $m[1]));
            }
            $unitNis = ($bi->component_item_id && isset($componentPrices[$bi->component_item_id]))
                ? round((float) $componentPrices[$bi->component_item_id] * $rate, 2)
                : $fallbackUnitNis;

            return [
                'component_item_id' => $bi->component_item_id,
                'label_ar' => $bi->label_ar,
                'label_en' => $bi->label_en,
                'qty' => $qty,
                'unit_price_nis' => $unitNis,
            ];
        })->all();
        $this->showBasketModal = true;
        $this->notice = null;
    }

    public function resetBasketForm(): void
    {
        $this->editingBasketId = null;
        $this->basketNameAr = '';
        $this->basketNameEn = '';
        $this->basketShortDescAr = '';
        $this->basketPriceNis = '200.00';
        $this->basketComponentRows = [];
    }

    public function saveBasket(): void
    {
        $this->validate([
            'basketNameAr' => 'required|string|max:160',
            'basketNameEn' => 'required|string|max:160',
            'basketCategoryId' => 'required|exists:categories,id',
            'basketPriceNis' => 'required|numeric|min:1',
            'basketComponentRows' => 'required|array|min:1',
        ], [
            'basketComponentRows.required' => app()->getLocale() === 'ar'
                ? 'يرجى إضافة صنف واحد على الأقل داخل السلة.'
                : 'Please add at least one item inside the basket.',
        ]);

        $priceUsd = round(((float) $this->basketPriceNis) / $this->nisRate(), 2);

        if ($this->editingBasketId) {
            $basket = Item::query()->findOrFail($this->editingBasketId);
            $basket->update([
                'category_id' => $this->basketCategoryId,
                'name_ar' => $this->basketNameAr,
                'name_en' => $this->basketNameEn,
                'short_desc_ar' => $this->basketShortDescAr ?: $basket->short_desc_ar,
                'price_usd' => $priceUsd,
            ]);
        } else {
            $slug = Str::slug($this->basketNameEn) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            $basket = Item::create([
                'category_id' => $this->basketCategoryId,
                'slug' => $slug,
                'type' => 'basket',
                'name_ar' => $this->basketNameAr,
                'name_en' => $this->basketNameEn,
                'short_desc_ar' => $this->basketShortDescAr ?: 'سلة إهداء مخصصة ومكوّنة بعناية',
                'short_desc_en' => 'Carefully curated gift basket',
                'price_usd' => $priceUsd,
                'image_path' => 'images/basket-karama.jpg',
                'orders_count' => 0,
                'show_orders_count' => true,
                'is_featured' => false,
                'is_active' => true,
            ]);

            foreach (Governorate::all() as $gov) {
                ItemGovernorateStock::create([
                    'item_id' => $basket->id,
                    'governorate_id' => $gov->id,
                    'stock_quantity' => 25,
                    'low_stock_threshold' => 10,
                    'availability_status' => 'available',
                ]);
            }
        }

        $basket->basketItems()->delete();
        foreach ($this->basketComponentRows as $idx => $row) {
            $qty = max(1, (int) ($row['qty'] ?? 1));
            BasketItem::create([
                'basket_id' => $basket->id,
                'component_item_id' => $row['component_item_id'] ?? null,
                'label_ar' => $row['label_ar'],
                'label_en' => $row['label_en'],
                'quantity_label_ar' => "{$qty} ×",
                'quantity_label_en' => "{$qty}x",
                'sort_order' => $idx + 1,
            ]);
        }

        $wasEdit = $this->editingBasketId !== null;
        ActivityLog::record(
            'baskets',
            $wasEdit ? 'basket.updated' : 'basket.created',
            $wasEdit ? "تعديل بيانات السلة ({$basket->name_ar})" : "إنشاء سلة جديدة ({$basket->name_ar})",
            $wasEdit ? "Updated basket ({$basket->name_en})" : "Created basket ({$basket->name_en})",
            $basket
        );
        $this->resetBasketForm();
        $this->showBasketModal = false;
        $this->notice = $wasEdit
            ? (app()->getLocale() === 'ar' ? "تم تحديث السلة ({$basket->name_ar}) ومحتوياتها بنجاح." : "Updated basket ({$basket->name_en}).")
            : (app()->getLocale() === 'ar' ? "تم إنشاء السلة الجديدة ({$basket->name_ar}) بنجاح." : "Created new basket ({$basket->name_en}).");
    }

    public function setTab(string $tab): void
    {
        $this->activeTab = $tab;
        $this->notice = null;
    }

    public function toggleGlobalCounter(): void
    {
        $this->showCounterGlobally = !$this->showCounterGlobally;
        Setting::setValue('show_orders_counter_globally', $this->showCounterGlobally, 'boolean', 'storefront');
        $this->notice = app()->getLocale() === 'ar'
            ? 'تم تحديث إعداد عرض عدّاد مرات الطلب على مستوى المنصة.'
            : 'Updated global orders counter visibility setting.';
    }

    public function toggleItemCounter(int $itemId): void
    {
        $item = Item::query()->findOrFail($itemId);
        $item->update(['show_orders_count' => !$item->show_orders_count]);
        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديث عرض العداد للصنف: {$item->name_ar}"
            : "Toggled orders counter for: {$item->name_en}";
    }

    public function openCreateItemModal(): void
    {
        $this->resetSingleItemForm();
        $this->showItemModal = true;
        $this->notice = null;
    }

    public function closeItemModal(): void
    {
        $this->showItemModal = false;
        $this->itemImageUpload = null;
    }

    public function updatedItemSearch(): void
    {
        $this->resetPage();
    }

    public function updatedItemFilterCategoryIds(): void
    {
        $this->resetPage();
    }

    public function updatedItemFilterStatus(): void
    {
        $this->resetPage();
    }

    public function clearItemFilterCategories(): void
    {
        $this->itemFilterCategoryIds = [];
        $this->itemFilterCategoryId = null;
        $this->resetPage();
    }

    public function resetItemFilters(): void
    {
        $this->itemSearch = '';
        $this->itemFilterCategoryId = null;
        $this->itemFilterCategoryIds = [];
        $this->itemFilterStatus = 'all';
        $this->resetPage();
    }

    public function resetSingleItemForm(): void
    {
        $this->editingItemId = null;
        $this->itemNameAr = '';
        $this->itemNameEn = '';
        $this->itemUnitSizeAr = '';
        $this->itemUnitSizeEn = '';
        $this->itemCategoryId = Category::query()->orderBy('sort_order')->value('id');
        $this->itemPriceNis = '25.00';
        $this->itemIsActive = true;
        $this->itemImageUpload = null;
        $this->itemExistingImage = null;
    }

    public function editSingleItem(int $itemId): void
    {
        $item = Item::query()->findOrFail($itemId);
        $this->editingItemId = $item->id;
        $this->itemNameAr = $item->name_ar;
        $this->itemNameEn = $item->name_en;
        $this->itemUnitSizeAr = (string) ($item->unit_size_ar ?? '');
        $this->itemUnitSizeEn = (string) ($item->unit_size_en ?? '');
        $this->itemCategoryId = $item->category_id;
        $this->itemPriceNis = number_format(round((float) $item->price_usd * $this->nisRate(), 2), 2, '.', '');
        $this->itemIsActive = (bool) $item->is_active;
        $this->itemExistingImage = $item->image_path;
        $this->itemImageUpload = null;
        $this->showItemModal = true;
        $this->notice = null;
    }

    public function saveSingleItem(): void
    {
        $this->validate([
            'itemNameAr' => 'required|string|max:160',
            'itemNameEn' => 'required|string|max:160',
            'itemUnitSizeAr' => 'required|string|max:80',
            'itemUnitSizeEn' => 'nullable|string|max:80',
            'itemCategoryId' => 'required|exists:categories,id',
            'itemPriceNis' => 'required|numeric|min:0.5',
            'itemImageUpload' => 'nullable|image|max:4096',
        ]);

        $imagePath = $this->itemExistingImage ?: 'images/fallback-basket.jpg';
        if ($this->itemImageUpload) {
            File::ensureDirectoryExists(public_path('uploads/products'));
            $ext = strtolower($this->itemImageUpload->getClientOriginalExtension() ?: 'jpg');
            if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
                $ext = 'jpg';
            }
            $filename = Str::slug($this->itemNameEn ?: 'product') . '-' . substr(bin2hex(random_bytes(3)), 0, 6) . '.' . $ext;
            file_put_contents(public_path('uploads/products/' . $filename), file_get_contents($this->itemImageUpload->getRealPath()));
            $imagePath = 'uploads/products/' . $filename;
        }

        $priceUsd = round(((float) $this->itemPriceNis) / $this->nisRate(), 2);
        $unitEn = trim($this->itemUnitSizeEn) ?: trim($this->itemUnitSizeAr);

        if ($this->editingItemId) {
            $item = Item::query()->findOrFail($this->editingItemId);
            $item->update([
                'category_id' => $this->itemCategoryId,
                'name_ar' => $this->itemNameAr,
                'name_en' => $this->itemNameEn,
                'unit_size_ar' => trim($this->itemUnitSizeAr),
                'unit_size_en' => $unitEn,
                'price_usd' => $priceUsd,
                'image_path' => $imagePath,
                'is_active' => $this->itemIsActive,
            ]);
            $msg = app()->getLocale() === 'ar'
                ? "تم تحديث الصنف ({$item->name_ar}) بنجاح."
                : "Updated item ({$item->name_en}).";
        } else {
            $slug = Str::slug($this->itemNameEn) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            $item = Item::create([
                'category_id' => $this->itemCategoryId,
                'slug' => $slug,
                'type' => 'single_item',
                'name_ar' => $this->itemNameAr,
                'name_en' => $this->itemNameEn,
                'unit_size_ar' => trim($this->itemUnitSizeAr),
                'unit_size_en' => $unitEn,
                'short_desc_ar' => trim($this->itemUnitSizeAr),
                'short_desc_en' => $unitEn,
                'price_usd' => $priceUsd,
                'image_path' => $imagePath,
                'orders_count' => 0,
                'show_orders_count' => false,
                'is_active' => $this->itemIsActive,
            ]);

            foreach (Governorate::all() as $gov) {
                ItemGovernorateStock::create([
                    'item_id' => $item->id,
                    'governorate_id' => $gov->id,
                    'stock_quantity' => 999,
                    'low_stock_threshold' => 10,
                    'availability_status' => 'available',
                ]);
            }

            $msg = app()->getLocale() === 'ar'
                ? "تمت إضافة الصنف الجديد ({$item->name_ar}) بنجاح."
                : "Created new item ({$item->name_en}).";
        }

        $this->resetSingleItemForm();
        $this->showItemModal = false;
        $this->notice = $msg;
        ActivityLog::record('items', 'item.saved', $msg, $msg, $item);
    }

    public function toggleItemAvailability(int $itemId): void
    {
        $item = Item::query()->findOrFail($itemId);
        $item->update(['is_active' => !$item->is_active]);
        $this->notice = $item->is_active
            ? (app()->getLocale() === 'ar' ? "تم إظهار الصنف ({$item->name_ar}) كمتاح على المنصة." : "Item ({$item->name_en}) is now available.")
            : (app()->getLocale() === 'ar' ? "تم إخفاء الصنف ({$item->name_ar}) من المنصة." : "Item ({$item->name_en}) is now hidden.");
    }

    public function deleteSingleItem(int $itemId): void
    {
        $item = Item::query()->where('type', 'single_item')->findOrFail($itemId);

        $usedInBaskets = BasketItem::query()->where('component_item_id', $item->id)->exists();
        $usedInOrders = \App\Models\OrderItem::query()->where('item_id', $item->id)->exists();
        if ($usedInBaskets || $usedInOrders) {
            $this->notice = app()->getLocale() === 'ar'
                ? "لا يمكن حذف الصنف ({$item->name_ar}) نهائياً لارتباطه بسلال أو طلبات سابقة. يمكنك إخفاؤه من المنصة بدلاً من الحذف."
                : "Cannot delete ({$item->name_en}) because it is referenced in existing baskets or orders. Hide it instead.";
            return;
        }

        $name = $item->name_ar;
        $item->delete();
        ActivityLog::record('items', 'item.deleted', "حذف الصنف الفردي ({$name})", "Deleted item ({$name})");
        $this->notice = app()->getLocale() === 'ar'
            ? "تم حذف الصنف ({$name}) بنجاح."
            : "Deleted item ({$name}).";
    }

    public function updateGovernorateFee(int $govId): void
    {
        $feeNis = max(0, (float) ($this->govFeeEdits[$govId] ?? 0));
        $gov = Governorate::query()->findOrFail($govId);
        $gov->update(['base_delivery_fee_usd' => round($feeNis / $this->nisRate(), 2)]);
        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديث رسوم التوصيل الأساسية لمحافظة {$gov->name_ar} ({$feeNis} ₪)."
            : "Updated base delivery fee for {$gov->name_en} (₪{$feeNis} NIS).";
    }

    public function addBeneficiary(): void
    {
        $this->benPhone = substr(preg_replace('/\D+/', '', $this->benPhone), 0, 10);

        $this->validate([
            'benName' => 'required|string|max:120',
            'benPhone' => ['required', 'regex:' . SmsService::LOCAL_MOBILE_REGEX],
            'benGovernorateId' => 'required|exists:governorates,id',
            'benFamilySize' => 'required|integer|min:1|max:20',
            'benCooldownDays' => 'required|integer|min:1|max:90',
        ], [
            'benPhone.regex' => SmsService::mobileValidationMessage(),
        ]);

        $normalized = SmsService::normalizePalestinianPhone($this->benPhone);
        if (!$normalized) {
            $this->addError('benPhone', app()->getLocale() === 'ar' ? 'رقم جوال فلسطيني غير صالح.' : 'Invalid Palestinian phone.');
            return;
        }

        $gov = Governorate::query()->findOrFail($this->benGovernorateId);
        $code = 'BEN-' . strtoupper(substr($gov->code, 0, 3)) . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

        BeneficiaryPool::create([
            'code' => $code,
            'governorate_id' => $gov->id,
            'city_id' => $gov->cities()->value('id'),
            'full_name_encrypted' => $this->benName,
            'phone_encrypted' => $normalized,
            'phone_hash' => BeneficiaryPool::hashPhone($normalized),
            'family_size' => $this->benFamilySize,
            'priority_score' => 80,
            'cooldown_days' => $this->benCooldownDays,
            'is_verified' => true,
            'is_active' => true,
        ]);

        $this->reset(['benName', 'benPhone']);
        $this->notice = app()->getLocale() === 'ar'
            ? "تمت إضافة الأسرة الموثقة برمز ({$code}) مع تشفير كامل لبياناتها."
            : "Added verified family ({$code}) with full PII encryption.";
    }

    public function toggleBeneficiaryActive(int $id): void
    {
        $ben = BeneficiaryPool::query()->findOrFail($id);
        $ben->update(['is_active' => !$ben->is_active]);
    }

    public function updatedOrderSearch(): void
    {
        $this->resetPage();
    }

    public function updatedOrderFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatedOrderFilterGovernorateId(): void
    {
        $this->resetPage();
    }

    public function updatedOrderSortBy(): void
    {
        $this->resetPage();
    }

    public function resetOrderFilters(): void
    {
        $this->orderSearch = '';
        $this->orderFilterStatus = 'all';
        $this->orderFilterGovernorateId = null;
        $this->orderSortBy = 'newest';
        $this->selectedOrderIds = [];
        $this->resetPage();
    }

    public function toggleSelectPageOrders(array $pageIds): void
    {
        $pageIds = array_map('intval', $pageIds);
        $current = array_map('intval', $this->selectedOrderIds);
        $allSelected = !empty($pageIds) && count(array_diff($pageIds, $current)) === 0;

        if ($allSelected) {
            $this->selectedOrderIds = array_values(array_diff($current, $pageIds));
        } else {
            $this->selectedOrderIds = array_values(array_unique(array_merge($current, $pageIds)));
        }
    }

    public function clearSelectedOrders(): void
    {
        $this->selectedOrderIds = [];
        $this->bulkOrderStatus = '';
        $this->bulkDistributorId = null;
        $this->resetErrorBag(['selectedOrderIds', 'bulkOrderStatus', 'bulkDistributorId']);
    }

    public function applyBulkOrderStatus(): void
    {
        $rules = [
            'selectedOrderIds' => 'required|array|min:1',
            'bulkOrderStatus' => 'required|in:out_for_delivery,delivered_otp',
        ];
        if ($this->bulkOrderStatus === 'out_for_delivery') {
            $rules['bulkDistributorId'] = 'required|exists:users,id';
        }

        $this->validate($rules, [
            'selectedOrderIds.required' => app()->getLocale() === 'ar' ? 'يرجى تحديد طلب واحد على الأقل.' : 'Please select at least one order.',
            'bulkOrderStatus.required' => app()->getLocale() === 'ar' ? 'يرجى اختيار الحالة الجديدة.' : 'Please select the new status.',
            'bulkDistributorId.required' => app()->getLocale() === 'ar' ? 'يرجى اختيار اسم الموزع قبل تغيير الحالة إلى تم التسليم للموزع.' : 'Please select a distributor first.',
        ]);

        $ids = array_map('intval', $this->selectedOrderIds);
        $orders = Order::query()->whereIn('id', $ids)->get();

        $updatedIds = [];
        $skippedCount = 0;

        foreach ($orders as $order) {
            // Never modify cancelled or already delivered orders
            if (in_array($order->delivery_status, ['cancelled', 'delivered_otp', 'delivered_exception'], true)) {
                $skippedCount++;
                continue;
            }

            // Blind Pool orders MUST have an assigned family before moving forward
            if ($order->isBlindPool() && !$order->beneficiary_pool_id) {
                $skippedCount++;
                continue;
            }

            if ($this->bulkOrderStatus === 'out_for_delivery') {
                // Accept pending or prepared (assigned) orders for dispatch
                if (!in_array($order->delivery_status, ['pending', 'assigned'], true)) {
                    $skippedCount++;
                    continue;
                }
                $order->update([
                    'delivery_status' => 'out_for_delivery',
                    'distributor_id' => $this->bulkDistributorId,
                ]);
                $updatedIds[] = $order->id;
            } elseif ($this->bulkOrderStatus === 'delivered_otp') {
                // Require out_for_delivery / assigned (parcel delivery does not require distributor_id)
                $isParcelDelivery = ($order->delivery_method === 'parcel_delivery');
                if (!in_array($order->delivery_status, ['assigned', 'out_for_delivery'], true) || (!$isParcelDelivery && !$order->distributor_id)) {
                    $skippedCount++;
                    continue;
                }
                $order->update([
                    'delivery_status' => 'delivered_otp',
                    'delivered_at' => now(),
                ]);
                $order->recordBeneficiaryBenefitIfBlind();
                if ($order->organization_batch_id) {
                    OrganizationBatch::query()->find($order->organization_batch_id)?->recalculateProgress();
                }
                $updatedIds[] = $order->id;
            }
        }

        $updated = count($updatedIds);
        if ($updated > 0) {
            ActivityLog::record(
                'orders',
                'order.bulk_status_changed',
                "تغيير جماعي لحالة ({$updated}) طلب إلى ({$this->bulkOrderStatus})" . ($skippedCount > 0 ? " وتخطي ({$skippedCount}) طلب غير مستوفٍ للمرحلة السابقة" : ''),
                "Bulk updated {$updated} order(s) to ({$this->bulkOrderStatus})",
                null,
                ['order_ids' => $updatedIds, 'status' => $this->bulkOrderStatus, 'skipped' => $skippedCount]
            );
        }

        $this->clearSelectedOrders();
        if ($updated === 0 && $skippedCount > 0) {
            $this->notice = app()->getLocale() === 'ar'
                ? "تم تخطي جميع الطلبات المحددة ({$skippedCount}) لأنها لم تستوفِ المرحلة السابقة أو لم يتم تعيين عائلة لها."
                : "Skipped all {$skippedCount} selected order(s) because prerequisites were not met.";
        } else {
            $this->notice = app()->getLocale() === 'ar'
                ? "تم تحديث حالة ({$updated}) طلب بنجاح" . ($skippedCount > 0 ? "، وتخطي ({$skippedCount}) طلب غير مستوفٍ للمرحلة السابقة أو بدون عائلة معيّنة." : '.')
                : "Updated {$updated} order(s)" . ($skippedCount > 0 ? " ({$skippedCount} skipped due to sequential stage rules)." : '.');
        }
    }

    public function viewOrderDetails(int $orderId): void
    {
        $this->viewingOrderId = $orderId;
    }

    public function closeOrderDetails(): void
    {
        $this->viewingOrderId = null;
    }

    public function openBeneficiaryHistory(int $beneficiaryId): void
    {
        $this->historyBeneficiaryId = $beneficiaryId;
    }

    public function closeBeneficiaryHistory(): void
    {
        $this->historyBeneficiaryId = null;
    }

    public function updatedIncSearch(): void
    {
        $this->resetPage();
    }

    public function selectCampaignOrg(int $orgId): void
    {
        $this->selectedCampaignOrgId = $orgId;
        $this->campSearch = '';
        $this->campFilterStatus = 'all';
        $this->campBenSearch = '';
        $this->campBenFilterBatchId = '';
        $this->campBenFilterStatus = 'all';
        $this->resetPage();
    }

    public function backToCampaignOrgs(): void
    {
        $this->selectedCampaignOrgId = null;
        $this->campSearch = '';
        $this->campFilterStatus = 'all';
        $this->campBenSearch = '';
        $this->campBenFilterBatchId = '';
        $this->campBenFilterStatus = 'all';
        $this->resetPage();
    }

    public function updatedCampSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCampFilterStatus(): void
    {
        $this->resetPage();
    }

    public function resetCampaignFilters(): void
    {
        $this->campSearch = '';
        $this->campFilterStatus = 'all';
        $this->resetPage();
    }

    public function updatedCampBenSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCampBenFilterBatchId(): void
    {
        $this->resetPage();
    }

    public function updatedCampBenFilterStatus(): void
    {
        $this->resetPage();
    }

    public function resetCampaignBeneficiaryFilters(): void
    {
        $this->campBenSearch = '';
        $this->campBenFilterBatchId = '';
        $this->campBenFilterStatus = 'all';
        $this->resetPage();
    }

    public function confirmCampaignPayment(
        int $batchId,
        \App\Services\OrdersCounterService $ordersCounterService,
        \App\Services\SmsService $smsService
    ): void {
        abort_unless(auth()->user()?->hasPermission('admin.orders'), 403);

        $batch = OrganizationBatch::query()->find($batchId);
        if (!$batch || $batch->status === 'draft' || $batch->payment_status === 'paid') {
            return;
        }

        $smsSent = $batch->activateAfterPayment($ordersCounterService, $smsService);

        ActivityLog::record(
            'orders',
            'organization.batch_paid_by_admin',
            "اعتماد دفع حملة المؤسسة ({$batch->title} — {$batch->batch_code}) وتفعيل التوزيع وإصدار أكواد OTP" . ($smsSent > 0 ? " (إرسال {$smsSent} رسالة SMS)" : ''),
            "Admin confirmed payment for organization campaign ({$batch->batch_code})",
            $batch
        );

        $this->notice = app()->getLocale() === 'ar'
            ? "تم اعتماد دفع الحملة «{$batch->title}» وتفعيلها لدى الموزع مع إصدار أكواد OTP" . ($smsSent > 0 ? " وإرسال ({$smsSent}) رسالة SMS للمستفيدين." : '.')
            : "Campaign '{$batch->title}' payment confirmed and activated for distributor.";
    }

    public function viewIncompleteOrder(int $cartItemId): void
    {
        $this->viewingIncompleteId = $cartItemId;
    }

    public function closeIncompleteModal(): void
    {
        $this->viewingIncompleteId = null;
    }

    public function sendIncompleteReminder(int $cartItemId): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.orders'), 403);

        if (!\Illuminate\Support\Facades\Schema::hasTable('cart_items')) {
            return;
        }

        $cartItem = CartItem::query()->with(['user', 'item'])->find($cartItemId);
        if (!$cartItem || $cartItem->status !== CartItem::STATUS_UNPAID) {
            return;
        }

        $email = trim((string) ($cartItem->customer_email ?: ($cartItem->user?->email ?? '')));
        if ($email === '') {
            $this->notice = app()->getLocale() === 'ar'
                ? 'لا يوجد بريد إلكتروني مسجّل لهذا الزبون.'
                : 'No email address found for this customer.';
            return;
        }

        try {
            Mail::to($email)->send(new AbandonedCartReminderMail($cartItem));
            $cartItem->update([
                'reminder_sent_at' => now(),
                'reminder_count' => ((int) $cartItem->reminder_count) + 1,
            ]);

            ActivityLog::record(
                'orders',
                'cart.reminder_sent',
                "إرسال بريد تذكير باستكمال الشراء إلى {$email} (صنف: " . ($cartItem->item?->name_ar ?? '—') . ')',
                "Sent incomplete order reminder email to {$email}",
                $cartItem
            );

            $this->notice = app()->getLocale() === 'ar'
                ? "✓ تم إرسال بريد التذكير الترغيبي بنجاح إلى ({$email})."
                : "✓ Reminder email sent successfully to ({$email}).";
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning('Failed sending incomplete order reminder', [
                'cart_item_id' => $cartItem->id,
                'email' => $email,
                'error' => $e->getMessage(),
            ]);
            $this->notice = app()->getLocale() === 'ar'
                ? 'تعذّر إرسال البريد الإلكتروني حالياً. يرجى مراجعة إعدادات البريد.'
                : 'Failed to send reminder email. Please check mail settings.';
        }
    }

    public function saveSmsAndSettings(): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.sms_settings'), 403);

        Setting::setValue('otp_max_attempts', max(3, $this->otpMaxAttempts), 'integer', 'verification');

        foreach ($this->smsBodiesAr as $id => $body) {
            SmsTemplate::query()->whereKey($id)->update(['body_ar' => $body]);
        }

        $this->notice = app()->getLocale() === 'ar'
            ? 'تم حفظ قوالب SMS والإعدادات بنجاح.'
            : 'Saved SMS templates and settings.';
    }

    public function markTicketResolved(int $ticketId): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.contacts'), 403);
        ContactMessage::query()->whereKey($ticketId)->update(['status' => 'resolved']);
        $this->notice = app()->getLocale() === 'ar' ? 'تم إغلاق التذكرة بنجاح.' : 'Ticket marked as resolved.';
    }

    public function createDatabaseBackup(DatabaseBackupService $backupService): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.backups'), 403);
        $meta = $backupService->createBackup($this->backupNote ?: null, auth()->user()?->name);
        ActivityLog::record(
            'backups',
            'backup.created',
            "إنشاء نسخة احتياطية لقاعدة البيانات ({$meta['filename']} — {$meta['size_human']})",
            "Created database backup ({$meta['filename']} — {$meta['size_human']})"
        );
        $this->backupNote = '';
        $this->notice = app()->getLocale() === 'ar'
            ? "تم إنشاء وحفظ النسخة الاحتياطية ({$meta['filename']} — {$meta['size_human']}) بنجاح داخل سجل الموقع."
            : "Database backup ({$meta['filename']} — {$meta['size_human']}) created and saved.";
    }

    public function createAndDownloadBackup(DatabaseBackupService $backupService)
    {
        $meta = $backupService->createBackup($this->backupNote ?: null, auth()->user()?->name);
        ActivityLog::record(
            'backups',
            'backup.created',
            "إنشاء نسخة احتياطية لقاعدة البيانات ({$meta['filename']} — {$meta['size_human']})",
            "Created database backup ({$meta['filename']} — {$meta['size_human']})"
        );
        $this->backupNote = '';
        $this->notice = app()->getLocale() === 'ar'
            ? "تم إنشاء النسخة الاحتياطية ({$meta['filename']}) وجارٍ تحميلها على جهازك."
            : "Backup ({$meta['filename']}) created and downloading.";

        return redirect()->route('admin.backups.download', ['filename' => $meta['filename']]);
    }

    public function deleteDatabaseBackup(string $filename, DatabaseBackupService $backupService): void
    {
        if ($backupService->deleteBackup($filename)) {
            ActivityLog::record(
                'backups',
                'backup.deleted',
                "حذف النسخة الاحتياطية ({$filename}) من الأرشيف",
                "Deleted database backup ({$filename})"
            );
            $this->notice = app()->getLocale() === 'ar'
                ? "تم حذف النسخة الاحتياطية ({$filename}) من سجل الموقع."
                : "Deleted backup ({$filename}).";
        }
    }

    public function updatedBenSearch(): void
    {
        $this->resetPage();
    }

    public function updatedBenFilterGovernorateId(): void
    {
        $this->resetPage();
    }

    public function updatedBenFilterStatus(): void
    {
        $this->resetPage();
    }

    public function updatedBenSortBy(): void
    {
        $this->resetPage();
    }

    public function resetBeneficiaryFilters(): void
    {
        $this->benSearch = '';
        $this->benFilterGovernorateId = null;
        $this->benFilterStatus = 'all';
        $this->benSortBy = 'least_benefited';
        $this->selectedBeneficiaryIds = [];
        $this->resetPage();
    }

    public function toggleSelectPageBeneficiaries(array $pageIds): void
    {
        $pageIds = array_map('intval', $pageIds);
        $current = array_map('intval', $this->selectedBeneficiaryIds);
        $allSelected = !empty($pageIds) && count(array_diff($pageIds, $current)) === 0;

        $this->selectedBeneficiaryIds = $allSelected
            ? array_values(array_diff($current, $pageIds))
            : array_values(array_unique(array_merge($current, $pageIds)));
    }

    public function clearSelectedBeneficiaries(): void
    {
        $this->selectedBeneficiaryIds = [];
        $this->bulkBenStatus = '';
    }

    public function applyBulkBeneficiaryStatus(): void
    {
        $this->validate([
            'selectedBeneficiaryIds' => 'required|array|min:1',
            'bulkBenStatus' => 'required|in:active,paused',
        ]);

        $ids = array_map('intval', $this->selectedBeneficiaryIds);
        $isActive = $this->bulkBenStatus === 'active';
        $updated = BeneficiaryPool::query()->whereIn('id', $ids)->update(['is_active' => $isActive]);

        ActivityLog::record(
            'beneficiaries',
            'beneficiary.bulk_status_changed',
            "تغيير جماعي لحالة ({$updated}) أسرة إلى (" . ($isActive ? 'نشطة' : 'موقوفة') . ')',
            "Bulk updated {$updated} families to " . ($isActive ? 'active' : 'paused')
        );

        $this->clearSelectedBeneficiaries();
        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديث حالة ({$updated}) أسرة بنجاح."
            : "Updated status for {$updated} families.";
    }

    public function openEditBeneficiaryModal(int $id): void
    {
        $ben = BeneficiaryPool::query()->find($id);
        if (!$ben) {
            return;
        }
        $this->resetValidation();
        $this->editingBeneficiaryId = $ben->id;
        $this->editBenName = (string) ($ben->full_name_encrypted ?? '');
        $this->editBenNationalId = (string) ($ben->national_id_encrypted ?? '');
        $this->editBenPhone = $ben->phone_encrypted ? SmsService::toLocalPalestinianMobile($ben->phone_encrypted) : '';
        $this->editBenGovernorateId = $ben->governorate_id;
        $this->editBenCityId = $ben->city_id;
        $this->editBenNeighborhood = (string) ($ben->neighborhood ?? '');
        $this->editBenNearestLandmark = (string) ($ben->nearest_landmark ?? '');
        $this->editBenAddress = (string) ($ben->address_encrypted ?? '');
        $this->editBenFamilySize = (int) ($ben->family_size ?? 5);
        $this->editBenBenefitsCount = (int) ($ben->benefits_count ?? 0);
        $this->editBenNotes = (string) ($ben->notes ?? '');
        $this->editBenIsActive = (bool) $ben->is_active;
        $this->showEditBeneficiaryModal = true;
    }

    public function updatedEditBenGovernorateId(): void
    {
        $this->editBenCityId = null;
    }

    public function closeEditBeneficiaryModal(): void
    {
        $this->showEditBeneficiaryModal = false;
        $this->editingBeneficiaryId = null;
        $this->resetValidation();
    }

    public function saveEditedBeneficiary(): void
    {
        if (!$this->editingBeneficiaryId) {
            return;
        }

        $this->editBenNationalId = substr(preg_replace('/\D+/', '', $this->editBenNationalId), 0, 9);
        $this->editBenPhone = substr(preg_replace('/\D+/', '', $this->editBenPhone), 0, 10);

        $this->validate([
            'editBenName' => 'required|string|max:140',
            'editBenNationalId' => 'required|digits:9',
            'editBenPhone' => ['required', 'regex:' . SmsService::LOCAL_MOBILE_REGEX],
            'editBenGovernorateId' => 'required|exists:governorates,id',
            'editBenCityId' => 'nullable|exists:cities,id',
            'editBenNeighborhood' => 'nullable|string|max:120',
            'editBenNearestLandmark' => 'nullable|string|max:180',
            'editBenAddress' => 'nullable|string|max:300',
            'editBenFamilySize' => 'required|integer|min:1|max:25',
            'editBenBenefitsCount' => 'required|integer|min:0|max:500',
            'editBenNotes' => 'nullable|string|max:500',
            'editBenIsActive' => 'boolean',
        ], [
            'editBenName.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال اسم الأسرة.' : 'Family name is required.',
            'editBenNationalId.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال رقم هوية رب الأسرة (9 أرقام).' : 'National ID is required.',
            'editBenNationalId.digits' => app()->getLocale() === 'ar' ? 'رقم الهوية يجب أن يتكون من 9 أرقام فقط.' : 'National ID must be 9 digits.',
            'editBenPhone.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال رقم التواصل.' : 'Contact phone is required.',
            'editBenPhone.regex' => SmsService::mobileValidationMessage(),
        ]);

        if (BeneficiaryPool::existsByNationalId($this->editBenNationalId, $this->editingBeneficiaryId)) {
            $this->addError('editBenNationalId', app()->getLocale() === 'ar'
                ? 'رقم هوية رب الأسرة مسجل لأسرة أخرى بالفعل ولا يمكن تكراره.'
                : 'This National ID is already assigned to another family.');
            return;
        }

        $normalizedPhone = SmsService::normalizePalestinianPhone($this->editBenPhone) ?: $this->editBenPhone;
        $ben = BeneficiaryPool::query()->findOrFail($this->editingBeneficiaryId);
        $payload = [
            'full_name_encrypted' => trim($this->editBenName),
            'national_id_encrypted' => $this->editBenNationalId,
            'phone_encrypted' => $normalizedPhone,
            'phone_hash' => BeneficiaryPool::hashPhone($normalizedPhone),
            'governorate_id' => $this->editBenGovernorateId,
            'city_id' => $this->editBenCityId ?: null,
            'address_encrypted' => trim($this->editBenAddress) !== '' ? trim($this->editBenAddress) : null,
            'family_size' => $this->editBenFamilySize,
            'notes' => trim($this->editBenNotes) !== '' ? trim($this->editBenNotes) : null,
            'is_active' => $this->editBenIsActive,
        ];

        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'national_id_hash')) {
            $payload['national_id_hash'] = BeneficiaryPool::hashNationalId($this->editBenNationalId);
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'neighborhood')) {
            $payload['neighborhood'] = trim($this->editBenNeighborhood) !== '' ? trim($this->editBenNeighborhood) : null;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'nearest_landmark')) {
            $payload['nearest_landmark'] = trim($this->editBenNearestLandmark) !== '' ? trim($this->editBenNearestLandmark) : null;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'benefits_count')) {
            $payload['benefits_count'] = $this->editBenBenefitsCount;
        }

        $ben->update($payload);

        ActivityLog::record(
            'beneficiaries',
            'beneficiary.updated',
            "تعديل بيانات الأسرة المرشحة ({$ben->code} — {$ben->full_name_encrypted})",
            "Updated nominated family ({$ben->code})",
            $ben
        );

        $this->closeEditBeneficiaryModal();
        $this->notice = app()->getLocale() === 'ar'
            ? "تم حفظ تعديلات الأسرة ({$ben->code}) بنجاح."
            : "Updated family ({$ben->code}) successfully.";
    }

    public function openImportBeneficiaryModal(): void
    {
        $this->resetValidation();
        $this->benImportFile = null;
        $this->showImportBeneficiaryModal = true;
    }

    public function closeImportBeneficiaryModal(): void
    {
        $this->showImportBeneficiaryModal = false;
        $this->benImportFile = null;
        $this->resetValidation();
    }

    public function importBeneficiariesExcel(SimpleXlsxService $xlsx): void
    {
        $this->validate([
            'benImportFile' => 'required|file|mimes:xlsx,csv,txt|max:10240',
        ], [
            'benImportFile.required' => app()->getLocale() === 'ar' ? 'يرجى اختيار ملف Excel (.xlsx أو .csv).' : 'Please select an Excel (.xlsx or .csv) file.',
            'benImportFile.mimes' => app()->getLocale() === 'ar' ? 'الملف يجب أن يكون بصيغة Excel (.xlsx) أو CSV.' : 'File must be .xlsx or .csv.',
        ]);

        $ext = strtolower($this->benImportFile->getClientOriginalExtension() ?: 'xlsx');
        $rows = $xlsx->parseUploadedFile($this->benImportFile->getRealPath(), $ext);

        if (empty($rows)) {
            $this->addError('benImportFile', app()->getLocale() === 'ar'
                ? 'الملف فارغ أو تعذر قراءة محتواه. يرجى استخدام نموذج Excel المرفق.'
                : 'File is empty or unreadable. Please use the provided Excel template.');
            return;
        }

        // Skip header row if first cell looks like a heading
        $firstCell = mb_strtolower(trim((string) ($rows[0][0] ?? '')));
        if (str_contains($firstCell, 'اسم') || str_contains($firstCell, 'name') || str_contains($firstCell, 'رمز') || str_contains($firstCell, 'code')) {
            array_shift($rows);
        }

        $governorates = Governorate::query()->with('cities')->orderBy('sort_order')->get();
        $defaultGov = $governorates->first();
        $hasBenefitsCol = \Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'benefits_count');
        $hasNationalIdHashCol = \Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'national_id_hash');

        $imported = 0;
        $duplicates = 0;
        $skipped = 0;
        $seenNationalIds = [];

        foreach ($rows as $row) {
            // Support both Template format (starts with Name) and Exported format (starts with Code BEN-...)
            $offset = 0;
            if (isset($row[0]) && preg_match('/^BEN-[A-Z0-9-]+$/i', trim((string) $row[0]))) {
                $offset = 1;
            }

            $name = trim((string) ($row[$offset] ?? ''));
            $nationalIdDigits = preg_replace('/\D+/', '', trim((string) ($row[$offset + 1] ?? '')));
            $phoneRaw = trim((string) ($row[$offset + 2] ?? ''));
            $govText = trim((string) ($row[$offset + 3] ?? ''));
            $cityText = trim((string) ($row[$offset + 4] ?? ''));
            $address = trim((string) ($row[$offset + 5] ?? ''));
            $familySize = max(1, min(25, (int) ($row[$offset + 6] ?? 5) ?: 5));
            $benefitsCount = max(0, (int) ($row[$offset + 7] ?? 0));
            $notes = trim((string) ($row[$offset + 8] ?? ''));
            if ($offset === 1) {
                // Exported sheet has Status at index 9 and Notes at index 10
                $notes = trim((string) ($row[10] ?? ''));
            }

            $phoneDigits = preg_replace('/\D+/', '', $phoneRaw);
            if ($name === '' || strlen($nationalIdDigits) !== 9 || strlen($phoneDigits) < 7) {
                $skipped++;
                continue;
            }

            // Strictly deduplicate by Head of Household National ID (both within file and against DB)
            if (isset($seenNationalIds[$nationalIdDigits]) || BeneficiaryPool::existsByNationalId($nationalIdDigits)) {
                $duplicates++;
                continue;
            }
            $seenNationalIds[$nationalIdDigits] = true;

            $normalizedPhone = SmsService::normalizePalestinianPhone($phoneDigits) ?: $phoneDigits;

            // Match governorate by Arabic name, English name, or code
            $matchedGov = $defaultGov;
            if ($govText !== '') {
                $needle = mb_strtolower($govText);
                $foundGov = $governorates->first(function (Governorate $g) use ($needle) {
                    return mb_strtolower($g->name_ar) === $needle
                        || mb_strtolower($g->name_en) === $needle
                        || mb_strtolower($g->code) === $needle
                        || str_contains(mb_strtolower($g->name_ar), $needle)
                        || str_contains($needle, mb_strtolower($g->name_ar));
                });
                if ($foundGov) {
                    $matchedGov = $foundGov;
                }
            }

            $matchedCityId = null;
            if ($matchedGov && $cityText !== '') {
                $cNeedle = mb_strtolower($cityText);
                $foundCity = $matchedGov->cities->first(function (City $c) use ($cNeedle) {
                    return str_contains(mb_strtolower($c->name_ar), $cNeedle)
                        || str_contains(mb_strtolower($c->name_en), $cNeedle);
                });
                $matchedCityId = $foundCity?->id;
            }

            $govCode = strtoupper($matchedGov?->code ?? 'GAZ');
            $code = 'BEN-' . $govCode . '-' . strtoupper(Str::random(5));
            while (BeneficiaryPool::query()->where('code', $code)->exists()) {
                $code = 'BEN-' . $govCode . '-' . strtoupper(Str::random(5));
            }

            $payload = [
                'code' => $code,
                'full_name_encrypted' => $name,
                'national_id_encrypted' => $nationalIdDigits,
                'phone_encrypted' => $normalizedPhone,
                'phone_hash' => BeneficiaryPool::hashPhone($normalizedPhone),
                'governorate_id' => $matchedGov?->id,
                'city_id' => $matchedCityId,
                'address_encrypted' => $address !== '' ? $address : null,
                'family_size' => $familySize,
                'cooldown_days' => 0,
                'is_verified' => true,
                'is_active' => true,
                'notes' => $notes !== '' ? $notes : null,
            ];
            if ($hasNationalIdHashCol) {
                $payload['national_id_hash'] = BeneficiaryPool::hashNationalId($nationalIdDigits);
            }
            if ($hasBenefitsCol) {
                $payload['benefits_count'] = $benefitsCount;
            }

            BeneficiaryPool::query()->create($payload);
            $imported++;
        }

        ActivityLog::record(
            'beneficiaries',
            'beneficiaries.imported',
            "استيراد ({$imported}) أسرة مرشحة من ملف Excel (مكررة بالهوية: {$duplicates}، غير مكتملة: {$skipped})",
            "Imported {$imported} nominated families from Excel (duplicates: {$duplicates}, skipped: {$skipped})"
        );

        $this->closeImportBeneficiaryModal();
        $summaryParts = [];
        if ($duplicates > 0) {
            $summaryParts[] = app()->getLocale() === 'ar' ? "تخطي ({$duplicates}) أسرة مكررة برقم الهوية" : "skipped {$duplicates} duplicate National ID(s)";
        }
        if ($skipped > 0) {
            $summaryParts[] = app()->getLocale() === 'ar' ? "تخطي ({$skipped}) صف غير مكتمل" : "skipped {$skipped} incomplete row(s)";
        }
        $extra = !empty($summaryParts) ? (' — ' . implode('، ', $summaryParts)) : '';
        $this->notice = app()->getLocale() === 'ar'
            ? "تم استيراد ({$imported}) أسرة مرشحة بنجاح{$extra}."
            : "Imported {$imported} nominated families{$extra}.";
    }

    public function updatedLogSearch(): void
    {
        $this->resetPage();
    }

    public function updatedLogCategory(): void
    {
        $this->resetPage();
    }

    public function updatedLogRole(): void
    {
        $this->resetPage();
    }

    public function resetCategoryFilters(): void
    {
        $this->catSearch = '';
        $this->catFilterScope = 'all';
    }

    public function openCreateCategoryModal(string $defaultScope = Category::SCOPE_SINGLE_ITEM): void
    {
        $this->resetValidation();
        $this->editingCategoryId = null;
        $this->catNameAr = '';
        $this->catNameEn = '';
        $this->catScope = in_array($defaultScope, [Category::SCOPE_SINGLE_ITEM, Category::SCOPE_BASKET, Category::SCOPE_BOTH], true)
            ? $defaultScope
            : Category::SCOPE_SINGLE_ITEM;
        $this->catIcon = $this->catScope === Category::SCOPE_BASKET ? '🎁' : '📦';
        $this->catSortOrder = ((int) Category::query()->max('sort_order')) + 1;
        $this->catIsActive = true;
        $this->showCategoryModal = true;
    }

    public function openEditCategoryModal(int $id): void
    {
        $cat = Category::query()->find($id);
        if (!$cat) {
            return;
        }
        $this->resetValidation();
        $this->editingCategoryId = $cat->id;
        $this->catNameAr = (string) $cat->name_ar;
        $this->catNameEn = (string) $cat->name_en;
        $this->catScope = (string) ($cat->scope ?? Category::SCOPE_BOTH);
        $this->catIcon = (string) ($cat->icon ?: '📦');
        $this->catSortOrder = (int) ($cat->sort_order ?? 10);
        $this->catIsActive = (bool) $cat->is_active;
        $this->showCategoryModal = true;
    }

    public function closeCategoryModal(): void
    {
        $this->showCategoryModal = false;
        $this->editingCategoryId = null;
        $this->resetValidation();
    }

    public function saveCategory(): void
    {
        $this->validate([
            'catNameAr' => 'required|string|max:120',
            'catNameEn' => 'required|string|max:120',
            'catScope' => 'required|in:single_item,basket,both',
            'catIcon' => 'nullable|string|max:16',
            'catSortOrder' => 'required|integer|min:0|max:999',
            'catIsActive' => 'boolean',
        ], [
            'catNameAr.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال اسم التصنيف بالعربية.' : 'Arabic category name is required.',
            'catNameEn.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال اسم التصنيف بالإنجليزية.' : 'English category name is required.',
        ]);

        $payload = [
            'name_ar' => trim($this->catNameAr),
            'name_en' => trim($this->catNameEn),
            'icon' => trim($this->catIcon) ?: ($this->catScope === Category::SCOPE_BASKET ? '🎁' : '📦'),
            'sort_order' => $this->catSortOrder,
            'is_active' => $this->catIsActive,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('categories', 'scope')) {
            $payload['scope'] = $this->catScope;
        }

        if ($this->editingCategoryId) {
            $cat = Category::query()->findOrFail($this->editingCategoryId);
            $cat->update($payload);
            ActivityLog::record(
                'items',
                'category.updated',
                "تعديل التصنيف ({$cat->name_ar})",
                "Updated category ({$cat->name_en})",
                $cat
            );
            $msg = app()->getLocale() === 'ar'
                ? "تم تحديث التصنيف ({$cat->name_ar}) بنجاح."
                : "Updated category ({$cat->name_en}) successfully.";
        } else {
            $baseSlug = Str::slug($this->catNameEn) ?: 'cat-' . Str::random(5);
            $slug = $baseSlug;
            while (Category::query()->where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            }
            $payload['slug'] = $slug;
            $cat = Category::query()->create($payload);
            ActivityLog::record(
                'items',
                'category.created',
                "إضافة تصنيف جديد ({$cat->name_ar})",
                "Created category ({$cat->name_en})",
                $cat
            );
            $msg = app()->getLocale() === 'ar'
                ? "تمت إضافة التصنيف الجديد ({$cat->name_ar}) بنجاح."
                : "Created category ({$cat->name_en}) successfully.";
        }

        $this->closeCategoryModal();
        $this->notice = $msg;
    }

    public function toggleCategoryActive(int $id): void
    {
        $cat = Category::query()->find($id);
        if (!$cat) {
            return;
        }
        $cat->update(['is_active' => !$cat->is_active]);
        ActivityLog::record(
            'items',
            'category.toggled',
            "تغيير حالة التصنيف ({$cat->name_ar}) إلى: " . ($cat->is_active ? 'مفعّل' : 'مخفي'),
            "Toggled category ({$cat->name_en})",
            $cat
        );
    }

    public function deleteCategory(int $id): void
    {
        $cat = Category::query()->withCount('items')->find($id);
        if (!$cat) {
            return;
        }
        if ($cat->items_count > 0) {
            $this->notice = app()->getLocale() === 'ar'
                ? "لا يمكن حذف التصنيف ({$cat->name_ar}) لوجود ({$cat->items_count}) صنف/سلة مرتبطة به. يمكنك إخفاؤه أو نقل عناصره أولاً."
                : "Cannot delete category ({$cat->name_en}) because it has {$cat->items_count} linked item(s).";
            return;
        }

        $name = $cat->name_ar;
        $cat->delete();
        ActivityLog::record('items', 'category.deleted', "حذف التصنيف ({$name})", "Deleted category ({$name})");
        $this->notice = app()->getLocale() === 'ar'
            ? "تم حذف التصنيف ({$name}) بنجاح."
            : "Deleted category ({$name}).";
    }

    public function resetLogFilters(): void
    {
        $this->logSearch = '';
        $this->logCategory = 'all';
        $this->logRole = 'all';
        $this->resetPage();
    }

    public function updatedUserSearch(): void
    {
        $this->selectedUserIds = [];
        $this->resetPage();
    }

    public function updatedUserFilterRole(): void
    {
        $this->selectedUserIds = [];
        $this->resetPage();
    }

    public function updatedUserFilterStatus(): void
    {
        $this->selectedUserIds = [];
        $this->resetPage();
    }

    public function resetUserFilters(): void
    {
        $this->userSearch = '';
        $this->userFilterRole = 'all';
        $this->userFilterStatus = 'all';
        $this->selectedUserIds = [];
        $this->resetPage();
    }

    public function clearSelectedUsers(): void
    {
        $this->selectedUserIds = [];
        $this->bulkUserStatus = '';
    }

    public function openCreateUserModal(): void
    {
        $this->resetValidation();
        $this->editingUserId = null;
        $this->userName = '';
        $this->userEmail = '';
        $this->userPassword = '';
        $this->userRole = User::ROLE_DISTRIBUTOR;
        $this->userPhone = '';
        $this->userOrgName = '';
        $this->userGovernorateId = null;
        $this->userIsActive = true;
        $this->showUserModal = true;
    }

    public function openEditUserModal(int $userId): void
    {
        $user = User::query()->find($userId);
        if (!$user) {
            return;
        }
        $this->resetValidation();
        $this->editingUserId = $user->id;
        $this->userName = $user->name;
        $this->userEmail = $user->email;
        $this->userPassword = '';
        $this->userRole = $user->role;
        $this->userPhone = $user->phone ? SmsService::toLocalPalestinianMobile($user->phone) : '';
        $this->userOrgName = (string) ($user->organization_name ?? '');
        $this->userGovernorateId = $user->governorate_id;
        $this->userIsActive = (bool) $user->is_active;
        $this->showUserModal = true;
    }

    public function closeUserModal(): void
    {
        $this->showUserModal = false;
        $this->editingUserId = null;
        $this->userPassword = '';
        $this->resetValidation();
    }

    public function saveUser(): void
    {
        $isEditing = $this->editingUserId !== null;
        $this->userPhone = trim($this->userPhone) !== '' ? substr(preg_replace('/\D+/', '', $this->userPhone), 0, 10) : '';

        $rules = [
            'userName' => 'required|string|max:120',
            'userEmail' => [
                'required',
                'email',
                'max:150',
                Rule::unique('users', 'email')->ignore($this->editingUserId),
            ],
            'userRole' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_ORGANIZATION, User::ROLE_DISTRIBUTOR, User::ROLE_CUSTOMER])],
            'userPhone' => ['nullable', 'regex:' . SmsService::LOCAL_MOBILE_REGEX],
            'userOrgName' => 'nullable|string|max:160',
            'userGovernorateId' => 'nullable|exists:governorates,id',
            'userIsActive' => 'boolean',
            'userPassword' => $isEditing ? 'nullable|string|min:6|max:100' : 'required|string|min:6|max:100',
        ];

        $this->validate($rules, [
            'userPhone.regex' => SmsService::mobileValidationMessage(),
        ]);

        // Prevent current admin from demoting or deactivating their own account
        if ($isEditing && $this->editingUserId === auth()->id()) {
            $this->userRole = User::ROLE_ADMIN;
            $this->userIsActive = true;
        }

        $payload = [
            'name' => trim($this->userName),
            'email' => strtolower(trim($this->userEmail)),
            'role' => $this->userRole,
            'phone' => trim($this->userPhone) !== '' ? trim($this->userPhone) : null,
            'organization_name' => trim($this->userOrgName) !== '' ? trim($this->userOrgName) : null,
            'governorate_id' => $this->userGovernorateId ?: null,
            'is_active' => $this->userIsActive,
        ];

        if (trim($this->userPassword) !== '') {
            $payload['password'] = Hash::make($this->userPassword);
        }

        if ($isEditing) {
            $user = User::query()->findOrFail($this->editingUserId);
            $user->update($payload);
            ActivityLog::record(
                'users',
                'user.updated',
                "تعديل بيانات وصلاحيات المستخدم: {$user->name} ({$user->role})",
                "Updated user account & permissions: {$user->name} ({$user->role})",
                $user
            );
            $this->notice = app()->getLocale() === 'ar'
                ? "تم تحديث حساب المستخدم ({$user->name}) بنجاح."
                : "Updated user ({$user->name}) successfully.";
        } else {
            $payload['locale'] = app()->getLocale();
            $user = User::query()->create($payload);
            ActivityLog::record(
                'users',
                'user.created',
                "إنشاء حساب مستخدم جديد: {$user->name} ({$user->email}) — الصلاحية: {$user->role}",
                "Created new user: {$user->name} ({$user->email}) — role: {$user->role}",
                $user
            );
            $this->notice = app()->getLocale() === 'ar'
                ? "تم إنشاء حساب المستخدم ({$user->name}) بنجاح."
                : "Created user ({$user->name}) successfully.";
        }

        $this->closeUserModal();
    }

    public function updateUserRole(int $userId, string $newRole): void
    {
        if (!in_array($newRole, [User::ROLE_ADMIN, User::ROLE_ORGANIZATION, User::ROLE_DISTRIBUTOR, User::ROLE_CUSTOMER], true)) {
            return;
        }
        if ($userId === auth()->id()) {
            $this->notice = app()->getLocale() === 'ar'
                ? 'لا يمكنك تغيير صلاحية حسابك الحالي.'
                : 'You cannot change your own role.';
            return;
        }

        $user = User::query()->find($userId);
        if (!$user || $user->role === $newRole) {
            return;
        }

        $oldRole = $user->role;
        $user->update(['role' => $newRole]);

        ActivityLog::record(
            'users',
            'user.role_changed',
            "تغيير صلاحية المستخدم ({$user->name}) من {$oldRole} إلى {$newRole}",
            "Changed role for {$user->name} from {$oldRole} to {$newRole}",
            $user
        );

        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديث صلاحية ({$user->name}) بنجاح."
            : "Updated role for ({$user->name}).";
    }

    public function toggleUserActive(int $userId): void
    {
        if ($userId === auth()->id()) {
            $this->notice = app()->getLocale() === 'ar'
                ? 'لا يمكنك إيقاف حسابك الحالي.'
                : 'You cannot deactivate your own account.';
            return;
        }

        $user = User::query()->find($userId);
        if (!$user) {
            return;
        }

        $newState = !$user->is_active;
        $user->update(['is_active' => $newState]);

        ActivityLog::record(
            'users',
            'user.status_toggled',
            "تغيير حالة حساب ({$user->name}) إلى: " . ($newState ? 'نشط' : 'موقوف'),
            "Changed account status for {$user->name} to " . ($newState ? 'active' : 'inactive'),
            $user
        );

        $this->notice = app()->getLocale() === 'ar'
            ? ($newState ? "تم تفعيل حساب ({$user->name})." : "تم إيقاف حساب ({$user->name}).")
            : ($newState ? "Activated ({$user->name})." : "Deactivated ({$user->name}).");
    }

    public function applyBulkUserStatus(): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $this->selectedUserIds), fn (int $id) => $id !== auth()->id())));
        if (empty($ids) || !in_array($this->bulkUserStatus, ['active', 'inactive'], true)) {
            $this->notice = app()->getLocale() === 'ar'
                ? 'يرجى تحديد مستخدم واحد على الأقل واختيار الحالة.'
                : 'Please select at least one user and a target status.';
            return;
        }

        $isActive = $this->bulkUserStatus === 'active';
        $updated = User::query()->whereIn('id', $ids)->update(['is_active' => $isActive]);

        ActivityLog::record(
            'users',
            'user.bulk_status_changed',
            "تحديث جماعي لحالة ({$updated}) حساب مستخدم إلى: " . ($isActive ? 'نشط' : 'موقوف'),
            "Bulk updated {$updated} user accounts to " . ($isActive ? 'active' : 'inactive')
        );

        $this->clearSelectedUsers();
        $this->notice = app()->getLocale() === 'ar'
            ? "تم تحديث حالة ({$updated}) مستخدم بنجاح."
            : "Updated status for {$updated} users.";
    }

    public function deleteUser(int $userId): void
    {
        if ($userId === auth()->id()) {
            $this->notice = app()->getLocale() === 'ar'
                ? 'لا يمكنك حذف حسابك الحالي.'
                : 'You cannot delete your own account.';
            return;
        }

        $user = User::query()->find($userId);
        if (!$user) {
            return;
        }

        $hasHistory = $user->orders()->exists()
            || $user->assignedDeliveries()->exists()
            || $user->organizationBatches()->exists();
        if ($hasHistory) {
            $this->notice = app()->getLocale() === 'ar'
                ? "لا يمكن حذف حساب ({$user->name}) نهائياً لوجود طلبات أو دفعات مرتبطة به. يمكنك إيقاف الحساب بدلاً من الحذف."
                : "Cannot delete ({$user->name}) because orders or batches are linked to this account. Deactivate it instead.";
            return;
        }

        $name = $user->name;
        $email = $user->email;
        $user->delete();

        ActivityLog::record(
            'users',
            'user.deleted',
            "حذف حساب المستخدم: {$name} ({$email})",
            "Deleted user account: {$name} ({$email})"
        );

        $this->notice = app()->getLocale() === 'ar'
            ? "تم حذف حساب المستخدم ({$name}) بنجاح."
            : "Deleted user ({$name}) successfully.";
    }

    public function updatedContactSearch(): void
    {
        $this->resetPage();
    }

    public function updatedContactFilterType(): void
    {
        $this->resetPage();
    }

    public function resetContactFilters(): void
    {
        $this->contactSearch = '';
        $this->contactFilterType = 'all';
        $this->resetPage();
    }

    public function openContactModal(int $id): void
    {
        $this->resetValidation();
        $this->viewingContactId = $id;
        $this->contactReplyBody = '';
    }

    public function closeContactModal(): void
    {
        $this->viewingContactId = null;
        $this->contactReplyBody = '';
        $this->resetValidation();
    }

    public function sendContactReply(): void
    {
        if (!$this->viewingContactId) {
            return;
        }

        $this->validate([
            'contactReplyBody' => 'required|string|min:3|max:3000',
        ], [
            'contactReplyBody.required' => app()->getLocale() === 'ar' ? 'يرجى كتابة نص الرد قبل الإرسال.' : 'Please write a reply message before sending.',
            'contactReplyBody.min' => app()->getLocale() === 'ar' ? 'يجب أن يحتوي الرد على 3 أحرف على الأقل.' : 'Reply must be at least 3 characters.',
        ]);

        $ticket = ContactMessage::query()->find($this->viewingContactId);
        if (!$ticket) {
            $this->closeContactModal();
            return;
        }

        $replyText = trim($this->contactReplyBody);

        try {
            Mail::to($ticket->email)->send(new ContactTicketReplyMail(
                $ticket,
                $replyText,
                auth()->user()?->name
            ));
        } catch (\Throwable $e) {
            report($e);
            $this->notice = app()->getLocale() === 'ar'
                ? 'تعذر إرسال البريد الإلكتروني حالياً. يرجى التحقق من إعدادات البريد في النظام.'
                : 'Could not send email right now. Please check mail configuration.';
            return;
        }

        if ($ticket->status !== 'resolved') {
            $ticket->update(['status' => 'resolved']);
        }
        \Illuminate\Support\Facades\Cache::forget('hadeyati_admin_sidebar_badges');

        ActivityLog::record(
            'contacts',
            'contact.replied',
            "إرسال رد عبر البريد الإلكتروني على تذكرة التواصل ({$ticket->ticket_number}) إلى {$ticket->email}",
            "Sent email reply to contact ticket ({$ticket->ticket_number}) at {$ticket->email}",
            $ticket
        );

        $emailSentTo = $ticket->email;
        $ticketNo = $ticket->ticket_number;
        $this->closeContactModal();

        $this->notice = app()->getLocale() === 'ar'
            ? "تم إرسال الرد بنجاح إلى البريد الإلكتروني ({$emailSentTo}) للتذكرة رقم {$ticketNo}."
            : "Reply sent successfully to ({$emailSentTo}) for ticket #{$ticketNo}.";
    }

    public function render()
    {
        $nisRate = \App\Services\CurrencyService::ILS_RATE;
        $tab = $this->activeTab;

        // 1. Overview KPIs & Counters (ONLY loaded on 'overview' tab)
        $revenueUsd = 0.0;
        $undeliveredOrdersCount = 0;
        $pendingOrgCampaignsCount = 0;
        $undeliveredBlindOrdersCount = 0;
        $kpis = [
            'paid_orders' => 0,
            'revenue_nis' => 0.0,
            'delivered_otp' => 0,
            'delivered_exception' => 0,
            'beneficiaries' => 0,
            'org_batches' => 0,
            'new_tickets' => 0,
        ];

        if ($tab === 'overview') {
            $revenueUsd = (float) Order::query()
                ->where('payment_status', 'paid')
                ->where('delivery_status', '!=', 'cancelled')
                ->sum('total_usd');

            $undeliveredOrdersCount = Order::query()
                ->whereNull('organization_batch_id')
                ->where('payment_status', 'paid')
                ->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception', 'cancelled'])
                ->count();

            $pendingOrgCampaignsCount = OrganizationBatch::query()
                ->whereNotIn('status', ['completed', 'draft'])
                ->count();

            $undeliveredBlindOrdersCount = Order::query()
                ->where('payment_status', 'paid')
                ->where('fulfillment_mode', 'blind_pool')
                ->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception', 'cancelled'])
                ->count();

            $kpis = [
                'paid_orders' => Order::query()->where('payment_status', 'paid')->where('delivery_status', '!=', 'cancelled')->count(),
                'revenue_nis' => round($revenueUsd * $nisRate, 2),
                'delivered_otp' => Order::query()->where('delivery_status', 'delivered_otp')->count(),
                'delivered_exception' => Order::query()->where('delivery_status', 'delivered_exception')->count(),
                'beneficiaries' => BeneficiaryPool::query()->where('is_verified', true)->where('is_active', true)->count(),
                'org_batches' => OrganizationBatch::query()->count(),
                'new_tickets' => ContactMessage::query()->where('status', 'new')->count(),
            ];
        }

        // 2. Baskets tab (ONLY loaded on 'baskets' tab)
        $basketsList = collect();
        $basketCategories = collect();
        $presetItems = collect();
        if ($tab === 'baskets') {
            $basketsQuery = Item::query()
                ->with(['category', 'basketItems'])
                ->whereIn('type', ['basket', 'custom_basket'])
                ->orderBy('sort_order');

            if ($this->basketFilterCategoryId) {
                $basketsQuery->where('category_id', $this->basketFilterCategoryId);
            }
            if (trim($this->basketSearch) !== '') {
                $term = '%' . trim($this->basketSearch) . '%';
                $basketsQuery->where(function ($q) use ($term) {
                    $q->where('name_ar', 'like', $term)->orWhere('name_en', 'like', $term);
                });
            }

            $basketsList = $basketsQuery->get()->filter(function (Item $b) use ($nisRate) {
                $priceNis = (float) $b->price_usd * $nisRate;
                return match ($this->basketFilterPrice) {
                    'under_150' => $priceNis < 150,
                    '150_250' => $priceNis >= 150 && $priceNis <= 250,
                    'over_250' => $priceNis > 250,
                    default => true,
                };
            })->values();

            $basketCategories = Category::query()->forBaskets()->orderBy('sort_order')->get();
            if ($this->showBasketModal) {
                $presetItems = Item::query()->where('is_active', true)->orderBy('sort_order')->get();
            }
        }

        // 3. Catalog (Single Items) tab (ONLY loaded on 'catalog' tab)
        $singleItemsList = collect();
        $singleItemCategories = collect();
        if ($tab === 'catalog') {
            $singleItemsQuery = Item::query()
                ->with('category')
                ->where('type', 'single_item')
                ->orderByDesc('id');

            $selectedCatIds = array_values(array_unique(array_filter(array_map('intval', $this->itemFilterCategoryIds))));
            if (!empty($selectedCatIds)) {
                $singleItemsQuery->whereIn('category_id', $selectedCatIds);
            } elseif ($this->itemFilterCategoryId) {
                $singleItemsQuery->where('category_id', $this->itemFilterCategoryId);
            }
            if ($this->itemFilterStatus === 'available') {
                $singleItemsQuery->where('is_active', true);
            } elseif ($this->itemFilterStatus === 'hidden') {
                $singleItemsQuery->where('is_active', false);
            }
            if (trim($this->itemSearch) !== '') {
                $term = '%' . trim($this->itemSearch) . '%';
                $singleItemsQuery->where(function ($q) use ($term) {
                    $q->where('name_ar', 'like', $term)
                      ->orWhere('name_en', 'like', $term)
                      ->orWhere('unit_size_ar', 'like', $term)
                      ->orWhere('unit_size_en', 'like', $term)
                      ->orWhereHas('category', function ($cq) use ($term) {
                          $cq->where('name_ar', 'like', $term)->orWhere('name_en', 'like', $term);
                      });
                });
            }

            $singleItemsList = $singleItemsQuery->paginate(10);
            $singleItemCategories = Category::query()
                ->forSingleItems()
                ->withCount(['items' => fn ($q) => $q->where('type', 'single_item')])
                ->orderBy('sort_order')
                ->get();
        }

        // 4. Viewing Order Modal (ONLY when modal open)
        $viewingOrder = $this->viewingOrderId
            ? Order::query()
                ->with(['governorate', 'city', 'pickupPoint', 'distributor', 'donor', 'beneficiary.governorate', 'batch', 'items', 'packaging', 'verification'])
                ->find($this->viewingOrderId)
            : null;

        // 5. Blind Orders tab
        $paginatedBlindOrders = null;
        if ($tab === 'blind-orders') {
            $blindQuery = Order::query()
                ->with(['governorate', 'distributor', 'beneficiary.governorate', 'verification', 'items.item'])
                ->where('fulfillment_mode', 'blind_pool');

            if (trim($this->orderSearch) !== '') {
                $term = '%' . trim($this->orderSearch) . '%';
                $blindQuery->where(function ($q) use ($term) {
                    $q->where('order_number', 'like', $term)
                      ->orWhere('donor_name', 'like', $term)
                      ->orWhere('donor_email', 'like', $term);
                });
            }
            if ($this->orderFilterGovernorateId) {
                $blindQuery->where('governorate_id', $this->orderFilterGovernorateId);
            }
            if ($this->orderFilterStatus === 'unassigned') {
                $blindQuery->whereNull('beneficiary_pool_id');
            } elseif ($this->orderFilterStatus === 'pending') {
                $blindQuery->where('delivery_status', 'pending');
            } elseif ($this->orderFilterStatus === 'with_distributor') {
                $blindQuery->whereIn('delivery_status', ['assigned', 'out_for_delivery']);
            } elseif ($this->orderFilterStatus === 'delivered') {
                $blindQuery->whereIn('delivery_status', ['delivered_otp', 'delivered_exception']);
            }

            match ($this->orderSortBy) {
                'oldest' => $blindQuery->orderBy('id', 'asc'),
                'total_desc' => $blindQuery->orderBy('total_usd', 'desc'),
                'total_asc' => $blindQuery->orderBy('total_usd', 'asc'),
                default => $blindQuery->orderByRaw('CASE WHEN beneficiary_pool_id IS NULL THEN 0 ELSE 1 END')->latest(),
            };

            $paginatedBlindOrders = $blindQuery->paginate(15);
        }

        // 6. Active Beneficiaries dropdown (ONLY needed on 'orders' and 'blind-orders')
        $allActiveBeneficiaries = in_array($tab, ['orders', 'blind-orders'], true)
            ? BeneficiaryPool::query()->with('governorate')->where('is_active', true)->orderBy('governorate_id')->get()
            : collect();

        // 7. Individual Orders tab (ONLY loaded on 'orders' tab)
        $paginatedOrders = null;
        if ($tab === 'orders') {
            $ordersQuery = Order::query()
                ->with(['governorate', 'distributor', 'verification', 'items.item'])
                ->whereNull('organization_batch_id');

            if (trim($this->orderSearch) !== '') {
                $term = '%' . trim($this->orderSearch) . '%';
                $ordersQuery->where(function ($q) use ($term) {
                    $q->where('order_number', 'like', $term)
                      ->orWhere('donor_name', 'like', $term)
                      ->orWhere('donor_email', 'like', $term);
                });
            }
            if ($this->orderFilterGovernorateId) {
                $ordersQuery->where('governorate_id', $this->orderFilterGovernorateId);
            }
            if ($this->orderFilterStatus === 'pending') {
                $ordersQuery->where('delivery_status', 'pending');
            } elseif ($this->orderFilterStatus === 'with_distributor') {
                $ordersQuery->whereIn('delivery_status', ['assigned', 'out_for_delivery']);
            } elseif ($this->orderFilterStatus === 'delivered') {
                $ordersQuery->whereIn('delivery_status', ['delivered_otp', 'delivered_exception']);
            }

            match ($this->orderSortBy) {
                'oldest' => $ordersQuery->orderBy('id', 'asc'),
                'total_desc' => $ordersQuery->orderBy('total_usd', 'desc'),
                'total_asc' => $ordersQuery->orderBy('total_usd', 'asc'),
                default => $ordersQuery->latest(),
            };

            $paginatedOrders = $ordersQuery->paginate(15);
        }

        // 8. Activity Logs tab
        $activityLogs = null;
        if ($tab === 'activity-logs' && \Illuminate\Support\Facades\Schema::hasTable('activity_logs')) {
            $logsQuery = ActivityLog::query()->latest('created_at');
            if ($this->logCategory !== 'all') {
                $logsQuery->where('category', $this->logCategory);
            }
            if ($this->logRole !== 'all') {
                $logsQuery->where('actor_role', $this->logRole);
            }
            if (trim($this->logSearch) !== '') {
                $term = '%' . trim($this->logSearch) . '%';
                $logsQuery->where(function ($q) use ($term) {
                    $q->where('description_ar', 'like', $term)
                      ->orWhere('description_en', 'like', $term)
                      ->orWhere('actor_name', 'like', $term)
                      ->orWhere('action', 'like', $term)
                      ->orWhere('ip_address', 'like', $term);
                });
            }
            $activityLogs = $logsQuery->paginate(20);
        }

        // 9. Beneficiaries tab
        $paginatedBeneficiaries = null;
        if ($tab === 'beneficiaries') {
            $benQuery = BeneficiaryPool::query()->with(['governorate', 'city']);
            if ($this->benFilterGovernorateId) {
                $benQuery->where('governorate_id', $this->benFilterGovernorateId);
            }
            if ($this->benFilterStatus === 'active') {
                $benQuery->where('is_active', true);
            } elseif ($this->benFilterStatus === 'paused') {
                $benQuery->where('is_active', false);
            }

            $hasBenefitsCol = \Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'benefits_count');
            match ($this->benSortBy) {
                'most_benefited' => $hasBenefitsCol ? $benQuery->orderByDesc('benefits_count') : $benQuery->latest(),
                'newest' => $benQuery->latest(),
                'largest_family' => $benQuery->orderByDesc('family_size'),
                default => $hasBenefitsCol ? $benQuery->orderBy('benefits_count', 'asc')->latest() : $benQuery->latest(),
            };

            $searchNeedle = mb_strtolower(trim($this->benSearch));
            if ($searchNeedle !== '') {
                $matched = $benQuery->get()->filter(function (BeneficiaryPool $b) use ($searchNeedle) {
                    $haystack = mb_strtolower(implode(' ', [
                        (string) $b->code,
                        (string) $b->full_name_encrypted,
                        (string) $b->national_id_encrypted,
                        (string) $b->phone_encrypted,
                        (string) $b->address_encrypted,
                        (string) $b->notes,
                        (string) ($b->governorate?->name_ar ?? ''),
                        (string) ($b->governorate?->name_en ?? ''),
                        (string) ($b->city?->name_ar ?? ''),
                        (string) ($b->city?->name_en ?? ''),
                    ]));
                    return str_contains($haystack, $searchNeedle);
                })->values();

                $perPage = 15;
                $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
                $paginatedBeneficiaries = new \Illuminate\Pagination\LengthAwarePaginator(
                    $matched->forPage($currentPage, $perPage)->values(),
                    $matched->count(),
                    $perPage,
                    $currentPage,
                    ['path' => request()->url(), 'query' => request()->query()]
                );
            } else {
                $paginatedBeneficiaries = $benQuery->paginate(15);
            }
        }

        // 10. Users tab
        $paginatedUsers = null;
        $userRoleCounts = [];
        if ($tab === 'users') {
            $usersQuery = User::query()->with('governorate')->latest('id');
            if ($this->userFilterRole !== 'all') {
                $usersQuery->where('role', $this->userFilterRole);
            }
            if ($this->userFilterStatus === 'active') {
                $usersQuery->where('is_active', true);
            } elseif ($this->userFilterStatus === 'inactive') {
                $usersQuery->where('is_active', false);
            }
            if (trim($this->userSearch) !== '') {
                $term = '%' . trim($this->userSearch) . '%';
                $usersQuery->where(function ($q) use ($term) {
                    $q->where('name', 'like', $term)
                      ->orWhere('email', 'like', $term)
                      ->orWhere('phone', 'like', $term)
                      ->orWhere('organization_name', 'like', $term);
                });
            }
            $paginatedUsers = $usersQuery->paginate(15);
            $userRoleCounts = [
                'all' => User::query()->count(),
                'admin' => User::query()->where('role', User::ROLE_ADMIN)->count(),
                'organization' => User::query()->where('role', User::ROLE_ORGANIZATION)->count(),
                'distributor' => User::query()->where('role', User::ROLE_DISTRIBUTOR)->count(),
                'customer' => User::query()->where('role', User::ROLE_CUSTOMER)->count(),
            ];
        }

        // 11. Categories tab
        $managedCategories = collect();
        if ($tab === 'categories') {
            $catsQuery = Category::query()->withCount('items')->orderBy('sort_order')->orderBy('id');
            if ($this->catFilterScope !== 'all' && \Illuminate\Support\Facades\Schema::hasColumn('categories', 'scope')) {
                $catsQuery->where('scope', $this->catFilterScope);
            }
            if (trim($this->catSearch) !== '') {
                $term = '%' . trim($this->catSearch) . '%';
                $catsQuery->where(function ($q) use ($term) {
                    $q->where('name_ar', 'like', $term)->orWhere('name_en', 'like', $term);
                });
            }
            $managedCategories = $catsQuery->get();
        }

        // 12. Incomplete Orders tab
        $paginatedIncompleteOrders = null;
        $viewingIncompleteOrder = null;
        if ($tab === 'incomplete-orders' && \Illuminate\Support\Facades\Schema::hasTable('cart_items')) {
            $incQuery = CartItem::query()
                ->with(['user', 'item'])
                ->where('status', CartItem::STATUS_UNPAID)
                ->latest('updated_at');

            if (trim($this->incSearch) !== '') {
                $term = '%' . trim($this->incSearch) . '%';
                $incQuery->where(function ($q) use ($term) {
                    $q->where('customer_email', 'like', $term)
                      ->orWhereHas('user', fn ($u) => $u->where('name', 'like', $term)->orWhere('email', 'like', $term)->orWhere('phone', 'like', $term))
                      ->orWhereHas('item', fn ($i) => $i->where('name_ar', 'like', $term)->orWhere('name_en', 'like', $term));
                });
            }

            $paginatedIncompleteOrders = $incQuery->paginate(15);

            if ($this->viewingIncompleteId) {
                $viewingIncompleteOrder = CartItem::query()
                    ->with(['user', 'item'])
                    ->find($this->viewingIncompleteId);
            }
        }

        // 13 & 14. Organization Campaigns & Campaign Beneficiaries tabs
        // Both start with Organization Cards -> then show ONLY that selected organization's campaigns or beneficiaries
        $campaignOrganizations = collect();
        $selectedCampaignOrg = null;
        $paginatedCampaigns = null;
        $paginatedCampaignBeneficiaries = null;
        $allCampaignsForFilter = collect();

        if (in_array($tab, ['campaigns', 'campaign-beneficiaries'], true)) {
            if ($this->selectedCampaignOrgId) {
                $selectedCampaignOrg = User::query()
                    ->with('governorate')
                    ->where('role', User::ROLE_ORGANIZATION)
                    ->find($this->selectedCampaignOrgId);

                if (!$selectedCampaignOrg) {
                    $this->selectedCampaignOrgId = null;
                }
            }

            if (!$selectedCampaignOrg) {
                $orgsQuery = User::query()
                    ->with('governorate')
                    ->where('role', User::ROLE_ORGANIZATION)
                    ->withCount([
                        'organizationBatches as total_campaigns_count',
                        'organizationBatches as active_campaigns_count' => fn ($q) => $q->whereNotIn('status', ['completed', 'draft']),
                        'organizationBatches as completed_campaigns_count' => fn ($q) => $q->where('status', 'completed'),
                        'organizationBatches as draft_campaigns_count' => fn ($q) => $q->where('status', 'draft'),
                    ])
                    ->withSum('organizationBatches as total_recipients_sum', 'total_recipients')
                    ->withSum('organizationBatches as total_amount_usd_sum', 'total_amount_usd')
                    ->orderByDesc('active_campaigns_count')
                    ->orderByDesc('total_campaigns_count')
                    ->orderBy('name');

                if (trim($this->campOrgSearch) !== '') {
                    $term = '%' . trim($this->campOrgSearch) . '%';
                    $orgsQuery->where(function ($q) use ($term) {
                        $q->where('name', 'like', $term)
                          ->orWhere('organization_name', 'like', $term)
                          ->orWhere('email', 'like', $term)
                          ->orWhere('phone', 'like', $term);
                    });
                }

                $campaignOrganizations = $orgsQuery->get();
            } elseif ($tab === 'campaigns') {
                $campQuery = OrganizationBatch::query()
                    ->with(['organization', 'governorate', 'orders.items', 'orders.governorate'])
                    ->where('organization_id', $selectedCampaignOrg->id)
                    ->latest();

                if ($this->campFilterStatus === 'draft') {
                    $campQuery->where('status', 'draft');
                } elseif ($this->campFilterStatus === 'pending_payment') {
                    $campQuery->where('status', '!=', 'draft')->where('payment_status', '!=', 'paid');
                } elseif ($this->campFilterStatus === 'in_progress') {
                    $campQuery->whereIn('status', ['ready_for_distribution', 'in_progress'])->where('payment_status', 'paid');
                } elseif ($this->campFilterStatus === 'completed') {
                    $campQuery->where('status', 'completed');
                }

                if (trim($this->campSearch) !== '') {
                    $term = '%' . trim($this->campSearch) . '%';
                    $campQuery->where(function ($q) use ($term) {
                        $q->where('title', 'like', $term)
                          ->orWhere('batch_code', 'like', $term);
                    });
                }

                $paginatedCampaigns = $campQuery->paginate(12);
            } elseif ($tab === 'campaign-beneficiaries') {
                $allCampaignsForFilter = OrganizationBatch::query()
                    ->where('organization_id', $selectedCampaignOrg->id)
                    ->where('status', '!=', 'draft')
                    ->latest()
                    ->get(['id', 'title', 'batch_code']);

                $cbQuery = Order::query()
                    ->with(['batch.organization', 'governorate', 'distributor', 'beneficiary', 'items.item'])
                    ->whereNotNull('organization_batch_id')
                    ->where('delivery_status', '!=', 'cancelled')
                    ->whereHas('batch', fn ($bq) => $bq->where('organization_id', $selectedCampaignOrg->id))
                    ->latest();

                if ($this->campBenFilterBatchId !== '' && $this->campBenFilterBatchId !== null) {
                    $cbQuery->where('organization_batch_id', (int) $this->campBenFilterBatchId);
                }

                if ($this->campBenFilterStatus === 'delivered') {
                    $cbQuery->whereIn('delivery_status', ['delivered_otp', 'delivered_exception']);
                } elseif ($this->campBenFilterStatus === 'pending') {
                    $cbQuery->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception', 'cancelled']);
                }

                if (trim($this->campBenSearch) !== '') {
                    $needle = mb_strtolower(trim($this->campBenSearch));
                    $filtered = $cbQuery->get()->filter(function (Order $ord) use ($needle) {
                        $haystack = mb_strtolower(implode(' ', array_filter([
                            $ord->order_number,
                            $ord->recipient_name_encrypted,
                            $ord->recipient_phone_encrypted,
                            $ord->beneficiary?->code,
                            $ord->batch?->title,
                            $ord->batch?->batch_code,
                        ])));
                        return str_contains($haystack, $needle);
                    })->values();

                    $perPage = 15;
                    $page = \Illuminate\Pagination\Paginator::resolveCurrentPage('page');
                    $paginatedCampaignBeneficiaries = new \Illuminate\Pagination\LengthAwarePaginator(
                        $filtered->forPage($page, $perPage)->values(),
                        $filtered->count(),
                        $perPage,
                        $page,
                        ['path' => request()->url(), 'query' => request()->query()]
                    );
                } else {
                    $paginatedCampaignBeneficiaries = $cbQuery->paginate(15);
                }
            }
        }

        // 15. Beneficiary History Modal (ONLY when modal open)
        $historyBeneficiary = null;
        $historyOrders = collect();
        if ($this->historyBeneficiaryId) {
            $historyBeneficiary = BeneficiaryPool::query()->with(['governorate', 'city'])->find($this->historyBeneficiaryId);
            if ($historyBeneficiary) {
                $historyOrders = $historyBeneficiary->benefitHistoryOrders();
            }
        }

        // Lazy-load secondary lookups ONLY for tabs that actually render them
        $categories = in_array($tab, ['baskets', 'catalog', 'categories'], true)
            ? Category::query()->orderBy('sort_order')->get()
            : collect();

        $governorates = in_array($tab, ['orders', 'blind-orders', 'beneficiaries', 'users', 'settings'], true)
            ? ($tab === 'beneficiaries'
                ? Governorate::query()->with('cities')->orderBy('sort_order')->get()
                : Governorate::query()->orderBy('sort_order')->get())
            : collect();

        $distributors = in_array($tab, ['orders', 'blind-orders'], true)
            ? User::query()->where('role', User::ROLE_DISTRIBUTOR)->get()
            : collect();

        // 16. Contact Messages tab (Filtered + Paginated + Details Modal)
        $contactMessages = null;
        $viewingContact = null;
        if ($tab === 'contacts') {
            $contactsQuery = ContactMessage::query()->latest();
            if ($this->contactFilterType !== 'all') {
                $contactsQuery->where('inquiry_type', $this->contactFilterType);
            }
            if (trim($this->contactSearch) !== '') {
                $term = '%' . trim($this->contactSearch) . '%';
                $contactsQuery->where(function ($q) use ($term) {
                    $q->where('name', 'like', $term)
                      ->orWhere('email', 'like', $term)
                      ->orWhere('ticket_number', 'like', $term)
                      ->orWhere('subject', 'like', $term);
                });
            }
            $contactMessages = $contactsQuery->paginate(15);

            if ($this->viewingContactId) {
                $viewingContact = ContactMessage::query()->find($this->viewingContactId);
            }
        }

        return view('livewire.admin-dashboard', [
            'nisRate' => $nisRate,
            'historyBeneficiary' => $historyBeneficiary,
            'historyOrders' => $historyOrders,
            'categories' => $categories,
            'singleItemCategories' => $singleItemCategories,
            'basketCategories' => $basketCategories,
            'managedCategories' => $managedCategories,
            'singleItemsList' => $singleItemsList,
            'basketsList' => $basketsList,
            'presetItems' => $presetItems,
            'governorates' => $governorates,
            'beneficiaries' => collect(),
            'paginatedBeneficiaries' => $paginatedBeneficiaries,
            'editBenCities' => ($tab === 'beneficiaries' && $this->editBenGovernorateId)
                ? City::query()->where('governorate_id', $this->editBenGovernorateId)->orderBy('id')->get()
                : collect(),
            'paginatedUsers' => $paginatedUsers,
            'userRoleCounts' => $userRoleCounts,
            'allActiveBeneficiaries' => $allActiveBeneficiaries,
            'recentOrders' => collect(),
            'paginatedOrders' => $paginatedOrders,
            'paginatedBlindOrders' => $paginatedBlindOrders,
            'paginatedIncompleteOrders' => $paginatedIncompleteOrders,
            'viewingIncompleteOrder' => $viewingIncompleteOrder,
            'campaignOrganizations' => $campaignOrganizations,
            'selectedCampaignOrg' => $selectedCampaignOrg,
            'paginatedCampaigns' => $paginatedCampaigns,
            'paginatedCampaignBeneficiaries' => $paginatedCampaignBeneficiaries,
            'allCampaignsForFilter' => $allCampaignsForFilter,
            'pendingOrgCampaignsCount' => $pendingOrgCampaignsCount,
            'activityLogs' => $activityLogs,
            'blindPoolOrders' => collect(),
            'undeliveredOrdersCount' => $undeliveredOrdersCount,
            'undeliveredBlindOrdersCount' => $undeliveredBlindOrdersCount,
            'viewingOrder' => $viewingOrder,
            'distributors' => $distributors,
            'smsTemplates' => $tab === 'settings' ? SmsTemplate::all() : collect(),
            'contactMessages' => $contactMessages,
            'viewingContact' => $viewingContact,
            'backupsList' => $tab === 'backups' ? app(DatabaseBackupService::class)->listBackups() : [],
            'kpis' => $kpis,
        ]);
    }
}
