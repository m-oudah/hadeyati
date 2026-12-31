<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessExcelImportJob;
use App\Models\BeneficiaryPool;
use App\Models\ExcelImport;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrganizationBatch;
use App\Models\OrganizationCandidate;
use App\Services\BlindOtpService;
use App\Services\BlindPoolService;
use App\Services\CurrencyService;
use App\Services\DeliveryPricingService;
use App\Services\ExcelImportService;
use App\Services\OrdersCounterService;
use App\Services\SimpleXlsxService;
use App\Services\SmsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function dashboard(Request $request): View
    {
        $rawTab = $request->query('tab', 'batches');
        $activeTab = in_array($rawTab, ['beneficiaries', 'candidates'], true) ? 'beneficiaries' : 'batches';
        return $this->renderSection($request, $activeTab);
    }

    public function batches(Request $request): View
    {
        return $this->renderSection($request, 'batches');
    }

    public function beneficiaries(Request $request): View
    {
        return $this->renderSection($request, 'beneficiaries');
    }

    protected function renderSection(Request $request, string $activeTab): View
    {
        $user = $request->user();

        $batches = OrganizationBatch::query()
            ->with(['governorate', 'city', 'orders.governorate', 'orders.items.item.basketItems'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->latest()
            ->get();

        $unifiedBeneficiaries = $this->buildUnifiedBeneficiaries($user);

        $kpis = [
            'batches' => $batches->count(),
            'recipients' => (int) $batches->sum('total_recipients'),
            'delivered_total' => (int) $batches->sum('delivered_count'),
            'beneficiaries_total' => $unifiedBeneficiaries->count(),
            'candidates_count' => $unifiedBeneficiaries->where('is_candidate', true)->count(),
        ];

        return view('organization.dashboard', compact(
            'activeTab',
            'batches',
            'unifiedBeneficiaries',
            'kpis'
        ));
    }

    public function printBeneficiaries(Request $request): View
    {
        $user = $request->user();
        $unifiedBeneficiaries = $this->buildUnifiedBeneficiaries($user);

        return view('organization.beneficiaries-print', [
            'organizationName' => $user->organization_name ?: $user->name,
            'unifiedBeneficiaries' => $unifiedBeneficiaries,
        ]);
    }

    /**
     * Build a single unified list of ALL organization beneficiaries:
     * nominated candidates + previously served recipients, with computed benefits_count.
     */
    protected function buildUnifiedBeneficiaries($user): \Illuminate\Support\Collection
    {
        $orders = Order::query()
            ->with(['governorate', 'city', 'items', 'beneficiary', 'batch'])
            ->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('donor_id', $user->id))
            ->latest()
            ->get();

        // Index served counts & last benefit by phone hash
        $benefitsByPhoneHash = [];
        $orderOnlyEntries = [];

        foreach ($orders as $order) {
            if ($order->isBlindPool() && $order->beneficiary_pool_id) {
                $key = 'pool:' . $order->beneficiary_pool_id;
                if (!isset($orderOnlyEntries[$key])) {
                    $orderOnlyEntries[$key] = [
                        'key' => $key,
                        'candidate_id' => null,
                        'is_candidate' => false,
                        'name' => $order->donorSafeRecipientLabel(),
                        'national_id' => '—',
                        'phone' => null,
                        'family_size' => $order->beneficiary?->family_size ?? null,
                        'priority' => null,
                        'governorate' => $order->governorate?->localized('name') ?? '—',
                        'address' => '—',
                        'notes' => '',
                        'benefits_count' => 0,
                        'last_item' => $order->items->first()?->localizedSnapshotName() ?? '—',
                        'last_date' => $order->delivered_at ?? $order->created_at,
                        'status' => 'served',
                    ];
                }
                $orderOnlyEntries[$key]['benefits_count']++;
                continue;
            }

            $rawPhone = (string) ($order->recipient_phone_encrypted ?? '');
            $norm = SmsService::normalizePalestinianPhone($rawPhone) ?? trim($rawPhone);
            $hash = $norm !== '' ? BeneficiaryPool::hashPhone($norm) : ('order:' . $order->id);

            if (!isset($benefitsByPhoneHash[$hash])) {
                $benefitsByPhoneHash[$hash] = [
                    'count' => 0,
                    'last_item' => $order->items->first()?->localizedSnapshotName() ?? '—',
                    'last_date' => $order->delivered_at ?? $order->created_at,
                    'name' => $order->donorSafeRecipientLabel(),
                    'phone' => $rawPhone,
                    'governorate' => $order->governorate?->localized('name') ?? '—',
                    'address' => $order->fullFormattedRecipientAddress() ?: ($order->recipient_address_encrypted ?? '—'),
                ];
            }
            $benefitsByPhoneHash[$hash]['count']++;
        }

        $candidates = OrganizationCandidate::query()
            ->with(['governorate', 'city'])
            ->when(!$user->isAdmin(), fn ($q) => $q->where('organization_id', $user->id))
            ->latest()
            ->get();

        $matchedHashes = [];
        $rows = collect();

        foreach ($candidates as $c) {
            $phoneRaw = (string) ($c->phone_encrypted ?? '');
            $norm = SmsService::normalizePalestinianPhone($phoneRaw) ?? trim($phoneRaw);
            $hash = $c->phone_hash ?: ($norm !== '' ? BeneficiaryPool::hashPhone($norm) : null);

            $served = ($hash && isset($benefitsByPhoneHash[$hash])) ? $benefitsByPhoneHash[$hash] : null;
            if ($hash && $served) {
                $matchedHashes[$hash] = true;
            }

            $rows->push([
                'key' => 'cand:' . $c->id,
                'candidate_id' => $c->id,
                'is_candidate' => true,
                'name' => $c->full_name_encrypted ?? '—',
                'national_id' => $c->national_id_encrypted ?? '—',
                'phone' => $phoneRaw ?: null,
                'family_size' => (int) ($c->family_size ?? 0),
                'priority' => $c->priority ?? 'medium',
                'governorate' => $c->governorate?->localized('name') ?? '—',
                'address' => $c->fullFormattedAddress() ?: ($c->address_encrypted ?? '—'),
                'notes' => $c->vulnerability_note ?? '',
                'benefits_count' => (int) ($served['count'] ?? 0),
                'last_item' => $served['last_item'] ?? '—',
                'last_date' => $served['last_date'] ?? $c->created_at,
                'status' => $c->status ?? 'nominated',
            ]);
        }

        // Append previously served recipients not already in candidates table
        foreach ($benefitsByPhoneHash as $hash => $info) {
            if (isset($matchedHashes[$hash])) {
                continue;
            }
            $rows->push([
                'key' => 'srv:' . $hash,
                'candidate_id' => null,
                'is_candidate' => false,
                'name' => $info['name'],
                'national_id' => '—',
                'phone' => $info['phone'] ?: null,
                'family_size' => null,
                'priority' => null,
                'governorate' => $info['governorate'],
                'address' => $info['address'] ?: '—',
                'notes' => '',
                'benefits_count' => (int) $info['count'],
                'last_item' => $info['last_item'],
                'last_date' => $info['last_date'],
                'status' => 'served',
            ]);
        }

        foreach ($orderOnlyEntries as $entry) {
            $rows->push($entry);
        }

        return $rows->values();
    }

    public function showBatch(
        Request $request,
        OrganizationBatch $batch,
        CurrencyService $currencyService
    ): View {
        $user = $request->user();
        abort_unless($user->isAdmin() || (int) $batch->organization_id === (int) $user->id, 403);

        $batch->load([
            'governorate',
            'city',
            'orders.governorate',
            'orders.distributor',
            'orders.items.item',
            'orders.beneficiary.governorate',
            'orders.verification',
        ]);

        $nisRate = max(0.01, (float) $currencyService->getRate('ILS')->rate_from_usd);

        $itemNames = $batch->orders
            ->flatMap(fn (Order $o) => $o->items)
            ->map(fn (OrderItem $oi) => $oi->localizedSnapshotName())
            ->filter()
            ->unique()
            ->values();

        $govNames = $batch->orders
            ->map(fn (Order $o) => $o->governorate?->localized('name'))
            ->filter()
            ->unique()
            ->values();
        if ($govNames->isEmpty() && $batch->governorate) {
            $govNames = collect([$batch->governorate->localized('name')]);
        }

        $distributorNames = $batch->orders
            ->map(fn (Order $o) => $o->distributor?->name)
            ->filter()
            ->unique()
            ->values();

        $campaignItems = collect();
        $firstOrder = $batch->orders->first();
        if ($firstOrder && $firstOrder->items->isNotEmpty()) {
            $campaignItems = $firstOrder->items->map(fn (OrderItem $oi) => [
                'name' => $oi->localizedSnapshotName(),
                'photo' => $oi->item?->imageUrl() ?? asset('images/fallback-basket.jpg'),
                'quantity' => (int) $oi->quantity,
            ])->values();
        }

        $deliveredCount = $batch->orders->filter(fn (Order $o) => in_array($o->delivery_status, ['delivered_otp', 'delivered_exception'], true))->count();
        $pendingCount = max(0, $batch->orders->count() - $deliveredCount);

        return view('organization.batch-show', compact(
            'batch',
            'nisRate',
            'itemNames',
            'campaignItems',
            'govNames',
            'distributorNames',
            'deliveredCount',
            'pendingCount'
        ));
    }

    public function destroyDraft(Request $request, OrganizationBatch $batch): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || (int) $batch->organization_id === (int) $user->id, 403);

        if ($batch->status !== 'draft') {
            return redirect()->route('organization.batches')
                ->with('error', app()->getLocale() === 'ar'
                    ? 'يمكن حذف المسودات فقط، ولا يمكن حذف حملة تم اعتماد إنشائها.'
                    : 'Only draft campaigns can be deleted.');
        }

        $title = $batch->title;
        $batch->delete();

        return redirect()->route('organization.batches')
            ->with('status', app()->getLocale() === 'ar'
                ? "تم حذف مسودة الحملة «{$title}» بنجاح."
                : "Draft campaign '{$title}' deleted successfully.");
    }

    public function downloadTemplate(ExcelImportService $excelService): Response
    {
        $csv = $excelService->generateBilingualTemplateCsv();

        return response($csv, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="hadeyati-bilingual-import-template.csv"',
        ]);
    }

    public function exportCandidates(Request $request, SimpleXlsxService $xlsx): Response
    {
        $user = $request->user();
        $isAr = app()->getLocale() === 'ar';

        $unified = $this->buildUnifiedBeneficiaries($user);

        $headers = $isAr
            ? ['اسم رب الأسرة', 'رقم الهوية', 'رقم التواصل', 'عدد الأفراد', 'الأولوية', 'المحافظة', 'العنوان التفصيلي', 'عدد مرات الاستفادة', 'الحالة', 'ملاحظات']
            : ['Head Name', 'National ID', 'Phone', 'Family Size', 'Priority', 'Governorate', 'Detailed Address', 'Benefits Count', 'Status', 'Notes'];

        $priorityLabels = [
            'high' => $isAr ? 'عالية / عاجلة' : 'High',
            'medium' => $isAr ? 'متوسطة' : 'Medium',
            'low' => $isAr ? 'عادية' : 'Normal',
        ];

        $rows = [];
        foreach ($unified as $b) {
            $rows[] = [
                $b['name'] ?? '',
                $b['national_id'] ?? '',
                $b['phone'] ?? '',
                $b['family_size'] ?? '',
                $b['priority'] ? ($priorityLabels[$b['priority']] ?? $b['priority']) : '—',
                $b['governorate'] ?? '',
                $b['address'] ?? '',
                (int) ($b['benefits_count'] ?? 0),
                $b['status'] ?? 'nominated',
                $b['notes'] ?? '',
            ];
        }

        $date = now()->format('Y-m-d');
        $binary = $xlsx->buildXlsxBinary($headers, $rows, $isAr ? 'سجل المستفيدين' : 'Beneficiaries', $isAr);
        if ($binary !== null) {
            return response($binary, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => "attachment; filename=\"hadeyati-org-beneficiaries-{$date}.xlsx\"",
            ]);
        }

        return response($xlsx->buildCsvString($headers, $rows), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"hadeyati-org-beneficiaries-{$date}.csv\"",
        ]);
    }

    public function downloadCandidatesTemplate(SimpleXlsxService $xlsx): Response
    {
        $headers = [
            'اسم رب الأسرة',
            'رقم الهوية',
            'رقم التواصل',
            'عدد الأفراد',
            'الأولوية',
            'المحافظة',
            'العنوان التفصيلي',
            'ملاحظات',
        ];

        $sampleRows = [
            ['محمد أحمد الكحلوت', '401234567', '0599123456', 6, 'عاجلة', 'غزة', 'شارع الوحدة بالقرب من مسجد الكنز', 'أسرة نازحة'],
            ['خليل حسن النجار', '409876543', '0597654321', 5, 'متوسطة', 'خانيونس', 'حي الأمل - شارع رقم 4', 'تضم أطفالاً رضع'],
        ];

        $binary = $xlsx->buildXlsxBinary($headers, $sampleRows, 'نموذج المرشحين', true);
        if ($binary !== null) {
            return response($binary, 200, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Content-Disposition' => 'attachment; filename="hadeyati-org-candidates-template.xlsx"',
            ]);
        }

        return response($xlsx->buildCsvString($headers, $sampleRows), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="hadeyati-org-candidates-template.csv"',
        ]);
    }

    public function createBulkOrder(
        Request $request,
        CurrencyService $currencyService,
        DeliveryPricingService $deliveryPricingService,
        BlindPoolService $blindPoolService
    ): RedirectResponse {
        $data = $request->validate([
            'title' => 'required|string|max:160',
            'item_id' => 'required|exists:items,id',
            'governorate_id' => 'required|exists:governorates,id',
            'recipients_count' => 'required|integer|min:1|max:50',
        ]);

        $item = Item::query()->findOrFail($data['item_id']);
        $gov = Governorate::query()->findOrFail($data['governorate_id']);
        $currency = session('currency', 'ILS');
        $rate = $currencyService->getRate($currency);

        $createdCount = 0;
        DB::transaction(function () use (
            $request,
            $data,
            $item,
            $gov,
            $rate,
            $deliveryPricingService,
            $blindPoolService,
            &$createdCount
        ) {
            $batch = OrganizationBatch::create([
                'organization_id' => $request->user()->id,
                'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
                'title' => $data['title'],
                'governorate_id' => $gov->id,
                'currency' => $rate->code,
                'fx_rate_snapshot' => $rate->rate_from_usd,
                'payment_status' => 'pending',
                'status' => 'ready_for_distribution',
            ]);

            $unitUsd = $item->effectivePriceUsd($gov->id);
            $deliveryUsd = $deliveryPricingService->resolveDeliveryFeeUsd($gov->id);
            $batchTotalUsd = 0.0;

            for ($i = 0; $i < (int) $data['recipients_count']; $i++) {
                $beneficiary = $blindPoolService->assignFamily($gov->id);
                if (!$beneficiary) {
                    break;
                }

                $orderTotalUsd = round($unitUsd + $deliveryUsd, 2);
                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => $request->user()->id,
                    'organization_batch_id' => $batch->id,
                    'order_type' => 'organization_child',
                    'fulfillment_mode' => 'blind_pool',
                    'beneficiary_pool_id' => $beneficiary->id,
                    'governorate_id' => $gov->id,
                    'donor_name' => $request->user()->organization_name ?? $request->user()->name,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'subtotal_usd' => $unitUsd,
                    'delivery_fee_usd' => $deliveryUsd,
                    'total_usd' => $orderTotalUsd,
                    'total_charged' => round($orderTotalUsd * (float) $rate->rate_from_usd, 2),
                    'payment_status' => 'pending',
                    'delivery_status' => 'pending',
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'item_name_ar_snapshot' => $item->name_ar,
                    'item_name_en_snapshot' => $item->name_en,
                    'unit_price_usd_snapshot' => $unitUsd,
                    'quantity' => 1,
                    'line_total_usd_snapshot' => $unitUsd,
                ]);

                $batchTotalUsd += $orderTotalUsd;
                $createdCount++;
            }

            $batch->update([
                'total_recipients' => $createdCount,
                'total_amount_usd' => round($batchTotalUsd, 2),
                'total_amount_charged' => round($batchTotalUsd * (float) $rate->rate_from_usd, 2),
            ]);
        });

        return back()->with('status', app()->getLocale() === 'ar'
            ? "تم إنشاء دفعة الكميات بنجاح لعدد ({$createdCount}) أسرة موثقة خارج فترة التبريد."
            : "Bulk campaign created for {$createdCount} verified families outside cooldown.");
    }

    public function uploadImport(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:160',
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ]);

        $file = $request->file('file');
        $path = $file->store('excel_imports');

        $batch = OrganizationBatch::create([
            'organization_id' => $request->user()->id,
            'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
            'title' => $request->string('title')->toString(),
            'currency' => session('currency', 'ILS'),
            'fx_rate_snapshot' => 1.0,
            'payment_status' => 'pending',
            'status' => 'queued',
        ]);

        $import = ExcelImport::create([
            'organization_id' => $request->user()->id,
            'organization_batch_id' => $batch->id,
            'original_filename' => $file->getClientOriginalName(),
            'stored_path' => $path,
            'status' => 'pending',
        ]);

        ProcessExcelImportJob::dispatch($import->id);

        return back()->with('status', app()->getLocale() === 'ar'
            ? 'تم استلام الملف ومعالجته عبر قائمة الانتظار (Queue) بنجاح.'
            : 'File received and processed via Queue successfully.');
    }

    public function payBatch(
        Request $request,
        OrganizationBatch $batch,
        OrdersCounterService $ordersCounterService,
        BlindOtpService $blindOtpService
    ): RedirectResponse {
        $user = $request->user();
        // Payment confirmation is strictly restricted to platform admins
        abort_unless($user && $user->isAdmin(), 403);

        $batch->update([
            'payment_status' => 'paid',
            'paid_at' => now(),
            'status' => 'in_progress',
        ]);

        foreach ($batch->orders as $order) {
            $paidOrder = $ordersCounterService->markOrderPaidAndIncrementCounters($order, 'organization_wire', $batch->batch_code);
            $blindOtpService->issueOtp($paidOrder);
        }

        return back()->with('status', app()->getLocale() === 'ar'
            ? 'تم تأكيد دفع الدفعة وتحديث عدادات الطلبات.'
            : 'Batch marked paid and order counters updated.');
    }

    public function exportClosureCsv(Request $request, OrganizationBatch $batch): Response
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || (int) $batch->organization_id === (int) $user->id, 403);

        $batch->load(['orders.governorate', 'orders.verification', 'orders.items']);
        $bom = "\xEF\xBB\xBF";
        $lines = [
            implode(',', [
                'Order Number',
                'Governorate',
                'Item',
                'Total USD (Snapshot)',
                'Delivery Status',
                'Verification Method',
                'Exception Reason',
                'Verified At',
            ]),
        ];

        $sanitizeCsvCell = function ($value): string {
            $str = (string) $value;
            if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
                $str = "'" . $str;
            }
            return '"' . str_replace('"', '""', $str) . '"';
        };

        foreach ($batch->orders as $order) {
            $itemName = $order->items->first()?->item_name_en_snapshot ?? '-';
            $method = $order->verification?->verification_method ?? 'pending';
            $reason = $order->verification?->exception_reason ?? '';
            $verifiedAt = $order->verification?->verified_at?->toDateTimeString() ?? '';

            $lines[] = implode(',', array_map($sanitizeCsvCell, [
                $order->order_number,
                $order->governorate?->name_en ?? '',
                $itemName,
                $order->total_usd,
                $order->delivery_status,
                $method,
                $reason,
                $verifiedAt,
            ]));
        }

        return response($bom . implode("\r\n", $lines), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="hadeyati-closure-report-' . $batch->batch_code . '.csv"',
        ]);
    }

    public function storeCandidate(Request $request): RedirectResponse
    {
        if ($request->filled('phone')) {
            $request->merge(['phone' => preg_replace('/\D+/', '', (string) $request->input('phone'))]);
        }

        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'phone' => ['required', 'regex:' . SmsService::LOCAL_MOBILE_REGEX],
            'governorate_id' => 'required|exists:governorates,id',
            'family_size' => 'required|integer|min:1|max:20',
            'proposed_item_id' => 'nullable|exists:items,id',
            'vulnerability_note' => 'nullable|string|max:500',
        ], [
            'phone.regex' => SmsService::mobileValidationMessage(),
        ]);

        $normalized = SmsService::normalizePalestinianPhone($data['phone']);
        if (!$normalized) {
            return redirect()->route('organization.beneficiaries')
                ->withErrors(['phone' => app()->getLocale() === 'ar'
                    ? 'يرجى إدخال رقم جوال فلسطيني صحيح (مثل 0599123456).'
                    : 'Please enter a valid Palestinian mobile number.']);
        }

        OrganizationCandidate::create([
            'organization_id' => $request->user()->id,
            'governorate_id' => $data['governorate_id'],
            'full_name_encrypted' => $data['full_name'],
            'phone_encrypted' => $normalized,
            'phone_hash' => BeneficiaryPool::hashPhone($normalized),
            'family_size' => $data['family_size'],
            'proposed_item_id' => $data['proposed_item_id'] ?? null,
            'vulnerability_note' => $data['vulnerability_note'] ?? null,
            'status' => 'nominated',
        ]);

        return redirect()->route('organization.beneficiaries')
            ->with('status', app()->getLocale() === 'ar'
                ? 'تمت إضافة المرشح الجديد بنجاح مع تشفير بياناته.'
                : 'New candidate added with encrypted PII.');
    }

    public function updateCandidateStatus(
        Request $request,
        OrganizationCandidate $candidate,
        CurrencyService $currencyService,
        DeliveryPricingService $deliveryPricingService
    ): RedirectResponse {
        $user = $request->user();
        abort_unless($user->isAdmin() || (int) $candidate->organization_id === (int) $user->id, 403);

        $data = $request->validate([
            'status' => 'required|in:approved,rejected,converted_to_order',
        ]);

        if ($data['status'] === 'converted_to_order' && $candidate->status !== 'converted_to_order') {
            DB::transaction(function () use ($request, $candidate, $currencyService, $deliveryPricingService) {
                $item = $candidate->proposedItem ?? Item::query()->where('is_active', true)->orderBy('sort_order')->firstOrFail();
                $rate = $currencyService->getRate('ILS');
                $unitUsd = $item->effectivePriceUsd($candidate->governorate_id);
                $deliveryUsd = $deliveryPricingService->resolveDeliveryFeeUsd($candidate->governorate_id);
                $totalUsd = round($unitUsd + $deliveryUsd, 2);

                $batch = OrganizationBatch::create([
                    'organization_id' => $candidate->organization_id,
                    'batch_code' => 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4)),
                    'title' => (app()->getLocale() === 'ar' ? 'استفادة مرشح: ' : 'Candidate Benefit: ') . $candidate->full_name_encrypted,
                    'governorate_id' => $candidate->governorate_id,
                    'total_recipients' => 1,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'total_amount_usd' => $totalUsd,
                    'total_amount_charged' => round($totalUsd * (float) $rate->rate_from_usd, 2),
                    'payment_status' => 'pending',
                    'status' => 'ready_for_distribution',
                ]);

                $order = Order::create([
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => $candidate->organization_id,
                    'organization_batch_id' => $batch->id,
                    'order_type' => 'organization_child',
                    'fulfillment_mode' => 'specific_recipient',
                    'governorate_id' => $candidate->governorate_id,
                    'recipient_name_encrypted' => $candidate->full_name_encrypted,
                    'recipient_phone_encrypted' => $candidate->phone_encrypted,
                    'donor_name' => $request->user()->organization_name ?? $request->user()->name,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'subtotal_usd' => $unitUsd,
                    'delivery_fee_usd' => $deliveryUsd,
                    'total_usd' => $totalUsd,
                    'total_charged' => round($totalUsd * (float) $rate->rate_from_usd, 2),
                    'payment_status' => 'pending',
                    'delivery_status' => 'pending',
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'item_name_ar_snapshot' => $item->name_ar,
                    'item_name_en_snapshot' => $item->name_en,
                    'unit_price_usd_snapshot' => $unitUsd,
                    'quantity' => 1,
                    'line_total_usd_snapshot' => $unitUsd,
                ]);

                $candidate->update(['status' => 'converted_to_order', 'reviewed_at' => now()]);
            });

            return redirect()->route('organization.batches')
                ->with('status', app()->getLocale() === 'ar'
                    ? 'تم تحويل المرشح إلى طلب إهداء جديد داخل قائمة الدفعات بنجاح.'
                    : 'Candidate converted into a new gift order in Batches.');
        }

        $candidate->update([
            'status' => $data['status'],
            'reviewed_at' => now(),
        ]);

        return redirect()->route('organization.beneficiaries')
            ->with('status', app()->getLocale() === 'ar'
                ? 'تم تحديث حالة المرشح بنجاح.'
                : 'Candidate status updated.');
    }
}
