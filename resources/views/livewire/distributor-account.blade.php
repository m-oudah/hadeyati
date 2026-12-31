@php $isAr = app()->getLocale() === 'ar'; @endphp

<div class="space-y-6">
    @if(!$tablesReady)
        <div class="bg-white rounded-3xl border border-sanad-border p-8 text-center text-xs text-slate-500 font-bold">
            {{ $isAr ? 'خدمة إدارة الحساب قيد التفعيل.' : 'Account ledger is being initialized.' }}
        </div>
    @else
        <!-- Header & Print Statement Action -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-sanad-primary flex items-center gap-2">
                    <span>💼</span>
                    <span>{{ $isAr ? 'الملف المالي' : 'Financial Profile' }}</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5 font-semibold">
                    {{ $isAr
                        ? 'متابعة المبالغ المستحقة لك والدفعات المالية التي استلمتها من إدارة منصة هديتي بالشيكل (₪).'
                        : 'Track your amounts due and payments received from Hadeyati administration in NIS (₪).' }}
                </p>
            </div>

            <a href="{{ route('distributor.account.statement', array_filter(['from' => $dateFrom ?: null, 'to' => $dateTo ?: null])) }}"
               target="_blank"
               class="px-5 py-2.5 rounded-xl bg-sanad-primary text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                🖨 {{ $isAr ? 'طباعة كشف الحساب (PDF)' : 'Print Account Statement' }}
            </a>
        </div>

        <!-- 4 Financial Summary KPIs -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'إجمالي المبالغ المستحقة (₪)' : 'Total Due (₪)' }}</div>
                <div class="text-2xl font-black text-sanad-primary mt-1 ltr-num">₪{{ number_format($summary['total_charges'], 2) }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'إجمالي الدفعات المستلمة (₪)' : 'Payments Received (₪)' }}</div>
                <div class="text-2xl font-black text-sanad-emerald mt-1 ltr-num">₪{{ number_format($summary['total_payments'], 2) }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-gold/45 p-4 shadow-sm bg-sanad-goldLight/30">
                <div class="text-[11px] font-bold text-sanad-goldDark">{{ $isAr ? 'الرصيد المتبقي لك (₪)' : 'Remaining Balance (₪)' }}</div>
                <div class="text-2xl font-black {{ $summary['remaining'] > 0 ? 'text-sanad-goldDark' : 'text-sanad-emerald' }} mt-1 ltr-num">
                    ₪{{ number_format($summary['remaining'], 2) }}
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'عدد الحركات المالية' : 'Recorded Transactions' }}</div>
                <div class="text-2xl font-black text-sanad-slate mt-1 ltr-num">{{ $summary['tx_count'] }}</div>
            </div>
        </div>

        <!-- Filters Bar -->
        <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                <div class="lg:col-span-4">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث بالبيان أو رقم السند' : 'Search Description or Ref #' }}</label>
                    <input type="text" wire:model.live.debounce.250ms="search"
                           placeholder="🔍 {{ $isAr ? 'ابحث في البيان، المرجع، طريقة الدفع...' : 'Search description, ref #...' }}"
                           class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3.5 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'نوع الحركة' : 'Type' }}</label>
                    <select wire:model.live="filterType" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold text-sanad-primary">
                        <option value="all">{{ $isAr ? 'الكل' : 'All' }}</option>
                        <option value="payment">💵 {{ $isAr ? 'دفعات مستلمة' : 'Payments Received' }}</option>
                        <option value="charge">🧾 {{ $isAr ? 'مبالغ مستحقة' : 'Amounts Due' }}</option>
                    </select>
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'من تاريخ' : 'From Date' }}</label>
                    <input type="date" wire:model.live="dateFrom" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold">
                </div>
                <div class="lg:col-span-2">
                    <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'إلى تاريخ' : 'To Date' }}</label>
                    <input type="date" wire:model.live="dateTo" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold">
                </div>
                <div class="lg:col-span-2">
                    <button type="button" wire:click="resetFilters"
                            class="w-full h-10 rounded-xl border border-sanad-border bg-white text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                        ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Account Transactions Table -->
        <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-5 py-3.5 border-b border-sanad-border flex flex-wrap items-center justify-between gap-2">
                <span class="font-extrabold text-sanad-primary text-sm">
                    📄 {{ $isAr ? 'سجل الحركات المالية وكشف الحساب' : 'Account Ledger & Payments History' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $rows->count() }})</span>
                </span>
                @if($summary['opening'] > 0)
                    <span class="px-3 py-1 rounded-full bg-sanad-surface border border-sanad-border text-[11px] font-extrabold text-slate-600 ltr-num">
                        {{ $isAr ? 'الرصيد الافتتاحي:' : 'Opening Balance:' }} ₪{{ number_format($summary['opening'], 2) }}
                    </span>
                @endif
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500 border-b border-sanad-border">
                        <tr>
                            <th class="px-4 py-3.5 text-start">{{ $isAr ? 'التاريخ' : 'Date' }}</th>
                            <th class="px-4 py-3.5 text-center">{{ $isAr ? 'نوع الحركة' : 'Type' }}</th>
                            <th class="px-4 py-3.5 text-start">{{ $isAr ? 'البيان والمرجع' : 'Description & Ref' }}</th>
                            <th class="px-4 py-3.5 text-center">{{ $isAr ? 'مستحق (+)' : 'Due (+)' }}</th>
                            <th class="px-4 py-3.5 text-center">{{ $isAr ? 'دفعة مستلمة (−)' : 'Received (−)' }}</th>
                            <th class="px-4 py-3.5 text-center">{{ $isAr ? 'الرصيد التراكمي' : 'Running Balance' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($rows as $row)
                            @php
                                $tx = $row['tx'];
                                $isPay = $tx->type === \App\Models\MerchantTransaction::TYPE_PAYMENT;
                            @endphp
                            <tr wire:key="dist-acc-tx-{{ $tx->id }}" class="hover:bg-sanad-surface/50 transition">
                                <td class="px-4 py-3.5 font-bold text-slate-600 whitespace-nowrap">
                                    <span class="ltr-num">{{ $tx->transaction_date?->format('Y-m-d') }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $isPay ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-sanad-goldLight text-sanad-goldDark' }}">
                                        {{ $isPay ? ($isAr ? '💵 دفعة مستلمة' : '💵 Payment') : ($isAr ? '🧾 مبلغ مستحق' : '🧾 Due Charge') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    <div class="font-extrabold text-sanad-slate">{{ $tx->description }}</div>
                                    <div class="text-[11px] text-slate-400 mt-0.5">
                                        @if($tx->payment_method) <span>{{ $tx->paymentMethodLabel($isAr) }}</span> @endif
                                        @if($tx->reference_no) <span class="ltr-num">• #{{ $tx->reference_no }}</span> @endif
                                        @if($tx->notes) <span>• {{ $tx->notes }}</span> @endif
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 text-center font-black text-sanad-goldDark">
                                    @if(!$isPay)
                                        <span class="ltr-num">₪{{ number_format((float) $tx->amount_nis, 2) }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center font-black text-sanad-emerald">
                                    @if($isPay)
                                        <span class="ltr-num">₪{{ number_format((float) $tx->amount_nis, 2) }}</span>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center font-black text-sanad-primary">
                                    <span class="ltr-num">₪{{ number_format($row['running_balance'], 2) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center text-slate-400 text-xs font-semibold">
                                    {{ $isAr ? 'لا توجد حركات مالية مسجّلة على حسابك حتى الآن.' : 'No financial transactions recorded on your account yet.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
