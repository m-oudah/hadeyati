<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Governorate;
use App\Models\MerchantAccount;
use App\Models\MerchantTransaction;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class AdminAccounts extends Component
{
    use WithPagination;

    public string $activeTab = 'accounts'; // accounts | transactions
    public ?string $notice = null;

    // Accounts Filters
    public string $search = '';
    public string $filterType = 'all'; // all | wholesaler | distributor
    public string $filterBalance = 'all'; // all | due | settled

    // Transactions Ledger Filters
    public string $txSearch = '';
    public string $txFilterAccountId = '';
    public string $txFilterType = 'all'; // all | payment | charge
    public string $txFilterMethod = 'all';
    public string $txDateFrom = '';
    public string $txDateTo = '';

    // Create / Edit Merchant Account Modal
    public bool $showAccountModal = false;
    public ?int $editingAccountId = null;
    public string $accName = '';
    public string $accType = MerchantAccount::TYPE_WHOLESALER;
    public ?int $accUserId = null;
    public string $accPhone = '';
    public ?int $accGovernorateId = null;
    public string $accAddress = '';
    public string $accOpeningBalance = '0';
    public string $accNotes = '';
    public bool $accIsActive = true;

    // Record Transaction (Payment / Charge) Modal
    public bool $showTxModal = false;
    public ?int $txAccountId = null;
    public string $txType = MerchantTransaction::TYPE_PAYMENT; // payment | charge
    public string $txAmountNis = '';
    public string $txPaymentMethod = 'cash';
    public string $txReferenceNo = '';
    public string $txDate = '';
    public string $txDescription = '';
    public string $txNotes = '';

    // Interactive Account Statement Modal
    public ?int $statementAccountId = null;
    public string $stmtDateFrom = '';
    public string $stmtDateTo = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.accounts'), 403);

        if (request()->routeIs('admin.accounts.transactions')) {
            $this->activeTab = 'transactions';
        }
        $this->txDate = now()->format('Y-m-d');

        if (Schema::hasTable('merchant_accounts')) {
            $this->syncDistributorUsersSilently();
        }
    }

    protected function syncDistributorUsersSilently(): void
    {
        $existingUserIds = MerchantAccount::query()
            ->whereNotNull('user_id')
            ->pluck('user_id')
            ->all();

        $missingDistributors = User::query()
            ->where('role', User::ROLE_DISTRIBUTOR)
            ->when(!empty($existingUserIds), fn ($q) => $q->whereNotIn('id', $existingUserIds))
            ->get();

        foreach ($missingDistributors as $dist) {
            MerchantAccount::query()->create([
                'name' => $dist->name,
                'type' => MerchantAccount::TYPE_DISTRIBUTOR,
                'user_id' => $dist->id,
                'phone' => $dist->phone ? SmsService::toLocalPalestinianMobile($dist->phone) : null,
                'governorate_id' => $dist->governorate_id,
                'address' => $dist->organization_name,
                'opening_balance_nis' => 0,
                'is_active' => (bool) $dist->is_active,
            ]);
        }
    }

    public function updatedSearch(): void { $this->resetPage(); }
    public function updatedFilterType(): void { $this->resetPage(); }
    public function updatedFilterBalance(): void { $this->resetPage(); }
    public function updatedTxSearch(): void { $this->resetPage(); }
    public function updatedTxFilterAccountId(): void { $this->resetPage(); }
    public function updatedTxFilterType(): void { $this->resetPage(); }
    public function updatedTxFilterMethod(): void { $this->resetPage(); }
    public function updatedTxDateFrom(): void { $this->resetPage(); }
    public function updatedTxDateTo(): void { $this->resetPage(); }

    public function resetAccountFilters(): void
    {
        $this->search = '';
        $this->filterType = 'all';
        $this->filterBalance = 'all';
        $this->resetPage();
    }

    public function resetTxFilters(): void
    {
        $this->txSearch = '';
        $this->txFilterAccountId = '';
        $this->txFilterType = 'all';
        $this->txFilterMethod = 'all';
        $this->txDateFrom = '';
        $this->txDateTo = '';
        $this->resetPage();
    }

    // ==================== MERCHANT ACCOUNT MODAL ====================
    public function openCreateAccountModal(string $defaultType = MerchantAccount::TYPE_WHOLESALER): void
    {
        $this->resetValidation();
        $this->editingAccountId = null;
        $this->accName = '';
        $this->accType = in_array($defaultType, [MerchantAccount::TYPE_WHOLESALER, MerchantAccount::TYPE_DISTRIBUTOR], true)
            ? $defaultType
            : MerchantAccount::TYPE_WHOLESALER;
        $this->accUserId = null;
        $this->accPhone = '';
        $this->accGovernorateId = null;
        $this->accAddress = '';
        $this->accOpeningBalance = '0';
        $this->accNotes = '';
        $this->accIsActive = true;
        $this->showAccountModal = true;
    }

    public function openEditAccountModal(int $accountId): void
    {
        $acc = MerchantAccount::query()->find($accountId);
        if (!$acc) {
            return;
        }
        $this->resetValidation();
        $this->editingAccountId = $acc->id;
        $this->accName = $acc->name;
        $this->accType = $acc->type;
        $this->accUserId = $acc->user_id;
        $this->accPhone = $acc->phone ? SmsService::toLocalPalestinianMobile($acc->phone) : '';
        $this->accGovernorateId = $acc->governorate_id;
        $this->accAddress = (string) ($acc->address ?? '');
        $this->accOpeningBalance = number_format((float) $acc->opening_balance_nis, 2, '.', '');
        $this->accNotes = (string) ($acc->notes ?? '');
        $this->accIsActive = (bool) $acc->is_active;
        $this->showAccountModal = true;
    }

    public function closeAccountModal(): void
    {
        $this->showAccountModal = false;
        $this->editingAccountId = null;
        $this->resetValidation();
    }

    public function saveAccount(): void
    {
        $this->accPhone = trim($this->accPhone) !== '' ? substr(preg_replace('/\D+/', '', $this->accPhone), 0, 10) : '';

        $this->validate([
            'accName' => 'required|string|max:160',
            'accType' => 'required|in:wholesaler,distributor',
            'accPhone' => ['nullable', 'regex:' . SmsService::LOCAL_MOBILE_REGEX],
            'accGovernorateId' => 'nullable|exists:governorates,id',
            'accAddress' => 'nullable|string|max:255',
            'accOpeningBalance' => 'required|numeric|min:0|max:99999999',
            'accNotes' => 'nullable|string|max:1000',
            'accIsActive' => 'boolean',
        ], [
            'accName.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال اسم التاجر أو الموزع.' : 'Merchant or distributor name is required.',
            'accPhone.regex' => SmsService::mobileValidationMessage(),
            'accOpeningBalance.numeric' => app()->getLocale() === 'ar' ? 'يرجى إدخال رصيد افتتاحي رقمي صحيح.' : 'Opening balance must be numeric.',
        ]);

        $payload = [
            'name' => trim($this->accName),
            'type' => $this->accType,
            'phone' => $this->accPhone !== '' ? $this->accPhone : null,
            'governorate_id' => $this->accGovernorateId ?: null,
            'address' => trim($this->accAddress) !== '' ? trim($this->accAddress) : null,
            'opening_balance_nis' => round((float) $this->accOpeningBalance, 2),
            'notes' => trim($this->accNotes) !== '' ? trim($this->accNotes) : null,
            'is_active' => $this->accIsActive,
        ];

        if ($this->editingAccountId) {
            $acc = MerchantAccount::query()->findOrFail($this->editingAccountId);
            $acc->update($payload);
            ActivityLog::record(
                'accounts',
                'merchant_account.updated',
                "تعديل حساب التاجر/الموزع: {$acc->name} ({$acc->shortTypeLabel(true)})",
                "Updated merchant account: {$acc->name}",
                $acc
            );
            $this->notice = app()->getLocale() === 'ar'
                ? "تم تحديث بيانات حساب «{$acc->name}» بنجاح."
                : "Updated account '{$acc->name}' successfully.";
        } else {
            $acc = MerchantAccount::query()->create($payload);
            ActivityLog::record(
                'accounts',
                'merchant_account.created',
                "إضافة حساب جديد في إدارة الحسابات: {$acc->name} ({$acc->shortTypeLabel(true)})",
                "Created merchant account: {$acc->name}",
                $acc
            );
            $this->notice = app()->getLocale() === 'ar'
                ? "تمت إضافة حساب «{$acc->name}» بنجاح."
                : "Created account '{$acc->name}' successfully.";
        }

        $this->closeAccountModal();
    }

    // ==================== RECORD PAYMENT / CHARGE MODAL ====================
    public function openTxModal(?int $accountId = null, string $type = MerchantTransaction::TYPE_PAYMENT): void
    {
        $this->resetValidation();
        $this->txAccountId = $accountId;
        $this->txType = in_array($type, [MerchantTransaction::TYPE_PAYMENT, MerchantTransaction::TYPE_CHARGE], true)
            ? $type
            : MerchantTransaction::TYPE_PAYMENT;
        $this->txAmountNis = '';
        $this->txPaymentMethod = $this->txType === MerchantTransaction::TYPE_PAYMENT ? 'cash' : '';
        $this->txReferenceNo = '';
        $this->txDate = now()->format('Y-m-d');
        $this->txDescription = '';
        $this->txNotes = '';
        $this->showTxModal = true;
    }

    public function closeTxModal(): void
    {
        $this->showTxModal = false;
        $this->resetValidation();
    }

    public function saveTransaction(): void
    {
        $rules = [
            'txAccountId' => 'required|exists:merchant_accounts,id',
            'txType' => 'required|in:payment,charge',
            'txAmountNis' => 'required|numeric|min:0.01|max:99999999',
            'txDate' => 'required|date',
            'txReferenceNo' => 'nullable|string|max:80',
            'txDescription' => 'nullable|string|max:255',
            'txNotes' => 'nullable|string|max:1000',
        ];
        if ($this->txType === MerchantTransaction::TYPE_PAYMENT) {
            $rules['txPaymentMethod'] = 'required|in:cash,bank_transfer,jawwal_pay,check,other';
        }

        $this->validate($rules, [
            'txAccountId.required' => app()->getLocale() === 'ar' ? 'يرجى اختيار التاجر أو الموزع.' : 'Please select a merchant or distributor.',
            'txAmountNis.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال المبلغ بالشيكل.' : 'Please enter the amount in NIS.',
            'txAmountNis.min' => app()->getLocale() === 'ar' ? 'المبلغ يجب أن يكون أكبر من صفر.' : 'Amount must be greater than zero.',
            'txDate.required' => app()->getLocale() === 'ar' ? 'يرجى تحديد تاريخ الحركة.' : 'Please enter transaction date.',
        ]);

        $account = MerchantAccount::query()->findOrFail($this->txAccountId);
        $amount = round((float) $this->txAmountNis, 2);

        $tx = MerchantTransaction::query()->create([
            'merchant_account_id' => $account->id,
            'type' => $this->txType,
            'amount_nis' => $amount,
            'payment_method' => $this->txType === MerchantTransaction::TYPE_PAYMENT ? ($this->txPaymentMethod ?: 'cash') : null,
            'reference_no' => trim($this->txReferenceNo) !== '' ? trim($this->txReferenceNo) : null,
            'transaction_date' => $this->txDate,
            'description' => trim($this->txDescription) !== ''
                ? trim($this->txDescription)
                : ($this->txType === MerchantTransaction::TYPE_PAYMENT ? 'دفعة مالية مسدّدة' : 'فاتورة / مستحق مالي'),
            'notes' => trim($this->txNotes) !== '' ? trim($this->txNotes) : null,
            'recorded_by' => auth()->id(),
        ]);

        $isPayment = $this->txType === MerchantTransaction::TYPE_PAYMENT;
        ActivityLog::record(
            'accounts',
            $isPayment ? 'merchant_transaction.payment_recorded' : 'merchant_transaction.charge_recorded',
            ($isPayment ? 'تسجيل دفعة مالية' : 'تسجيل مستحق/فاتورة') . " بمبلغ ₪" . number_format($amount, 2) . " لحساب: {$account->name}",
            ($isPayment ? 'Recorded payment' : 'Recorded charge') . " of ₪" . number_format($amount, 2) . " for {$account->name}",
            $tx
        );

        $remaining = $account->remainingBalanceNis();
        $this->closeTxModal();
        $this->notice = app()->getLocale() === 'ar'
            ? ($isPayment
                ? "تم تسجيل دفعة مالية بمبلغ ₪" . number_format($amount, 2) . " لحساب «{$account->name}» — المتبقي حالياً: ₪" . number_format($remaining, 2)
                : "تم تسجيل مستحق مالي بمبلغ ₪" . number_format($amount, 2) . " لحساب «{$account->name}» — المتبقي حالياً: ₪" . number_format($remaining, 2))
            : "Recorded ₪" . number_format($amount, 2) . " for '{$account->name}'. Remaining: ₪" . number_format($remaining, 2);
    }

    public function deleteTransaction(int $txId): void
    {
        $tx = MerchantTransaction::query()->with('account')->find($txId);
        if (!$tx) {
            return;
        }
        $accName = $tx->account?->name ?? '—';
        $amt = number_format((float) $tx->amount_nis, 2);
        $tx->delete();

        ActivityLog::record(
            'accounts',
            'merchant_transaction.deleted',
            "حذف حركة مالية (₪{$amt}) من حساب: {$accName}",
            "Deleted transaction (₪{$amt}) from {$accName}"
        );

        $this->notice = app()->getLocale() === 'ar'
            ? "تم حذف الحركة المالية (₪{$amt}) وتحديث رصيد الحساب."
            : "Transaction (₪{$amt}) deleted and balance recalculated.";
    }

    // ==================== INTERACTIVE ACCOUNT STATEMENT MODAL ====================
    public function openStatement(int $accountId): void
    {
        $this->statementAccountId = $accountId;
        $this->stmtDateFrom = '';
        $this->stmtDateTo = '';
    }

    public function closeStatement(): void
    {
        $this->statementAccountId = null;
        $this->stmtDateFrom = '';
        $this->stmtDateTo = '';
    }

    public function render()
    {
        $tablesReady = Schema::hasTable('merchant_accounts') && Schema::hasTable('merchant_transactions');
        if (!$tablesReady) {
            return view('livewire.admin-accounts', [
                'tablesReady' => false,
                'accounts' => collect(),
                'allAccounts' => collect(),
                'transactions' => null,
                'governorates' => collect(),
                'summary' => ['total_charges' => 0, 'total_payments' => 0, 'total_remaining' => 0, 'wholesalers' => 0, 'distributors' => 0],
                'statementAccount' => null,
                'statementRows' => collect(),
                'statementOpening' => 0.0,
                'statementTotals' => ['charges' => 0.0, 'payments' => 0.0, 'closing' => 0.0],
            ]);
        }

        // Load all accounts with aggregated sums in ONE clean query
        $allAccounts = MerchantAccount::query()
            ->with('governorate')
            ->withSum(['transactions as charges_sum' => fn ($q) => $q->where('type', MerchantTransaction::TYPE_CHARGE)], 'amount_nis')
            ->withSum(['transactions as payments_sum' => fn ($q) => $q->where('type', MerchantTransaction::TYPE_PAYMENT)], 'amount_nis')
            ->withCount('transactions')
            ->orderBy('type')
            ->orderBy('name')
            ->get();

        $summary = [
            'total_charges' => round($allAccounts->sum(fn (MerchantAccount $a) => $a->totalChargesNis()), 2),
            'total_payments' => round($allAccounts->sum(fn (MerchantAccount $a) => $a->totalPaymentsNis()), 2),
            'total_remaining' => round($allAccounts->sum(fn (MerchantAccount $a) => $a->remainingBalanceNis()), 2),
            'wholesalers' => $allAccounts->where('type', MerchantAccount::TYPE_WHOLESALER)->count(),
            'distributors' => $allAccounts->where('type', MerchantAccount::TYPE_DISTRIBUTOR)->count(),
        ];

        $filteredAccounts = $allAccounts->filter(function (MerchantAccount $acc) {
            if ($this->filterType !== 'all' && $acc->type !== $this->filterType) {
                return false;
            }
            $rem = $acc->remainingBalanceNis();
            if ($this->filterBalance === 'due' && $rem <= 0) {
                return false;
            }
            if ($this->filterBalance === 'settled' && $rem > 0) {
                return false;
            }
            if (trim($this->search) !== '') {
                $needle = mb_strtolower(trim($this->search));
                $hay = mb_strtolower(implode(' ', array_filter([
                    $acc->name,
                    $acc->phone,
                    $acc->address,
                    $acc->governorate?->name_ar,
                    $acc->governorate?->name_en,
                ])));
                if (!str_contains($hay, $needle)) {
                    return false;
                }
            }
            return true;
        })->values();

        // Transactions ledger (only queried when on 'transactions' tab)
        $transactions = null;
        if ($this->activeTab === 'transactions') {
            $txQ = MerchantTransaction::query()
                ->with(['account', 'recorder'])
                ->orderByDesc('transaction_date')
                ->orderByDesc('id');

            if ($this->txFilterAccountId !== '') {
                $txQ->where('merchant_account_id', (int) $this->txFilterAccountId);
            }
            if ($this->txFilterType !== 'all') {
                $txQ->where('type', $this->txFilterType);
            }
            if ($this->txFilterMethod !== 'all') {
                $txQ->where('payment_method', $this->txFilterMethod);
            }
            if ($this->txDateFrom !== '') {
                $txQ->whereDate('transaction_date', '>=', $this->txDateFrom);
            }
            if ($this->txDateTo !== '') {
                $txQ->whereDate('transaction_date', '<=', $this->txDateTo);
            }
            if (trim($this->txSearch) !== '') {
                $term = '%' . trim($this->txSearch) . '%';
                $txQ->where(function ($q) use ($term) {
                    $q->where('reference_no', 'like', $term)
                      ->orWhere('description', 'like', $term)
                      ->orWhere('notes', 'like', $term)
                      ->orWhereHas('account', fn ($aq) => $aq->where('name', 'like', $term)->orWhere('phone', 'like', $term));
                });
            }

            $transactions = $txQ->paginate(20);
        }

        // Interactive Statement Modal Data
        $statementAccount = null;
        $statementRows = collect();
        $statementOpening = 0.0;
        $statementTotals = ['charges' => 0.0, 'payments' => 0.0, 'closing' => 0.0];

        if ($this->statementAccountId) {
            $statementAccount = MerchantAccount::query()->with('governorate')->find($this->statementAccountId);
            if ($statementAccount) {
                $statementOpening = (float) $statementAccount->opening_balance_nis;

                if ($this->stmtDateFrom !== '') {
                    $priorCharges = (float) $statementAccount->transactions()
                        ->where('type', MerchantTransaction::TYPE_CHARGE)
                        ->whereDate('transaction_date', '<', $this->stmtDateFrom)
                        ->sum('amount_nis');
                    $priorPayments = (float) $statementAccount->transactions()
                        ->where('type', MerchantTransaction::TYPE_PAYMENT)
                        ->whereDate('transaction_date', '<', $this->stmtDateFrom)
                        ->sum('amount_nis');
                    $statementOpening = round($statementOpening + $priorCharges - $priorPayments, 2);
                }

                $stmtTxQ = $statementAccount->transactions()
                    ->with('recorder')
                    ->orderBy('transaction_date')
                    ->orderBy('id');

                if ($this->stmtDateFrom !== '') {
                    $stmtTxQ->whereDate('transaction_date', '>=', $this->stmtDateFrom);
                }
                if ($this->stmtDateTo !== '') {
                    $stmtTxQ->whereDate('transaction_date', '<=', $this->stmtDateTo);
                }

                $running = $statementOpening;
                $periodCharges = 0.0;
                $periodPayments = 0.0;

                foreach ($stmtTxQ->get() as $tx) {
                    $amt = (float) $tx->amount_nis;
                    if ($tx->type === MerchantTransaction::TYPE_CHARGE) {
                        $running = round($running + $amt, 2);
                        $periodCharges = round($periodCharges + $amt, 2);
                    } else {
                        $running = round($running - $amt, 2);
                        $periodPayments = round($periodPayments + $amt, 2);
                    }
                    $statementRows->push([
                        'tx' => $tx,
                        'running_balance' => $running,
                    ]);
                }

                $statementTotals = [
                    'charges' => $periodCharges,
                    'payments' => $periodPayments,
                    'closing' => $running,
                ];
            }
        }

        return view('livewire.admin-accounts', [
            'tablesReady' => true,
            'accounts' => $filteredAccounts,
            'allAccounts' => $allAccounts,
            'transactions' => $transactions,
            'governorates' => $this->showAccountModal ? Governorate::query()->orderBy('sort_order')->get() : collect(),
            'summary' => $summary,
            'statementAccount' => $statementAccount,
            'statementRows' => $statementRows->reverse()->values(),
            'statementOpening' => $statementOpening,
            'statementTotals' => $statementTotals,
        ]);
    }
}
