<?php

namespace App\Livewire;

use App\Models\MerchantAccount;
use App\Models\MerchantTransaction;
use App\Services\SmsService;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class DistributorAccount extends Component
{
    public string $filterType = 'all'; // all | payment | charge
    public string $dateFrom = '';
    public string $dateTo = '';
    public string $search = '';

    public function resetFilters(): void
    {
        $this->filterType = 'all';
        $this->dateFrom = '';
        $this->dateTo = '';
        $this->search = '';
    }

    public function render()
    {
        $tablesReady = Schema::hasTable('merchant_accounts') && Schema::hasTable('merchant_transactions');
        if (!$tablesReady) {
            return view('livewire.distributor-account', [
                'tablesReady' => false,
                'account' => null,
                'summary' => ['opening' => 0, 'total_charges' => 0, 'total_payments' => 0, 'remaining' => 0, 'tx_count' => 0],
                'periodOpening' => 0.0,
                'rows' => collect(),
            ]);
        }

        $user = auth()->user();

        $account = MerchantAccount::query()
            ->with('governorate')
            ->where('user_id', $user->id)
            ->first();

        if (!$account) {
            $account = MerchantAccount::query()->create([
                'name' => $user->name,
                'type' => MerchantAccount::TYPE_DISTRIBUTOR,
                'user_id' => $user->id,
                'phone' => $user->phone ? SmsService::toLocalPalestinianMobile($user->phone) : null,
                'governorate_id' => $user->governorate_id,
                'address' => $user->organization_name,
                'opening_balance_nis' => 0,
                'is_active' => (bool) $user->is_active,
            ]);
            $account->load('governorate');
        }

        $allCharges = (float) $account->transactions()->where('type', MerchantTransaction::TYPE_CHARGE)->sum('amount_nis');
        $allPayments = (float) $account->transactions()->where('type', MerchantTransaction::TYPE_PAYMENT)->sum('amount_nis');
        $totalCharges = round((float) $account->opening_balance_nis + $allCharges, 2);
        $totalPayments = round($allPayments, 2);
        $remaining = round($totalCharges - $totalPayments, 2);

        $summary = [
            'opening' => (float) $account->opening_balance_nis,
            'total_charges' => $totalCharges,
            'total_payments' => $totalPayments,
            'remaining' => $remaining,
            'tx_count' => $account->transactions()->count(),
        ];

        // Compute opening balance as of dateFrom for accurate running balance
        $periodOpening = (float) $account->opening_balance_nis;
        if ($this->dateFrom !== '') {
            $priorCharges = (float) $account->transactions()
                ->where('type', MerchantTransaction::TYPE_CHARGE)
                ->whereDate('transaction_date', '<', $this->dateFrom)
                ->sum('amount_nis');
            $priorPayments = (float) $account->transactions()
                ->where('type', MerchantTransaction::TYPE_PAYMENT)
                ->whereDate('transaction_date', '<', $this->dateFrom)
                ->sum('amount_nis');
            $periodOpening = round($periodOpening + $priorCharges - $priorPayments, 2);
        }

        $txQuery = $account->transactions()
            ->orderBy('transaction_date')
            ->orderBy('id');

        if ($this->dateFrom !== '') {
            $txQuery->whereDate('transaction_date', '>=', $this->dateFrom);
        }
        if ($this->dateTo !== '') {
            $txQuery->whereDate('transaction_date', '<=', $this->dateTo);
        }

        $running = $periodOpening;
        $rows = collect();
        $searchNeedle = mb_strtolower(trim($this->search));

        foreach ($txQuery->get() as $tx) {
            $amt = (float) $tx->amount_nis;
            if ($tx->type === MerchantTransaction::TYPE_CHARGE) {
                $running = round($running + $amt, 2);
            } else {
                $running = round($running - $amt, 2);
            }

            if ($this->filterType !== 'all' && $tx->type !== $this->filterType) {
                continue;
            }
            if ($searchNeedle !== '') {
                $hay = mb_strtolower(implode(' ', array_filter([
                    $tx->description,
                    $tx->reference_no,
                    $tx->notes,
                    $tx->paymentMethodLabel(true),
                    $tx->paymentMethodLabel(false),
                ])));
                if (!str_contains($hay, $searchNeedle)) {
                    continue;
                }
            }

            $rows->push([
                'tx' => $tx,
                'running_balance' => $running,
            ]);
        }

        return view('livewire.distributor-account', [
            'tablesReady' => true,
            'account' => $account,
            'summary' => $summary,
            'periodOpening' => $periodOpening,
            'rows' => $rows->reverse()->values(),
        ]);
    }
}
