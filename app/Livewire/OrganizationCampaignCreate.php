<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrganizationBatch;
use App\Models\OrganizationCandidate;
use App\Models\User;
use App\Services\CurrencyService;
use App\Services\DeliveryPricingService;
use App\Services\SimpleXlsxService;
use App\Services\SmsService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class OrganizationCampaignCreate extends Component
{
    use WithFileUploads;

    // 4-Step Wizard State
    public int $currentStep = 1; // 1: Title & Items | 2: Address & Governorates | 3: Beneficiaries (Registry / Excel) | 4: Field Distributor & SMS

    // Step 1: Campaign Title & Items (supports 1 or multiple items/baskets)
    public string $campaignTitle = '';
    public string $itemSearch = '';
    public string $itemTypeFilter = 'all'; // all | basket | single_item
    public ?int $itemCategoryFilterId = null;
    /** @var array<int, int|string> */
    public array $selectedItemIds = [];

    // Step 2: Distribution Address & Target Governorates
    /** @var array<int, int|string> */
    public array $selectedGovernorateIds = [];
    public string $distributionAddress = '';

    // Step 3: Beneficiaries Selection (Organization Registry or Excel Import + Matching)
    public string $recipientSourceMode = 'registry'; // registry | excel
    public string $filterSource = 'all'; // all | candidate | previous_beneficiary | imported
    public string $search = '';
    /** @var array<int, string> */
    public array $selectedKeys = [];

    // Excel Matching Sub-State inside Step 3
    public $excelFile = null;
    public int $excelStage = 1; // 1: upload, 2: compare & match
    public array $comparedRows = [];
    public array $wizardSelectedIndices = [];
    public array $importedEntries = [];
    public ?string $wizardError = null;

    // Step 4: Delivery via Field Distributor & SMS Option
    public string $deliveryMechanism = 'field_distributor';
    public ?int $distributorId = null;
    public bool $sendSms = true;
    public string $smsMessage = '';

    public ?string $notice = null;

    public function mount(): void
    {
        $this->selectedItemIds = [];

        $firstGov = Governorate::query()->where('is_active', true)->orderBy('sort_order')->value('id');
        if ($firstGov) {
            $this->selectedGovernorateIds = [(int) $firstGov];
        }

        $user = auth()->user();
        $this->sendSms = $user ? $user->hasPermission('org.sms_service') : false;
        $this->smsMessage = app()->getLocale() === 'ar'
            ? 'السلام عليكم، تم تخصيص طرد إغاثي لكم ضمن حملة المؤسسة عبر منصة هديتي. سيتواصل معكم الموزع الميداني للتسليم.'
            : 'Hello, a relief parcel has been assigned to you via Hadeyati. Our field distributor will contact you for handover.';
    }

    public function resetItemFilters(): void
    {
        $this->itemSearch = '';
        $this->itemTypeFilter = 'all';
        $this->itemCategoryFilterId = null;
    }

    public function clearSelectedItems(): void
    {
        $this->selectedItemIds = [];
    }

    public function nextStep(): void
    {
        $this->notice = null;
        $this->resetValidation();

        if ($this->currentStep === 1) {
            $this->validate([
                'campaignTitle' => 'required|string|max:160',
                'selectedItemIds' => 'required|array|min:1',
            ], [
                'campaignTitle.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال عنوان الحملة.' : 'Please enter the campaign title.',
                'selectedItemIds.required' => app()->getLocale() === 'ar' ? 'يرجى تحديد صنف أو سلة واحدة على الأقل.' : 'Please select at least one item or basket.',
                'selectedItemIds.min' => app()->getLocale() === 'ar' ? 'يرجى تحديد صنف أو سلة واحدة على الأقل.' : 'Please select at least one item or basket.',
            ]);
            $this->currentStep = 2;
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'selectedGovernorateIds' => 'required|array|min:1',
                'distributionAddress' => 'nullable|string|max:300',
            ], [
                'selectedGovernorateIds.required' => app()->getLocale() === 'ar' ? 'يرجى اختيار محافظة واحدة على الأقل للتوزيع.' : 'Please select at least one target governorate.',
                'selectedGovernorateIds.min' => app()->getLocale() === 'ar' ? 'يرجى اختيار محافظة واحدة على الأقل للتوزيع.' : 'Please select at least one target governorate.',
            ]);
            $this->currentStep = 3;
        } elseif ($this->currentStep === 3) {
            if (empty($this->selectedKeys)) {
                $this->addError('selectedKeys', app()->getLocale() === 'ar'
                    ? 'يرجى تحديد مستفيد واحد على الأقل من جدول الأسر أو عبر استيراد ملف Excel ودمجه.'
                    : 'Please select at least one beneficiary from the registry or merge from Excel.');
                return;
            }
            $this->currentStep = 4;
        } elseif ($this->currentStep === 4) {
            $this->validate([
                'distributorId' => 'required|exists:users,id',
            ], [
                'distributorId.required' => app()->getLocale() === 'ar'
                    ? 'يرجى اختيار الموزع الميداني / المتجر المعتمد قبل الانتقال للاعتماد النهائي.'
                    : 'Please select a field distributor before proceeding to final approval.',
            ]);
            $this->currentStep = 5;
        }
    }

    public function prevStep(): void
    {
        $this->notice = null;
        if ($this->currentStep > 1) {
            $this->currentStep--;
        }
    }

    public function goToStep(int $step): void
    {
        if ($step >= 1 && $step < $this->currentStep) {
            $this->currentStep = $step;
        }
    }

    /**
     * Step 3 (Excel Mode): Parse .xlsx or .csv and compare every row against
     * existing Organization Candidates and Previous Beneficiaries.
     */
    public function analyzeUploadedFile(SimpleXlsxService $xlsx): void
    {
        $this->wizardError = null;
        $this->validate([
            'excelFile' => 'required|file|mimes:xlsx,csv,txt|max:10240',
        ], [
            'excelFile.required' => app()->getLocale() === 'ar' ? 'يرجى اختيار ملف Excel (.xlsx أو .csv).' : 'Please select an Excel (.xlsx or .csv) file.',
            'excelFile.mimes' => app()->getLocale() === 'ar' ? 'الملف يجب أن يكون بصيغة .xlsx أو .csv.' : 'File must be .xlsx or .csv.',
        ]);

        $ext = strtolower($this->excelFile->getClientOriginalExtension() ?: 'csv');
        $rows = $xlsx->parseUploadedFile($this->excelFile->getRealPath(), $ext);

        if (empty($rows)) {
            $this->wizardError = app()->getLocale() === 'ar' ? 'الملف فارغ أو تعذر قراءة محتواه.' : 'File is empty or could not be read.';
            return;
        }

        // Skip header row if detected
        $firstCell = mb_strtolower(trim((string) ($rows[0][0] ?? '')));
        if (str_contains($firstCell, 'اسم') || str_contains($firstCell, 'name') || str_contains($firstCell, 'رمز')) {
            array_shift($rows);
        }

        $user = auth()->user();
        $governorates = Governorate::query()->orderBy('sort_order')->get();
        $defaultGov = $governorates->firstWhere('id', (int) ($this->selectedGovernorateIds[0] ?? 0)) ?? $governorates->first();

        $existingCandidatesByHash = OrganizationCandidate::query()
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->get()
            ->keyBy('phone_hash');

        $previousOrders = Order::query()
            ->when(!$user->isAdmin(), fn ($q) => $q->where('donor_id', $user->id))
            ->where('fulfillment_mode', 'specific_recipient')
            ->latest()
            ->get();

        $previousByPhone = [];
        foreach ($previousOrders as $ord) {
            $p = $ord->recipient_phone_encrypted;
            if (!$p) {
                continue;
            }
            if (!isset($previousByPhone[$p])) {
                $previousByPhone[$p] = [
                    'count' => 0,
                    'last_date' => ($ord->delivered_at ?? $ord->created_at)?->format('Y-m-d'),
                    'name' => $ord->recipient_name_encrypted,
                ];
            }
            $previousByPhone[$p]['count']++;
        }

        $results = [];
        $seenPhones = [];
        $autoSelected = [];

        foreach ($rows as $idx => $row) {
            $name = trim((string) ($row[0] ?? ''));
            $rawPhone = trim((string) ($row[1] ?? ''));
            $govInput = trim((string) ($row[2] ?? ''));

            if ($name === '' && $rawPhone === '') {
                continue;
            }

            $normalized = SmsService::normalizePalestinianPhone($rawPhone);
            $matchedGov = $defaultGov;
            if ($govInput !== '') {
                $needle = mb_strtolower($govInput);
                $foundGov = $governorates->first(function (Governorate $g) use ($needle) {
                    return mb_strtolower($g->code) === $needle
                        || mb_strtolower($g->name_ar) === $needle
                        || mb_strtolower($g->name_en) === $needle
                        || str_contains(mb_strtolower($g->name_ar), $needle);
                });
                if ($foundGov) {
                    $matchedGov = $foundGov;
                }
            }

            $status = 'new';
            $note = app()->getLocale() === 'ar' ? 'اسم جديد — جاهز للإضافة' : 'New recipient — ready';
            $prevCount = 0;

            if ($name === '' || !$normalized) {
                $status = 'invalid';
                $note = app()->getLocale() === 'ar' ? 'الاسم مفقود أو رقم الجوال غير صالح' : 'Missing name or invalid phone';
            } elseif (isset($seenPhones[$normalized])) {
                $status = 'duplicate_in_file';
                $note = app()->getLocale() === 'ar' ? 'مكرر داخل نفس الملف' : 'Duplicate inside uploaded file';
            } else {
                $seenPhones[$normalized] = true;
                $hash = OrganizationCandidate::hashPhone($normalized);

                if (isset($previousByPhone[$normalized])) {
                    $status = 'previous_beneficiary';
                    $prevCount = $previousByPhone[$normalized]['count'];
                    $lastDate = $previousByPhone[$normalized]['last_date'];
                    $note = app()->getLocale() === 'ar'
                        ? "مستفيد سابق ({$prevCount} مرة — آخرها {$lastDate})"
                        : "Previous beneficiary ({$prevCount}x — last {$lastDate})";
                } elseif (isset($existingCandidatesByHash[$hash])) {
                    $status = 'existing_candidate';
                    $note = app()->getLocale() === 'ar'
                        ? 'موجود مسبقاً في سجل مرشحي المؤسسة'
                        : 'Already exists in organization candidates';
                }
            }

            $rowIndex = count($results);
            $results[] = [
                'name' => $name,
                'phone' => $normalized ?: $rawPhone,
                'governorate_id' => $matchedGov?->id,
                'governorate_name' => $matchedGov?->localized('name') ?? '—',
                'match_status' => $status,
                'match_note' => $note,
                'previous_count' => $prevCount,
            ];

            if ($status === 'new') {
                $autoSelected[] = $rowIndex;
            }
        }

        if (empty($results)) {
            $this->wizardError = app()->getLocale() === 'ar' ? 'لم يتم العثور على صفوف صالحة داخل الملف.' : 'No valid rows found in file.';
            return;
        }

        $this->comparedRows = $results;
        $this->wizardSelectedIndices = $autoSelected;
        $this->excelStage = 2;
    }

    public function wizardSelectOnlyNew(): void
    {
        $indices = [];
        foreach ($this->comparedRows as $idx => $r) {
            if ($r['match_status'] === 'new') {
                $indices[] = $idx;
            }
        }
        $this->wizardSelectedIndices = $indices;
    }

    public function wizardSelectAllValid(): void
    {
        $indices = [];
        foreach ($this->comparedRows as $idx => $r) {
            if (!in_array($r['match_status'], ['invalid', 'duplicate_in_file'], true)) {
                $indices[] = $idx;
            }
        }
        $this->wizardSelectedIndices = $indices;
    }

    public function mergeWizardSelection(): void
    {
        $added = 0;
        foreach ($this->wizardSelectedIndices as $idx) {
            $row = $this->comparedRows[(int) $idx] ?? null;
            if (!$row || in_array($row['match_status'], ['invalid', 'duplicate_in_file'], true)) {
                continue;
            }

            $key = 'imp:' . md5($row['phone']);
            $this->importedEntries[$key] = [
                'key' => $key,
                'source' => 'imported',
                'name' => $row['name'],
                'phone' => $row['phone'],
                'governorate_id' => $row['governorate_id'],
                'governorate_name' => $row['governorate_name'],
                'previous_count' => $row['previous_count'],
                'note' => $row['match_note'],
            ];

            if (!in_array($key, $this->selectedKeys, true)) {
                $this->selectedKeys[] = $key;
            }
            $added++;
        }

        $this->excelStage = 1;
        $this->excelFile = null;
        $this->recipientSourceMode = 'registry';
        $this->notice = app()->getLocale() === 'ar'
            ? "تمت مطابقة ودمج ({$added}) مستفيد من ملف Excel وتحديدهم تلقائياً في الحملة."
            : "Matched and merged {$added} recipients from Excel into your campaign.";
    }

    public function selectAllFiltered(): void
    {
        $pool = $this->buildFilteredPool();
        $this->selectedKeys = array_values(array_unique(array_merge(
            $this->selectedKeys,
            array_column($pool, 'key')
        )));
    }

    public function clearSelection(): void
    {
        $this->selectedKeys = [];
    }

    public function createCampaign(
        CurrencyService $currencyService,
        DeliveryPricingService $deliveryPricingService,
        SmsService $smsService
    ) {
        $this->validate([
            'campaignTitle' => 'required|string|max:160',
            'selectedItemIds' => 'required|array|min:1',
            'selectedGovernorateIds' => 'required|array|min:1',
            'selectedKeys' => 'required|array|min:1',
            'distributorId' => 'required|exists:users,id',
        ], [
            'distributorId.required' => app()->getLocale() === 'ar'
                ? 'يرجى اختيار الموزع الميداني / المتجر المعتمد لتسليم الحملة.'
                : 'Please select a field distributor for campaign handover.',
        ]);

        $allPool = collect($this->buildFullPool())->keyBy('key');
        $chosen = collect($this->selectedKeys)
            ->map(fn ($k) => $allPool->get($k))
            ->filter()
            ->values();

        if ($chosen->isEmpty()) {
            $this->currentStep = 3;
            $this->addError('selectedKeys', app()->getLocale() === 'ar' ? 'لم يتم العثور على مستفيدين محددين.' : 'No valid recipients selected.');
            return;
        }

        $selectedItems = Item::query()->whereIn('id', array_map('intval', $this->selectedItemIds))->get();
        if ($selectedItems->isEmpty()) {
            $this->currentStep = 1;
            return;
        }

        $rate = $currencyService->getRate('ILS');
        $user = auth()->user();
        $canSendSms = $user && $user->hasPermission('org.sms_service') && $this->sendSms;
        $smsCount = 0;

        DB::transaction(function () use (
            $chosen,
            $selectedItems,
            $rate,
            $user,
            $deliveryPricingService,
            $smsService,
            $canSendSms,
            &$smsCount
        ) {
            $firstGovId = (int) ($this->selectedGovernorateIds[0] ?? $chosen->first()['governorate_id']);
            $batch = OrganizationBatch::create([
                'organization_id' => $user->id,
                'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
                'title' => trim($this->campaignTitle),
                'governorate_id' => $firstGovId,
                'total_recipients' => $chosen->count(),
                'currency' => $rate->code,
                'fx_rate_snapshot' => $rate->rate_from_usd,
                'payment_status' => 'pending',
                'status' => 'ready_for_distribution',
            ]);

            $batchTotalUsd = 0.0;

            foreach ($chosen as $entry) {
                $govId = (int) ($entry['governorate_id'] ?: $firstGovId);
                $itemsSubtotalUsd = 0.0;
                foreach ($selectedItems as $it) {
                    $itemsSubtotalUsd += (float) $it->effectivePriceUsd($govId);
                }
                $deliveryUsd = $deliveryPricingService->resolveDeliveryFeeUsd($govId);
                $orderTotalUsd = round($itemsSubtotalUsd + $deliveryUsd, 2);

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => $user->id,
                    'organization_batch_id' => $batch->id,
                    'distributor_id' => $this->distributorId,
                    'order_type' => 'organization_child',
                    'fulfillment_mode' => 'specific_recipient',
                    'governorate_id' => $govId,
                    'recipient_name_encrypted' => $entry['name'],
                    'recipient_phone_encrypted' => $entry['phone'],
                    'recipient_address_encrypted' => trim($this->distributionAddress) !== '' ? trim($this->distributionAddress) : null,
                    'donor_name' => $user->organization_name ?? $user->name,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'subtotal_usd' => round($itemsSubtotalUsd, 2),
                    'delivery_fee_usd' => $deliveryUsd,
                    'total_usd' => $orderTotalUsd,
                    'total_charged' => round($orderTotalUsd * (float) $rate->rate_from_usd, 2),
                    'payment_status' => 'pending',
                    'delivery_status' => 'assigned',
                ]);

                foreach ($selectedItems as $it) {
                    $uPrice = (float) $it->effectivePriceUsd($govId);
                    OrderItem::create([
                        'order_id' => $order->id,
                        'item_id' => $it->id,
                        'item_name_ar_snapshot' => $it->name_ar,
                        'item_name_en_snapshot' => $it->name_en,
                        'unit_price_usd_snapshot' => $uPrice,
                        'quantity' => 1,
                        'line_total_usd_snapshot' => $uPrice,
                    ]);
                }

                if ($entry['source'] === 'candidate' && !empty($entry['candidate_id'])) {
                    OrganizationCandidate::query()
                        ->whereKey($entry['candidate_id'])
                        ->update(['status' => 'converted_to_order', 'reviewed_at' => now()]);
                }

                if ($canSendSms && !empty($entry['phone'])) {
                    $msgBody = trim($this->smsMessage) !== ''
                        ? trim($this->smsMessage)
                        : "حملة {$this->campaignTitle}: تم تخصيص طرد لكم عبر منصة هديتي.";
                    try {
                        $smsService->send($entry['phone'], $msgBody);
                        $smsCount++;
                    } catch (\Throwable) {
                        // Do not abort campaign creation if SMS gateway is offline
                    }
                }

                $batchTotalUsd += $orderTotalUsd;
            }

            $batch->update([
                'total_amount_usd' => round($batchTotalUsd, 2),
                'total_amount_charged' => round($batchTotalUsd * (float) $rate->rate_from_usd, 2),
            ]);

            ActivityLog::record(
                'orders',
                'organization.campaign_created',
                "إنشاء حملة المؤسسة «{$batch->title}» لعدد ({$chosen->count()}) مستفيد" . ($canSendSms ? " (إرسال {$smsCount} رسالة SMS)" : ''),
                "Created organization campaign '{$batch->title}' for {$chosen->count()} beneficiaries",
                $batch
            );
        });

        session()->flash('status', app()->getLocale() === 'ar'
            ? "تم إنشاء الحملة «{$this->campaignTitle}» بنجاح لعدد ({$chosen->count()}) مستفيد وإسنادها للموزع الميداني" . ($canSendSms ? " مع إرسال ({$smsCount}) رسالة SMS." : '.')
            : "Campaign '{$this->campaignTitle}' created for {$chosen->count()} recipients.");

        return $this->redirect(route('organization.dashboard', ['tab' => 'batches']));
    }

    protected function buildFullPool(): array
    {
        $user = auth()->user();
        $entries = [];

        foreach ($this->importedEntries as $imp) {
            $entries[$imp['key']] = $imp;
        }

        $candidates = OrganizationCandidate::query()
            ->with(['governorate', 'proposedItem'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->whereIn('status', ['nominated', 'approved'])
            ->latest()
            ->get();

        foreach ($candidates as $c) {
            $key = 'cand:' . $c->id;
            $entries[$key] = [
                'key' => $key,
                'candidate_id' => $c->id,
                'source' => 'candidate',
                'name' => $c->full_name_encrypted,
                'phone' => $c->phone_encrypted,
                'governorate_id' => $c->governorate_id,
                'governorate_name' => $c->governorate?->localized('name') ?? '—',
                'previous_count' => 0,
                'note' => $c->vulnerability_note ?? ($c->proposedItem?->localized('name') ?? ''),
            ];
        }

        $prevOrders = Order::query()
            ->with('governorate')
            ->when(!$user->isAdmin(), fn ($q) => $q->where('donor_id', $user->id))
            ->where('fulfillment_mode', 'specific_recipient')
            ->latest()
            ->get()
            ->groupBy('recipient_phone_encrypted');

        foreach ($prevOrders as $phone => $group) {
            if (!$phone) {
                continue;
            }
            $latest = $group->first();
            $key = 'prev:' . $phone;
            $entries[$key] = [
                'key' => $key,
                'source' => 'previous_beneficiary',
                'name' => $latest->recipient_name_encrypted,
                'phone' => $phone,
                'governorate_id' => $latest->governorate_id,
                'governorate_name' => $latest->governorate?->localized('name') ?? '—',
                'previous_count' => $group->count(),
                'note' => (app()->getLocale() === 'ar' ? 'آخر استفادة: ' : 'Last benefit: ') . ($latest->delivered_at ?? $latest->created_at)?->format('Y-m-d'),
            ];
        }

        return array_values($entries);
    }

    protected function buildFilteredPool(): array
    {
        $pool = $this->buildFullPool();
        $targetGovs = array_map('intval', $this->selectedGovernorateIds);

        return array_values(array_filter($pool, function ($row) use ($targetGovs) {
            if (!empty($targetGovs) && $row['source'] !== 'imported' && !in_array((int) $row['governorate_id'], $targetGovs, true)) {
                return false;
            }
            if ($this->filterSource !== 'all' && $row['source'] !== $this->filterSource) {
                return false;
            }
            if (trim($this->search) !== '') {
                $needle = mb_strtolower(trim($this->search));
                $haystack = mb_strtolower($row['name'] . ' ' . $row['phone'] . ' ' . $row['governorate_name']);
                if (!str_contains($haystack, $needle)) {
                    return false;
                }
            }
            return true;
        }));
    }

    public function render(CurrencyService $currencyService)
    {
        $allItems = Item::query()->with('category')->where('is_active', true)->orderBy('sort_order')->get();
        $visibleItems = $allItems;

        if ($this->itemTypeFilter === 'basket') {
            $visibleItems = $visibleItems->filter(fn (Item $it) => in_array($it->type, ['basket', 'custom_basket'], true));
        } elseif ($this->itemTypeFilter === 'single_item') {
            $visibleItems = $visibleItems->filter(fn (Item $it) => $it->type === 'single_item');
        }

        if ($this->itemCategoryFilterId) {
            $visibleItems = $visibleItems->filter(fn (Item $it) => (int) $it->category_id === (int) $this->itemCategoryFilterId);
        }

        if (trim($this->itemSearch) !== '') {
            $needle = mb_strtolower(trim($this->itemSearch));
            $visibleItems = $visibleItems->filter(function (Item $it) use ($needle) {
                $haystack = mb_strtolower(implode(' ', [
                    (string) $it->name_ar,
                    (string) $it->name_en,
                    (string) ($it->unit_size_ar ?? ''),
                    (string) ($it->unit_size_en ?? ''),
                    (string) ($it->category?->name_ar ?? ''),
                    (string) ($it->category?->name_en ?? ''),
                ]));
                return str_contains($haystack, $needle);
            });
        }
        $visibleItems = $visibleItems->values();

        $categories = \App\Models\Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $governorates = Governorate::query()->where('is_active', true)->orderBy('sort_order')->get();
        $distributors = User::query()->where('role', User::ROLE_DISTRIBUTOR)->where('is_active', true)->get();
        $filteredPool = $this->currentStep === 3 ? $this->buildFilteredPool() : [];

        $selectedItems = $allItems->whereIn('id', array_map('intval', $this->selectedItemIds));
        $unitSumUsd = (float) $selectedItems->sum('price_usd');
        $estimatedUsd = $unitSumUsd * count($this->selectedKeys);
        $nisRate = max(0.01, (float) $currencyService->getRate('ILS')->rate_from_usd);

        $selectedRecipients = [];
        if ($this->currentStep === 5) {
            $allPoolByKey = collect($this->buildFullPool())->keyBy('key');
            $selectedRecipients = collect($this->selectedKeys)
                ->map(fn ($k) => $allPoolByKey->get($k))
                ->filter()
                ->values()
                ->all();
        }
        $selectedDistributor = $this->distributorId ? $distributors->firstWhere('id', (int) $this->distributorId) : null;

        return view('livewire.organization-campaign-create', [
            'items' => $visibleItems,
            'categories' => $categories,
            'selectedItems' => $selectedItems,
            'selectedRecipients' => $selectedRecipients,
            'selectedDistributor' => $selectedDistributor,
            'unitSumNis' => round($unitSumUsd * $nisRate, 2),
            'governorates' => $governorates,
            'selectedGovernorates' => $governorates->whereIn('id', array_map('intval', $this->selectedGovernorateIds)),
            'distributors' => $distributors,
            'filteredPool' => $filteredPool,
            'nisRate' => $nisRate,
            'estimatedIls' => '₪' . number_format(round($estimatedUsd * $nisRate, 2), 2),
            'hasSmsPermission' => auth()->user()?->hasPermission('org.sms_service') ?? false,
        ]);
    }
}
