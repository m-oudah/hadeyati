<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderVerification;
use App\Models\OrganizationBatch;
use App\Models\OrganizationCandidate;
use App\Models\User;
use App\Services\CurrencyService;
use App\Services\DeliveryPricingService;
use App\Services\SimpleXlsxService;
use App\Services\SmsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class OrganizationCampaignCreate extends Component
{
    use WithFileUploads;

    // 5-Step Wizard State + Auto-Saved Draft Campaign
    public ?int $draftBatchId = null;
    public int $currentStep = 1; // 1: Title & Items | 2: Address & Governorates | 3: Beneficiaries | 4: Delivery | 5: Final Approval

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

    // Excel Matching Sub-State inside Step 3 (Adaptive Column Mapping)
    public $excelFile = null;
    public int $excelStage = 1; // 1: upload, 2: map columns, 3: compare & match
    public bool $excelHasHeaderRow = true;
    /** @var array<int, string> */
    public array $excelHeaders = [];
    /** @var array<int, array<int, string>> */
    public array $excelRawRows = [];
    public $mapNameCol = '';
    public $mapPhoneCol = '';
    public $mapNationalIdCol = '';
    public $mapGovernorateCol = '';
    public $mapAddressCol = '';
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
        $this->smsMessage = $this->buildDefaultSmsTemplate();

        if (!$user) {
            return;
        }

        // Resume an existing draft campaign if ?draft={id} is provided
        $requestedDraftId = request('draft') ? (int) request('draft') : null;
        if ($requestedDraftId) {
            $draft = OrganizationBatch::query()
                ->whereKey($requestedDraftId)
                ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
                ->where('status', 'draft')
                ->first();

            if ($draft) {
                $this->draftBatchId = $draft->id;
                $this->restoreDraftState($draft);
                return;
            }
        }

        // Immediately create a new draft campaign upon opening "Create New Campaign"
        $rate = app(CurrencyService::class)->getRate('ILS');
        $payload = [
            'organization_id' => $user->id,
            'batch_code' => 'DRAFT-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
            'title' => app()->getLocale() === 'ar' ? 'مسودة حملة جديدة' : 'New Campaign Draft',
            'governorate_id' => $firstGov ?: null,
            'total_recipients' => 0,
            'currency' => $rate->code,
            'fx_rate_snapshot' => $rate->rate_from_usd,
            'payment_status' => 'pending',
            'status' => 'draft',
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('organization_batches', 'current_step')) {
            $payload['current_step'] = 1;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('organization_batches', 'draft_state_json')) {
            $payload['draft_state_json'] = $this->captureDraftState();
        }

        $draft = OrganizationBatch::query()->create($payload);
        $this->draftBatchId = $draft->id;
    }

    protected function captureDraftState(): array
    {
        return [
            'campaignTitle' => $this->campaignTitle,
            'selectedItemIds' => array_values(array_unique(array_map('intval', $this->selectedItemIds))),
            'selectedGovernorateIds' => array_values(array_unique(array_map('intval', $this->selectedGovernorateIds))),
            'distributionAddress' => $this->distributionAddress,
            'selectedKeys' => array_values(array_unique($this->selectedKeys)),
            'importedEntries' => $this->importedEntries,
            'distributorId' => $this->distributorId,
            'sendSms' => $this->sendSms,
            'smsMessage' => $this->smsMessage,
        ];
    }

    protected function restoreDraftState(OrganizationBatch $draft): void
    {
        $state = is_array($draft->draft_state_json) ? $draft->draft_state_json : [];

        if (!empty($state['campaignTitle'])) {
            $this->campaignTitle = (string) $state['campaignTitle'];
        } elseif ($draft->title && !in_array($draft->title, ['مسودة حملة جديدة', 'New Campaign Draft'], true)) {
            $this->campaignTitle = (string) $draft->title;
        }
        if (isset($state['selectedItemIds']) && is_array($state['selectedItemIds'])) {
            $this->selectedItemIds = array_values(array_map('intval', $state['selectedItemIds']));
        }
        if (isset($state['selectedGovernorateIds']) && is_array($state['selectedGovernorateIds']) && !empty($state['selectedGovernorateIds'])) {
            $this->selectedGovernorateIds = array_values(array_map('intval', $state['selectedGovernorateIds']));
        }
        if (isset($state['distributionAddress'])) {
            $this->distributionAddress = (string) $state['distributionAddress'];
        }
        if (isset($state['importedEntries']) && is_array($state['importedEntries'])) {
            $this->importedEntries = $state['importedEntries'];
        }
        if (isset($state['selectedKeys']) && is_array($state['selectedKeys'])) {
            $this->selectedKeys = array_values($state['selectedKeys']);
        }
        if (array_key_exists('distributorId', $state)) {
            $this->distributorId = $state['distributorId'] ? (int) $state['distributorId'] : null;
        }
        if (array_key_exists('sendSms', $state)) {
            $this->sendSms = (bool) $state['sendSms'];
        }
        if (!empty($state['smsMessage'])) {
            $savedSms = trim((string) $state['smsMessage']);
            $isOldDefault = str_starts_with($savedSms, 'السلام عليكم، تم تخصيص طرد إغاثي لكم ضمن حملة المؤسسة')
                || str_starts_with($savedSms, 'Hello, a relief parcel has been assigned to you via Hadeyati.');

            if ($isOldDefault) {
                $dist = $this->distributorId
                    ? User::query()->with('governorate')->find((int) $this->distributorId)
                    : null;
                $this->smsMessage = $this->buildDefaultSmsTemplate($dist);
            } else {
                $this->smsMessage = $savedSms;
            }
        } else {
            $dist = $this->distributorId
                ? User::query()->with('governorate')->find((int) $this->distributorId)
                : null;
            $this->smsMessage = $this->buildDefaultSmsTemplate($dist);
        }

        $step = (int) ($draft->current_step ?? 1);
        $this->currentStep = ($step >= 1 && $step <= 5) ? $step : 1;
    }

    protected function saveDraftProgress(): void
    {
        if (!$this->draftBatchId || !auth()->check()) {
            return;
        }

        $user = auth()->user();
        $firstGovId = !empty($this->selectedGovernorateIds) ? (int) $this->selectedGovernorateIds[0] : null;
        $title = trim($this->campaignTitle) !== ''
            ? trim($this->campaignTitle)
            : (app()->getLocale() === 'ar' ? 'مسودة حملة جديدة' : 'New Campaign Draft');

        $update = [
            'title' => $title,
            'governorate_id' => $firstGovId,
            'total_recipients' => count($this->selectedKeys),
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('organization_batches', 'current_step')) {
            $update['current_step'] = $this->currentStep;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('organization_batches', 'draft_state_json')) {
            $update['draft_state_json'] = $this->captureDraftState();
        }

        OrganizationBatch::query()
            ->whereKey($this->draftBatchId)
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->where('status', 'draft')
            ->update($update);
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

    public function updatedDistributorId(): void
    {
        $dist = $this->distributorId
            ? User::query()->with('governorate')->find((int) $this->distributorId)
            : null;
        $this->smsMessage = $this->buildDefaultSmsTemplate($dist);
    }

    protected function buildDefaultSmsTemplate(?User $distributor = null): string
    {
        $user = auth()->user();
        $orgName = trim((string) ($user?->organization_name ?: ($user?->name ?? 'المؤسسة')));
        $distName = $distributor
            ? trim((string) ($distributor->organization_name ?: $distributor->name))
            : '[اسم الموزع]';
        $distAddress = $distributor?->governorate?->name_ar
            ? trim((string) $distributor->governorate->name_ar)
            : '[عنوان الموزع]';

        return "توجه لاستلام طرد إغاثي مقدم من {$orgName} من {$distName} - {$distAddress} ، كود الاستلام [كود الاستلام] - مع تحيات منصة هديتي.";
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
            $this->saveDraftProgress();
        } elseif ($this->currentStep === 2) {
            $this->validate([
                'selectedGovernorateIds' => 'required|array|min:1',
                'distributionAddress' => 'nullable|string|max:300',
            ], [
                'selectedGovernorateIds.required' => app()->getLocale() === 'ar' ? 'يرجى اختيار محافظة واحدة على الأقل للتوزيع.' : 'Please select at least one target governorate.',
                'selectedGovernorateIds.min' => app()->getLocale() === 'ar' ? 'يرجى اختيار محافظة واحدة على الأقل للتوزيع.' : 'Please select at least one target governorate.',
            ]);
            $this->currentStep = 3;
            $this->saveDraftProgress();
        } elseif ($this->currentStep === 3) {
            if (empty($this->selectedKeys)) {
                $this->addError('selectedKeys', app()->getLocale() === 'ar'
                    ? 'يرجى تحديد مستفيد واحد على الأقل من جدول الأسر أو عبر استيراد ملف Excel ودمجه.'
                    : 'Please select at least one beneficiary from the registry or merge from Excel.');
                return;
            }
            $this->currentStep = 4;
            $this->saveDraftProgress();
        } elseif ($this->currentStep === 4) {
            $this->validate([
                'distributorId' => 'required|exists:users,id',
            ], [
                'distributorId.required' => app()->getLocale() === 'ar'
                    ? 'يرجى اختيار الموزع الميداني / المتجر المعتمد قبل الانتقال للاعتماد النهائي.'
                    : 'Please select a field distributor before proceeding to final approval.',
            ]);
            $this->currentStep = 5;
            $this->saveDraftProgress();
        }
    }

    public function prevStep(): void
    {
        $this->notice = null;
        if ($this->currentStep > 1) {
            $this->currentStep--;
            $this->saveDraftProgress();
        }
    }

    public function goToStep(int $step): void
    {
        if ($step >= 1 && $step < $this->currentStep) {
            $this->currentStep = $step;
            $this->saveDraftProgress();
        }
    }

    /**
     * Step 3 — Excel Stage 1 -> Stage 2:
     * Parse uploaded .xlsx/.csv, inspect its actual columns, and auto-detect the best column mapping
     * so the user can adaptively choose which column maps to Name, Phone, National ID, Governorate, and Address.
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

        // Filter out completely empty rows
        $rows = array_values(array_filter($rows, function ($r) {
            if (!is_array($r)) {
                return false;
            }
            foreach ($r as $cell) {
                if (trim((string) $cell) !== '') {
                    return true;
                }
            }
            return false;
        }));

        if (empty($rows)) {
            $this->wizardError = app()->getLocale() === 'ar' ? 'الملف فارغ أو تعذر قراءة محتواه.' : 'File is empty or could not be read.';
            return;
        }

        // Determine maximum number of columns across first 10 rows
        $colCount = 0;
        foreach (array_slice($rows, 0, 10) as $r) {
            $colCount = max($colCount, count($r));
        }
        $colCount = max(1, min(30, $colCount));

        // Normalize rows to consistent length
        $normalizedRows = [];
        foreach ($rows as $r) {
            $line = [];
            for ($c = 0; $c < $colCount; $c++) {
                $line[$c] = trim((string) ($r[$c] ?? ''));
            }
            $normalizedRows[] = $line;
        }

        // Detect whether row 0 looks like a header row
        $firstRow = $normalizedRows[0];
        $headerKeywords = ['اسم', 'الاسم', 'رب الأسرة', 'جوال', 'موبايل', 'هاتف', 'تواصل', 'هوية', 'محافظة', 'عنوان', 'حي', 'name', 'phone', 'mobile', 'id', 'gov', 'address'];
        $looksLikeHeader = false;
        foreach ($firstRow as $cell) {
            $low = mb_strtolower($cell);
            foreach ($headerKeywords as $kw) {
                if ($low !== '' && str_contains($low, $kw)) {
                    $looksLikeHeader = true;
                    break 2;
                }
            }
        }

        $this->excelHasHeaderRow = $looksLikeHeader;
        $this->excelRawRows = $normalizedRows;

        $headers = [];
        for ($c = 0; $c < $colCount; $c++) {
            $letter = $this->columnIndexToLetter($c);
            $label = $looksLikeHeader && $firstRow[$c] !== ''
                ? $firstRow[$c]
                : ((app()->getLocale() === 'ar' ? 'عمود ' : 'Column ') . $letter);
            $headers[$c] = "{$letter} — {$label}";
        }
        $this->excelHeaders = $headers;

        // Auto-detect best columns from header names or sample row data
        $this->mapNameCol = '';
        $this->mapPhoneCol = '';
        $this->mapNationalIdCol = '';
        $this->mapGovernorateCol = '';
        $this->mapAddressCol = '';

        $sampleRow = $looksLikeHeader ? ($normalizedRows[1] ?? $firstRow) : $firstRow;

        for ($c = 0; $c < $colCount; $c++) {
            $h = mb_strtolower($looksLikeHeader ? $firstRow[$c] : '');
            $s = trim((string) ($sampleRow[$c] ?? ''));

            if ($this->mapNameCol === '' && ($this->matchesAny($h, ['اسم', 'name', 'مستفيد', 'عائلة', 'رب الأسرة']) || (!$looksLikeHeader && $c === 0))) {
                $this->mapNameCol = (string) $c;
                continue;
            }
            if ($this->mapPhoneCol === '' && ($this->matchesAny($h, ['جوال', 'موبايل', 'هاتف', 'تواصل', 'رقم الهاتف', 'phone', 'mobile', 'tel']) || SmsService::normalizePalestinianPhone($s) !== null)) {
                $this->mapPhoneCol = (string) $c;
                continue;
            }
            if ($this->mapNationalIdCol === '' && ($this->matchesAny($h, ['هوية', 'الهوية', 'national', 'id_number', 'رقم الهوية']) || (!$looksLikeHeader && preg_match('/^\d{9}$/', preg_replace('/\D+/', '', $s))))) {
                $this->mapNationalIdCol = (string) $c;
                continue;
            }
            if ($this->mapGovernorateCol === '' && $this->matchesAny($h, ['محافظة', 'المحافظة', 'منطقة', 'governorate', 'gov', 'region'])) {
                $this->mapGovernorateCol = (string) $c;
                continue;
            }
            if ($this->mapAddressCol === '' && $this->matchesAny($h, ['عنوان', 'العنوان', 'حي', 'الحي', 'شارع', 'address', 'neighborhood'])) {
                $this->mapAddressCol = (string) $c;
                continue;
            }
        }

        // Sensible fallbacks if columns had unrecognized headers
        if ($this->mapNameCol === '' && $colCount >= 1) {
            $this->mapNameCol = '0';
        }
        if ($this->mapPhoneCol === '' && $colCount >= 2) {
            $this->mapPhoneCol = $this->mapNameCol === '1' ? '0' : '1';
        }

        $this->excelStage = 2;
    }

    /**
     * Step 3 — Excel Stage 2 -> Stage 3:
     * Apply the user's selected column mapping and compare every row against
     * existing Organization Candidates and Previous Beneficiaries.
     */
    public function applyColumnMappingAndCompare(): void
    {
        $this->wizardError = null;

        if ($this->mapNameCol === '' || $this->mapNameCol === null || $this->mapPhoneCol === '' || $this->mapPhoneCol === null) {
            $this->wizardError = app()->getLocale() === 'ar'
                ? 'يرجى تحديد عمود «اسم المستفيد» وعمود «رقم الجوال» على الأقل للمتابعة.'
                : 'Please map both "Recipient Name" and "Mobile Number" columns to continue.';
            return;
        }

        if ((string) $this->mapNameCol === (string) $this->mapPhoneCol) {
            $this->wizardError = app()->getLocale() === 'ar'
                ? 'لا يمكن تعيين نفس العمود لكلٍ من الاسم ورقم الجوال.'
                : 'Name and Phone cannot be mapped to the same column.';
            return;
        }

        $rows = $this->excelRawRows;
        if ($this->excelHasHeaderRow && !empty($rows)) {
            array_shift($rows);
        }

        if (empty($rows)) {
            $this->wizardError = app()->getLocale() === 'ar'
                ? 'لا توجد صفوف بيانات بعد صف العناوين.'
                : 'No data rows found after the header row.';
            return;
        }

        $nameIdx = (int) $this->mapNameCol;
        $phoneIdx = (int) $this->mapPhoneCol;
        $nidIdx = ($this->mapNationalIdCol !== '' && $this->mapNationalIdCol !== null) ? (int) $this->mapNationalIdCol : null;
        $govIdx = ($this->mapGovernorateCol !== '' && $this->mapGovernorateCol !== null) ? (int) $this->mapGovernorateCol : null;
        $addrIdx = ($this->mapAddressCol !== '' && $this->mapAddressCol !== null) ? (int) $this->mapAddressCol : null;

        $user = auth()->user();
        $governorates = Governorate::query()->orderBy('sort_order')->get();
        $defaultGov = $governorates->firstWhere('id', (int) ($this->selectedGovernorateIds[0] ?? 0)) ?? $governorates->first();

        $existingCandidates = OrganizationCandidate::query()
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->get();

        $existingCandidatesByHash = $existingCandidates->keyBy('phone_hash');
        $existingCandidatesByNidHash = $existingCandidates->filter(fn ($c) => !empty($c->national_id_hash))->keyBy('national_id_hash');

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
        $seenNids = [];
        $autoSelected = [];

        foreach ($rows as $row) {
            $name = trim((string) ($row[$nameIdx] ?? ''));
            $rawPhone = trim((string) ($row[$phoneIdx] ?? ''));
            $rawNid = $nidIdx !== null ? preg_replace('/\D+/', '', trim((string) ($row[$nidIdx] ?? ''))) : '';
            $govInput = $govIdx !== null ? trim((string) ($row[$govIdx] ?? '')) : '';
            $addrInput = $addrIdx !== null ? trim((string) ($row[$addrIdx] ?? '')) : '';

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
                        || str_contains(mb_strtolower($g->name_ar), $needle)
                        || str_contains($needle, mb_strtolower($g->name_ar));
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
            } elseif (isset($seenPhones[$normalized]) || ($rawNid !== '' && isset($seenNids[$rawNid]))) {
                $status = 'duplicate_in_file';
                $note = app()->getLocale() === 'ar' ? 'مكرر داخل نفس الملف' : 'Duplicate inside uploaded file';
            } else {
                $seenPhones[$normalized] = true;
                if ($rawNid !== '') {
                    $seenNids[$rawNid] = true;
                }
                $hash = OrganizationCandidate::hashPhone($normalized);
                $nidHash = $rawNid !== '' ? OrganizationCandidate::hashNationalId($rawNid) : null;

                if (isset($previousByPhone[$normalized])) {
                    $status = 'previous_beneficiary';
                    $prevCount = $previousByPhone[$normalized]['count'];
                    $lastDate = $previousByPhone[$normalized]['last_date'];
                    $note = app()->getLocale() === 'ar'
                        ? "مستفيد سابق ({$prevCount} مرة — آخرها {$lastDate})"
                        : "Previous beneficiary ({$prevCount}x — last {$lastDate})";
                } elseif (isset($existingCandidatesByHash[$hash]) || ($nidHash && isset($existingCandidatesByNidHash[$nidHash]))) {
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
                'national_id' => $rawNid,
                'address' => $addrInput,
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
        $this->excelStage = 3;
    }

    protected function matchesAny(string $haystack, array $needles): bool
    {
        if ($haystack === '') {
            return false;
        }
        foreach ($needles as $n) {
            if (str_contains($haystack, mb_strtolower($n))) {
                return true;
            }
        }
        return false;
    }

    protected function columnIndexToLetter(int $index): string
    {
        $letter = '';
        $n = $index + 1;
        while ($n > 0) {
            $rem = ($n - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $n = intdiv($n - 1, 26);
        }
        return $letter;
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
            $finalBatchData = [
                'organization_id' => $user->id,
                'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
                'title' => trim($this->campaignTitle),
                'governorate_id' => $firstGovId,
                'total_recipients' => $chosen->count(),
                'currency' => $rate->code,
                'fx_rate_snapshot' => $rate->rate_from_usd,
                'payment_status' => 'pending',
                'status' => 'ready_for_distribution',
            ];
            if (\Illuminate\Support\Facades\Schema::hasColumn('organization_batches', 'current_step')) {
                $finalBatchData['current_step'] = 5;
            }
            if (\Illuminate\Support\Facades\Schema::hasColumn('organization_batches', 'draft_state_json')) {
                $finalBatchData['draft_state_json'] = null;
            }

            $batch = null;
            if ($this->draftBatchId) {
                $batch = OrganizationBatch::query()
                    ->whereKey($this->draftBatchId)
                    ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
                    ->where('status', 'draft')
                    ->first();
            }
            if ($batch) {
                $batch->update($finalBatchData);
            } else {
                $batch = OrganizationBatch::create($finalBatchData);
            }

            $batchTotalUsd = 0.0;

            foreach ($chosen as $entry) {
                $govId = (int) ($entry['governorate_id'] ?: $firstGovId);
                $itemsSubtotalUsd = 0.0;
                foreach ($selectedItems as $it) {
                    $itemsSubtotalUsd += (float) $it->effectivePriceUsd($govId);
                }
                $deliveryUsd = $deliveryPricingService->resolveDeliveryFeeUsd($govId);
                $orderTotalUsd = round($itemsSubtotalUsd + $deliveryUsd, 2);

                $linkedBeneficiary = \App\Models\BeneficiaryPool::findOrRegisterFromRecipient(
                    (string) ($entry['name'] ?? ''),
                    $entry['phone'] ?? null,
                    $govId,
                    $entry['national_id'] ?? null,
                    trim((string) ($entry['address'] ?? '')) !== '' ? trim((string) $entry['address']) : (trim($this->distributionAddress) !== '' ? trim($this->distributionAddress) : null)
                );

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => $user->id,
                    'organization_batch_id' => $batch->id,
                    'beneficiary_pool_id' => $linkedBeneficiary?->id,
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
                    $rawOtp = (string) random_int(100000, 999999);
                    OrderVerification::query()->updateOrCreate(
                        ['order_id' => $order->id],
                        [
                            'otp_hash' => Hash::make($rawOtp),
                            'otp_sent_at' => now(),
                            'otp_expires_at' => now()->addHours(72),
                            'attempts_count' => 0,
                            'locked_until' => null,
                            'verification_method' => 'pending',
                        ]
                    );

                    $distModel = $this->distributorId
                        ? User::query()->with('governorate')->find((int) $this->distributorId)
                        : null;
                    $template = trim($this->smsMessage) !== ''
                        ? trim($this->smsMessage)
                        : $this->buildDefaultSmsTemplate($distModel);

                    $orgName = trim((string) ($user->organization_name ?: $user->name));
                    $distName = $distModel ? trim((string) ($distModel->organization_name ?: $distModel->name)) : 'الموزع المعتمد';
                    $distAddress = $distModel?->governorate?->name_ar ?: ($order->governorate?->name_ar ?? 'غزة');

                    $msgBody = str_replace(
                        ['[اسم المؤسسة]', '[اسم الموزع]', '[عنوان الموزع]', '[كود الاستلام]'],
                        [$orgName, $distName, $distAddress, $rawOtp],
                        $template
                    );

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

        return $this->redirect(route('organization.batches'));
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
