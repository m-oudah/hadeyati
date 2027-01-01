<?php

namespace App\Http\Controllers;

use App\Models\MerchantAccount;
use App\Models\MerchantTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAccountsController extends Controller
{
    public function printStatement(Request $request, MerchantAccount $merchantAccount): View
    {
        abort_unless($request->user()?->hasPermission('admin.accounts'), 403);

        $merchantAccount->load('governorate');

        $dateFrom = trim((string) $request->query('from', ''));
        $dateTo = trim((string) $request->query('to', ''));

        $openingBalance = (float) $merchantAccount->opening_balance_nis;

        if ($dateFrom !== '') {
            $priorCharges = (float) $merchantAccount->transactions()
                ->where('type', MerchantTransaction::TYPE_CHARGE)
                ->whereDate('transaction_date', '<', $dateFrom)
                ->sum('amount_nis');
            $priorPayments = (float) $merchantAccount->transactions()
                ->where('type', MerchantTransaction::TYPE_PAYMENT)
                ->whereDate('transaction_date', '<', $dateFrom)
                ->sum('amount_nis');
            $openingBalance = round($openingBalance + $priorCharges - $priorPayments, 2);
        }

        $txQuery = $merchantAccount->transactions()
            ->with('recorder')
            ->orderBy('transaction_date')
            ->orderBy('id');

        if ($dateFrom !== '') {
            $txQuery->whereDate('transaction_date', '>=', $dateFrom);
        }
        if ($dateTo !== '') {
            $txQuery->whereDate('transaction_date', '<=', $dateTo);
        }

        $running = $openingBalance;
        $periodCharges = 0.0;
        $periodPayments = 0.0;
        $rows = [];

        foreach ($txQuery->get() as $tx) {
            $amt = (float) $tx->amount_nis;
            if ($tx->type === MerchantTransaction::TYPE_CHARGE) {
                $running = round($running + $amt, 2);
                $periodCharges = round($periodCharges + $amt, 2);
            } else {
                $running = round($running - $amt, 2);
                $periodPayments = round($periodPayments + $amt, 2);
            }
            $rows[] = [
                'tx' => $tx,
                'running_balance' => $running,
            ];
        }

        return view('admin.account-statement-print', [
            'account' => $merchantAccount,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'openingBalance' => $openingBalance,
            'periodCharges' => $periodCharges,
            'periodPayments' => $periodPayments,
            'closingBalance' => $running,
            'rows' => array_reverse($rows),
        ]);
    }

    public function printDistributorStatement(Request $request): View
    {
        $user = $request->user();
        abort_unless($user && $user->isDistributor(), 403);

        $account = MerchantAccount::query()
            ->with('governorate')
            ->where('user_id', $user->id)
            ->firstOrFail();

        $dateFrom = trim((string) $request->query('from', ''));
        $dateTo = trim((string) $request->query('to', ''));

        $openingBalance = (float) $account->opening_balance_nis;

        if ($dateFrom !== '') {
            $priorCharges = (float) $account->transactions()
                ->where('type', MerchantTransaction::TYPE_CHARGE)
                ->whereDate('transaction_date', '<', $dateFrom)
                ->sum('amount_nis');
            $priorPayments = (float) $account->transactions()
                ->where('type', MerchantTransaction::TYPE_PAYMENT)
                ->whereDate('transaction_date', '<', $dateFrom)
                ->sum('amount_nis');
            $openingBalance = round($openingBalance + $priorCharges - $priorPayments, 2);
        }

        $txQuery = $account->transactions()
            ->orderBy('transaction_date')
            ->orderBy('id');

        if ($dateFrom !== '') {
            $txQuery->whereDate('transaction_date', '>=', $dateFrom);
        }
        if ($dateTo !== '') {
            $txQuery->whereDate('transaction_date', '<=', $dateTo);
        }

        $running = $openingBalance;
        $periodCharges = 0.0;
        $periodPayments = 0.0;
        $rows = [];

        foreach ($txQuery->get() as $tx) {
            $amt = (float) $tx->amount_nis;
            if ($tx->type === MerchantTransaction::TYPE_CHARGE) {
                $running = round($running + $amt, 2);
                $periodCharges = round($periodCharges + $amt, 2);
            } else {
                $running = round($running - $amt, 2);
                $periodPayments = round($periodPayments + $amt, 2);
            }
            $rows[] = [
                'tx' => $tx,
                'running_balance' => $running,
            ];
        }

        return view('admin.account-statement-print', [
            'account' => $account,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'openingBalance' => $openingBalance,
            'periodCharges' => $periodCharges,
            'periodPayments' => $periodPayments,
            'closingBalance' => $running,
            'rows' => array_reverse($rows),
        ]);
    }
}
