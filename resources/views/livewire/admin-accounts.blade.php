@php
    $isAr = app()->getLocale() === 'ar';
    $paymentMethods = \App\Models\MerchantTransaction::paymentMethodOptions($isAr);
@endphp

<div class="space-y-6">
    @if(!$tablesReady)
        <div class="bg-white rounded-3xl border border-sanad-gold/50 p-8 text-center space-y-3 shadow-sm">
            <div class="text-3xl">💼</div>
            <h1 class="text-lg font-black text-sanad-primary">{{ $isAr ? 'جداول إدارة الحسابات غير مُنشأة بعد' : 'Accounts Tables Not Migrated Yet' }}</h1>
            <p class="text-xs text-slate-600">{{ $isAr ? 'يرجى تشغيل أمر php artisan migrate --force لتفعيل وحدة إدارة الحسابات والدفعات المالية.' : 'Please run php artisan migrate --force to initialize the Accounts module.' }}</p>
        </div>
    @else
        <!-- Top Header & Quick Actions -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-xl sm:text-2xl font-black text-sanad-primary flex items-center gap-2">
                    <span>💼</span>
                    <span>{{ $activeTab === 'transactions' ? ($isAr ? 'سجل الدفعات والحركات المالية' : 'Financial Transactions Ledger') : ($isAr ? 'إدارة حسابات التجار والموزعين' : 'Merchants & Distributors Accounts') }}</span>
                </h1>
                <p class="text-xs text-slate-500 mt-0.5 font-semibold">
                    {{ $isAr
                        ? 'إدارة المستحقات والدفعات المالية لتجار الجملة والموزعين المعتمدين (نقاط التوزيع السوبرماركت) بالشيكل مع طباعة كشوف الحساب.'
                        : 'Track balances, payments, and printable statements for wholesalers and accredited distributors in NIS.' }}
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="button" wire:click="openTxModal(null, 'payment')"
                        class="px-4 py-2.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                    💵 {{ $isAr ? 'تسجيل دفعة مالية' : 'Record Payment' }}
                </button>
                <button type="button" wire:click="openTxModal(null, 'charge')"
                        class="px-4 py-2.5 rounded-xl bg-sanad-gold text-white text-xs font-extrabold hover:bg-sanad-goldDark transition shadow-sm">
                    🧾 {{ $isAr ? 'تسجيل مستحق / فاتورة' : 'Record Charge' }}
                </button>
                <button type="button" wire:click="openCreateAccountModal('wholesaler')"
                        class="px-4 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                    + {{ $isAr ? 'إضافة تاجر / موزع' : 'Add Merchant' }}
                </button>
            </div>
        </div>

        @if($notice)
            <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-5 py-3.5 text-xs sm:text-sm font-extrabold flex items-center justify-between gap-2 shadow-sm">
                <span>✓ {{ $notice }}</span>
                <button type="button" wire:click="$set('notice', null)" class="text-sanad-emeraldDark/70 hover:text-sanad-emeraldDark font-black">✕</button>
            </div>
        @endif

        <!-- 4 Financial KPI Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'إجمالي المستحقات (شيكل)' : 'Total Due (NIS)' }}</div>
                <div class="text-2xl font-black text-sanad-primary mt-1 ltr-num">₪{{ number_format($summary['total_charges'], 2) }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'إجمالي الدفعات المسدّدة (شيكل)' : 'Total Paid (NIS)' }}</div>
                <div class="text-2xl font-black text-sanad-emerald mt-1 ltr-num">₪{{ number_format($summary['total_payments'], 2) }}</div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-gold/45 p-4 shadow-sm bg-sanad-goldLight/30">
                <div class="text-[11px] font-bold text-sanad-goldDark">{{ $isAr ? 'المتبقي للدفع لجميع التجار' : 'Total Remaining Balance' }}</div>
                <div class="text-2xl font-black {{ $summary['total_remaining'] > 0 ? 'text-red-600' : 'text-sanad-emerald' }} mt-1 ltr-num">
                    ₪{{ number_format($summary['total_remaining'], 2) }}
                </div>
            </div>
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'التجار والموزعون المسجّلون' : 'Registered Accounts' }}</div>
                <div class="text-lg font-black text-sanad-primary mt-1 flex flex-wrap items-center gap-2">
                    <span class="px-2 py-0.5 rounded-lg bg-sanad-primaryLight text-sanad-primary text-xs ltr-num">🏭 {{ $summary['wholesalers'] }} {{ $isAr ? 'جملة' : 'Wholesalers' }}</span>
                    <span class="px-2 py-0.5 rounded-lg bg-sanad-goldLight text-sanad-goldDark text-xs ltr-num">🏪 {{ $summary['distributors'] }} {{ $isAr ? 'موزع' : 'Distributors' }}</span>
                </div>
            </div>
        </div>

        <!-- ==================== TAB 1: ACCOUNTS DIRECTORY ==================== -->
        @if($activeTab === 'accounts')
            <!-- Filters Card -->
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-5">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث بالاسم، الجوال، أو العنوان' : 'Search by Name, Phone, Address' }}</label>
                        <input type="text" wire:model.live.debounce.250ms="search"
                               placeholder="🔍 {{ $isAr ? 'ابحث عن تاجر جملة أو سوبرماركت...' : 'Search wholesaler or distributor...' }}"
                               class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3.5 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'تصنيف الحساب' : 'Account Type' }}</label>
                        <select wire:model.live="filterType" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold text-sanad-primary">
                            <option value="all">{{ $isAr ? 'الكل (جملة + موزعين)' : 'All Types' }}</option>
                            <option value="wholesaler">🏭 {{ $isAr ? 'تجار الجملة فقط' : 'Wholesalers Only' }}</option>
                            <option value="distributor">🏪 {{ $isAr ? 'الموزعون المعتمدون (السوبرماركت)' : 'Accredited Distributors' }}</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'حالة الرصيد' : 'Balance Status' }}</label>
                        <select wire:model.live="filterBalance" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold text-sanad-primary">
                            <option value="all">{{ $isAr ? 'جميع الحالات' : 'All' }}</option>
                            <option value="due">{{ $isAr ? 'له رصيد متبقي' : 'Has Balance Due' }}</option>
                            <option value="settled">{{ $isAr ? 'مسدّد بالكامل' : 'Settled' }}</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <button type="button" wire:click="resetAccountFilters"
                                class="w-full h-10 rounded-xl border border-sanad-border bg-white text-xs font-bold text-slate-600 hover:border-sanad-primary hover:text-sanad-primary transition">
                            ↺ {{ $isAr ? 'إعادة ضبط' : 'Reset' }}
                        </button>
                    </div>
                </div>
            </div>

            <!-- Accounts Table -->
            <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm">
                        <thead class="bg-sanad-surface text-xs text-slate-500 border-b border-sanad-border">
                            <tr>
                                <th class="px-4 py-3.5 text-start">{{ $isAr ? 'التاجر / الموزع المعتمد' : 'Merchant / Distributor' }}</th>
                                <th class="px-4 py-3.5 text-center">{{ $isAr ? 'التصنيف' : 'Type' }}</th>
                                <th class="px-4 py-3.5 text-start">{{ $isAr ? 'التواصل والمحافظة' : 'Contact & Area' }}</th>
                                <th class="px-4 py-3.5 text-center">{{ $isAr ? 'إجمالي المستحقات' : 'Total Due' }}</th>
                                <th class="px-4 py-3.5 text-center">{{ $isAr ? 'إجمالي المدفوع' : 'Total Paid' }}</th>
                                <th class="px-4 py-3.5 text-center">{{ $isAr ? 'المتبقي للدفع' : 'Remaining' }}</th>
                                <th class="px-4 py-3.5 text-end">{{ $isAr ? 'إجراءات وكشف الحساب' : 'Actions & Statement' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sanad-border">
                            @forelse($accounts as $acc)
                                @php
                                    $charges = $acc->totalChargesNis();
                                    $payments = $acc->totalPaymentsNis();
                                    $remaining = $acc->remainingBalanceNis();
                                    $isDist = $acc->type === \App\Models\MerchantAccount::TYPE_DISTRIBUTOR;
                                @endphp
                                <tr wire:key="acc-row-{{ $acc->id }}" class="hover:bg-sanad-surface/60 transition">
                                    <td class="px-4 py-3.5">
                                        <div class="font-black text-sanad-primary">{{ $acc->name }}</div>
                                        @if($acc->address)
                                            <div class="text-[11px] text-slate-500 mt-0.5 line-clamp-1">📍 {{ $acc->address }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $isDist ? 'bg-sanad-goldLight text-sanad-goldDark' : 'bg-sanad-primaryLight text-sanad-primary' }}">
                                            <span>{{ $isDist ? '🏪' : '🏭' }}</span>
                                            <span>{{ $acc->shortTypeLabel($isAr) }}</span>
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs">
                                        <div class="font-bold text-slate-700 ltr-num">{{ $acc->phone ?: '—' }}</div>
                                        <div class="text-[11px] text-slate-500">{{ $acc->governorate?->localized('name') ?? '—' }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-center font-extrabold text-sanad-slate ltr-num">
                                        ₪{{ number_format($charges, 2) }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center font-extrabold text-sanad-emerald ltr-num">
                                        ₪{{ number_format($payments, 2) }}
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        @if($remaining > 0)
                                            <span class="inline-block px-3 py-1 rounded-full bg-red-50 border border-red-200 text-red-700 font-black text-xs ltr-num">
                                                ₪{{ number_format($remaining, 2) }}
                                            </span>
                                        @elseif($remaining == 0)
                                            <span class="inline-block px-3 py-1 rounded-full bg-sanad-emeraldLight text-sanad-emerald font-black text-xs">
                                                ✓ {{ $isAr ? 'مسدّد (₪0)' : 'Settled (₪0)' }}
                                            </span>
                                        @else
                                            <span class="inline-block px-3 py-1 rounded-full bg-sky-50 border border-sky-200 text-sky-700 font-black text-xs ltr-num">
                                                +₪{{ number_format(abs($remaining), 2) }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 text-end">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                            <button type="button" wire:click="openTxModal({{ $acc->id }}, 'payment')"
                                                    title="{{ $isAr ? 'تسجيل دفعة مالية' : 'Record Payment' }}"
                                                    class="px-2.5 py-1.5 rounded-xl bg-sanad-emerald text-white text-[11px] font-extrabold hover:bg-sanad-emeraldDark transition">
                                                💵 {{ $isAr ? 'دفع' : 'Pay' }}
                                            </button>
                                            <button type="button" wire:click="openTxModal({{ $acc->id }}, 'charge')"
                                                    title="{{ $isAr ? 'تسجيل مستحق جديد' : 'Add Charge' }}"
                                                    class="px-2.5 py-1.5 rounded-xl bg-sanad-goldLight text-sanad-goldDark border border-sanad-gold/40 text-[11px] font-extrabold hover:bg-sanad-gold hover:text-white transition">
                                                🧾 {{ $isAr ? 'مستحق' : 'Charge' }}
                                            </button>
                                            <button type="button" wire:click="openStatement({{ $acc->id }})"
                                                    class="px-2.5 py-1.5 rounded-xl bg-sanad-primaryLight text-sanad-primary text-[11px] font-extrabold hover:bg-sanad-primary hover:text-white transition">
                                                📄 {{ $isAr ? 'كشف حساب' : 'Statement' }}
                                            </button>
                                            <a href="{{ route('admin.accounts.statement', $acc) }}" target="_blank"
                                               title="{{ $isAr ? 'طباعة كشف الحساب' : 'Print Statement' }}"
                                               class="px-2.5 py-1.5 rounded-xl border border-sanad-border bg-white text-slate-700 text-[11px] font-extrabold hover:border-sanad-primary hover:text-sanad-primary transition">
                                                🖨
                                            </a>
                                            <button type="button" wire:click="openEditAccountModal({{ $acc->id }})"
                                                    title="{{ $isAr ? 'تعديل البيانات' : 'Edit' }}"
                                                    class="px-2.5 py-1.5 rounded-xl border border-sanad-border bg-sanad-surface text-slate-600 text-[11px] font-extrabold hover:border-sanad-primary hover:text-sanad-primary transition">
                                                ✎
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-12 text-center text-slate-400 text-xs font-semibold">
                                        {{ $isAr ? 'لا توجد حسابات مطابقة لخيارات البحث.' : 'No matching merchant accounts found.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        <!-- ==================== TAB 2: ALL TRANSACTIONS LEDGER ==================== -->
        @else
            <div class="bg-white rounded-2xl border border-sanad-border p-4 shadow-sm">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'بحث بالبيان أو المرجع أو الاسم' : 'Search' }}</label>
                        <input type="text" wire:model.live.debounce.250ms="txSearch"
                               placeholder="🔍 {{ $isAr ? 'رقم السند، التاجر، البيان...' : 'Ref #, merchant...' }}"
                               class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                    </div>
                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'التاجر / الموزع' : 'Account' }}</label>
                        <select wire:model.live="txFilterAccountId" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold text-sanad-primary">
                            <option value="">{{ $isAr ? 'جميع التجار والموزعين' : 'All Accounts' }}</option>
                            @foreach($allAccounts as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->name }} ({{ $opt->shortTypeLabel($isAr) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'نوع الحركة' : 'Type' }}</label>
                        <select wire:model.live="txFilterType" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold text-sanad-primary">
                            <option value="all">{{ $isAr ? 'الكل' : 'All' }}</option>
                            <option value="payment">💵 {{ $isAr ? 'دفعة مسدّدة' : 'Payment' }}</option>
                            <option value="charge">🧾 {{ $isAr ? 'مستحق / فاتورة' : 'Charge' }}</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'من تاريخ' : 'From' }}</label>
                        <input type="date" wire:model.live="txDateFrom" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold">
                    </div>
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'إلى تاريخ' : 'To' }}</label>
                        <input type="date" wire:model.live="txDateTo" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-xs sm:text-sm">
                        <thead class="bg-sanad-surface text-xs text-slate-500 border-b border-sanad-border">
                            <tr>
                                <th class="px-4 py-3.5 text-start">{{ $isAr ? 'التاريخ' : 'Date' }}</th>
                                <th class="px-4 py-3.5 text-start">{{ $isAr ? 'التاجر / الموزع' : 'Account' }}</th>
                                <th class="px-4 py-3.5 text-center">{{ $isAr ? 'النوع' : 'Type' }}</th>
                                <th class="px-4 py-3.5 text-center">{{ $isAr ? 'المبلغ (شيكل)' : 'Amount (NIS)' }}</th>
                                <th class="px-4 py-3.5 text-start">{{ $isAr ? 'الطريقة والمرجع' : 'Method & Ref' }}</th>
                                <th class="px-4 py-3.5 text-start">{{ $isAr ? 'البيان والملاحظات' : 'Description' }}</th>
                                <th class="px-4 py-3.5 text-end">{{ $isAr ? 'إجراء' : 'Action' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-sanad-border">
                            @forelse($transactions as $tx)
                                @php $isPay = $tx->type === \App\Models\MerchantTransaction::TYPE_PAYMENT; @endphp
                                <tr wire:key="tx-row-{{ $tx->id }}" class="hover:bg-sanad-surface/50 transition">
                                    <td class="px-4 py-3 font-bold text-slate-600 ltr-num whitespace-nowrap">
                                        {{ $tx->transaction_date?->format('Y-m-d') }}
                                    </td>
                                    <td class="px-4 py-3">
                                        <div class="font-extrabold text-sanad-primary">{{ $tx->account?->name ?? '—' }}</div>
                                        <div class="text-[10px] text-slate-400 font-bold">{{ $tx->account?->shortTypeLabel($isAr) }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $isPay ? 'bg-sanad-emeraldLight text-sanad-emerald' : 'bg-sanad-goldLight text-sanad-goldDark' }}">
                                            {{ $isPay ? ($isAr ? '💵 دفعة مالية' : '💵 Payment') : ($isAr ? '🧾 مستحق / فاتورة' : '🧾 Charge') }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-center font-black ltr-num {{ $isPay ? 'text-sanad-emerald' : 'text-red-600' }}">
                                        {{ $isPay ? '−' : '+' }}₪{{ number_format((float) $tx->amount_nis, 2) }}
                                    </td>
                                    <td class="px-4 py-3 text-xs">
                                        <div class="font-bold text-slate-700">{{ $tx->paymentMethodLabel($isAr) }}</div>
                                        @if($tx->reference_no)
                                            <div class="text-[11px] text-slate-400 ltr-num">#{{ $tx->reference_no }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-600">
                                        <div class="font-bold">{{ $tx->description }}</div>
                                        @if($tx->notes)
                                            <div class="text-[11px] text-slate-400">{{ $tx->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-end">
                                        <button type="button" wire:click="deleteTransaction({{ $tx->id }})"
                                                wire:confirm="{{ $isAr ? 'هل أنت متأكد من حذف هذه الحركة المالية؟ سيتم إعادة احتساب رصيد التاجر تلقائياً.' : 'Delete this transaction and recalculate balance?' }}"
                                                class="px-2.5 py-1 rounded-lg bg-red-50 text-red-600 border border-red-200 text-[11px] font-extrabold hover:bg-red-600 hover:text-white transition">
                                            ✕
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-12 text-center text-slate-400 text-xs font-semibold">
                                        {{ $isAr ? 'لا توجد حركات مالية مسجّلة حتى الآن.' : 'No financial transactions recorded yet.' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($transactions && $transactions->hasPages())
                    <div class="px-5 py-4 border-t border-sanad-border bg-sanad-surface/50">
                        {{ $transactions->links('vendor.livewire.hadeyati-pagination') }}
                    </div>
                @endif
            </div>
        @endif

        <!-- ==================== MODAL 1: ADD / EDIT MERCHANT ACCOUNT ==================== -->
        @if($showAccountModal)
            <div class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeAccountModal" role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-5">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-3">
                        <h3 class="text-base sm:text-lg font-black text-sanad-primary">
                            {{ $editingAccountId ? ($isAr ? 'تعديل حساب تاجر / موزع' : 'Edit Merchant Account') : ($isAr ? 'إضافة تاجر جملة أو موزع معتمد' : 'Add Wholesaler / Distributor') }}
                        </h3>
                        <button type="button" wire:click="closeAccountModal" class="w-8 h-8 rounded-xl bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">✕</button>
                    </div>

                    <form wire:submit.prevent="saveAccount" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'اسم التاجر / الموزع / السوبرماركت *' : 'Merchant / Store Name *' }}</label>
                                <input type="text" wire:model="accName" required placeholder="{{ $isAr ? 'مثال: شركة الأمل لتجارة الجملة / سوبرماركت البركة' : 'Name...' }}"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold focus:border-sanad-primary focus:outline-none">
                                @error('accName') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'تصنيف الحساب *' : 'Account Type *' }}</label>
                                <select wire:model="accType" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold text-sanad-primary">
                                    <option value="wholesaler">🏭 {{ $isAr ? 'تاجر جملة' : 'Wholesaler' }}</option>
                                    <option value="distributor">🏪 {{ $isAr ? 'موزع معتمد (سوبرماركت)' : 'Accredited Distributor' }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'رقم الجوال (059 / 056 — 10 أرقام)' : 'Mobile (059/056)' }}</label>
                                <input type="tel" wire:model="accPhone" dir="ltr" inputmode="numeric" maxlength="10" pattern="(059|056)[0-9]{7}" placeholder="0599123456"
                                       oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-bold focus:border-sanad-primary focus:outline-none">
                                @error('accPhone') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'المحافظة' : 'Governorate' }}</label>
                                <select wire:model="accGovernorateId" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold">
                                    <option value="">{{ $isAr ? '— غير محدد —' : '— None —' }}</option>
                                    @foreach($governorates as $g)
                                        <option value="{{ $g->id }}">{{ $g->localized('name') }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'الرصيد الافتتاحي المستحق له (₪)' : 'Opening Balance Due (₪)' }}</label>
                                <input type="number" step="0.01" min="0" wire:model="accOpeningBalance" dir="ltr"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-black focus:border-sanad-primary focus:outline-none">
                                @error('accOpeningBalance') <p class="text-xs text-red-600 font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'العنوان التفصيلي' : 'Address' }}</label>
                                <input type="text" wire:model="accAddress" placeholder="{{ $isAr ? 'مثال: غزة — شارع الجلاء' : 'Address...' }}"
                                       class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2.5 text-sm font-semibold">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-xs font-extrabold text-slate-600 mb-1">{{ $isAr ? 'ملاحظات (اختياري)' : 'Notes' }}</label>
                                <textarea wire:model="accNotes" rows="2" class="w-full rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-medium"></textarea>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-sanad-border">
                            <button type="button" wire:click="closeAccountModal" class="px-4 py-2.5 rounded-xl border border-sanad-border text-xs font-extrabold text-slate-600">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                            <button type="submit" class="px-6 py-2.5 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                                ✓ {{ $isAr ? 'حفظ الحساب' : 'Save Account' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- ==================== MODAL 2: RECORD PAYMENT / CHARGE ==================== -->
        @if($showTxModal)
            <div class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeTxModal" role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full p-5 space-y-3.5">
                    <div class="flex items-center justify-between border-b border-sanad-border pb-2.5">
                        <h3 class="text-sm sm:text-base font-black {{ $txType === 'payment' ? 'text-sanad-emerald' : 'text-sanad-goldDark' }}">
                            {{ $txType === 'payment' ? ($isAr ? '💵 تسجيل دفعة مالية مسدّدة للتاجر / الموزع' : '💵 Record Payment to Merchant') : ($isAr ? '🧾 تسجيل فاتورة / مستحق مالي للتاجر' : '🧾 Record Charge / Invoice Due') }}
                        </h3>
                        <button type="button" wire:click="closeTxModal" class="w-8 h-8 rounded-xl bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">✕</button>
                    </div>

                    <form wire:submit.prevent="saveTransaction" class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-6 gap-3">
                            @php
                                $accountDropdownOptions = $allAccounts->map(fn ($opt) => [
                                    'id' => $opt->id,
                                    'name' => $opt->name,
                                    'type' => $opt->shortTypeLabel($isAr),
                                    'is_dist' => $opt->type === \App\Models\MerchantAccount::TYPE_DISTRIBUTOR,
                                    'phone' => (string) ($opt->phone ?? ''),
                                    'remaining' => number_format($opt->remainingBalanceNis(), 2),
                                    'search' => mb_strtolower(implode(' ', array_filter([
                                        $opt->name,
                                        $opt->shortTypeLabel(true),
                                        $opt->shortTypeLabel(false),
                                        $opt->phone,
                                        $opt->address,
                                    ]))),
                                ])->values();
                            @endphp
                            <div class="sm:col-span-6"
                                 x-data="{
                                    open: false,
                                    q: '',
                                    options: @js($accountDropdownOptions),
                                    selectedId: @entangle('txAccountId'),
                                    get filtered() {
                                        const term = this.q.trim().toLowerCase();
                                        if (!term) return this.options;
                                        return this.options.filter(o => o.search.includes(term));
                                    },
                                    get selectedObj() {
                                        return this.options.find(o => String(o.id) === String(this.selectedId)) || null;
                                    },
                                    pick(opt) {
                                        this.selectedId = opt.id;
                                        this.open = false;
                                        this.q = '';
                                    }
                                 }"
                                 @click.outside="open = false">
                                <label class="block text-[11px] font-extrabold text-slate-600 mb-1">{{ $isAr ? 'التاجر / الموزع المعتمد *' : 'Merchant / Distributor *' }}</label>
                                <div class="relative">
                                    <button type="button"
                                            @click="open = !open; if (open) { $nextTick(() => $refs.accSearchInput.focus()) }"
                                            class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface hover:border-sanad-primary px-3 text-xs sm:text-sm font-bold flex items-center justify-between gap-2 text-start transition">
                                        <span class="truncate" :class="selectedObj ? 'text-sanad-primary' : 'text-slate-400'">
                                            <template x-if="selectedObj">
                                                <span x-text="`${selectedObj.is_dist ? '🏪' : '🏭'} ${selectedObj.name} (${selectedObj.type}) — {{ $isAr ? 'المتبقي:' : 'Due:' }} ₪${selectedObj.remaining}`"></span>
                                            </template>
                                            <template x-if="!selectedObj">
                                                <span>{{ $isAr ? '— ابحث واختر التاجر أو الموزع —' : '— Search & Select Account —' }}</span>
                                            </template>
                                        </span>
                                        <span class="text-slate-400 text-[10px] shrink-0 transition-transform" :class="open ? 'rotate-180' : ''">▾</span>
                                    </button>

                                    <div x-show="open" x-transition.opacity x-cloak
                                         class="absolute top-full mt-1.5 inset-x-0 z-50 rounded-2xl border border-sanad-border bg-white shadow-2xl overflow-hidden">
                                        <div class="p-2 border-b border-sanad-border bg-sanad-surface">
                                            <input type="text"
                                                   x-ref="accSearchInput"
                                                   x-model="q"
                                                   placeholder="🔍 {{ $isAr ? 'ابحث باسم التاجر أو الموزع أو رقم الجوال...' : 'Search by name, type or phone...' }}"
                                                   class="w-full rounded-xl border border-sanad-border bg-white px-3 py-2 text-xs font-semibold focus:outline-none focus:border-sanad-primary">
                                        </div>
                                        <ul class="max-h-52 overflow-y-auto divide-y divide-sanad-border/60">
                                            <template x-for="opt in filtered" :key="opt.id">
                                                <li>
                                                    <button type="button"
                                                            @click="pick(opt)"
                                                            class="w-full px-3.5 py-2.5 text-xs flex items-center justify-between gap-2 hover:bg-sanad-primaryLight/70 transition text-start"
                                                            :class="String(selectedId) === String(opt.id) ? 'bg-sanad-primaryLight font-black text-sanad-primary' : 'font-bold text-sanad-slate'">
                                                        <span class="truncate">
                                                            <span x-text="opt.is_dist ? '🏪' : '🏭'"></span>
                                                            <span x-text="opt.name"></span>
                                                            <span class="text-[10px] text-slate-400 ms-1" x-text="'(' + opt.type + ')'"></span>
                                                        </span>
                                                        <span class="ltr-num text-[11px] font-extrabold text-sanad-goldDark shrink-0" x-text="'₪' + opt.remaining"></span>
                                                    </button>
                                                </li>
                                            </template>
                                            <li x-show="filtered.length === 0" class="px-3.5 py-4 text-center text-xs text-slate-400 font-semibold">
                                                {{ $isAr ? 'لا توجد نتائج مطابقة للبحث' : 'No matching accounts found' }}
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                @error('txAccountId') <p class="text-[11px] text-red-600 font-bold mt-0.5">{{ $message }}</p> @enderror
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-[11px] font-extrabold text-slate-600 mb-1">{{ $isAr ? 'نوع الحركة *' : 'Type *' }}</label>
                                <select wire:model.live="txType" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold text-sanad-primary">
                                    <option value="payment">💵 {{ $isAr ? 'دفعة مالية (يُخصم من المتبقي)' : 'Payment (Deducts)' }}</option>
                                    <option value="charge">🧾 {{ $isAr ? 'مستحق / فاتورة (يُضاف للمتبقي)' : 'Charge (Adds)' }}</option>
                                </select>
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-[11px] font-extrabold text-slate-600 mb-1">{{ $isAr ? 'المبلغ بالشيكل (₪) *' : 'Amount (NIS ₪) *' }}</label>
                                <input type="number" step="0.01" min="0.01" wire:model="txAmountNis" dir="ltr" required placeholder="0.00"
                                       class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-sm font-black text-sanad-primary focus:border-sanad-primary focus:outline-none">
                                @error('txAmountNis') <p class="text-[11px] text-red-600 font-bold mt-0.5">{{ $message }}</p> @enderror
                            </div>

                            <div class="{{ $txType === 'payment' ? 'sm:col-span-2' : 'sm:col-span-3' }}">
                                <label class="block text-[11px] font-extrabold text-slate-600 mb-1">{{ $isAr ? 'تاريخ الحركة *' : 'Date *' }}</label>
                                <input type="date" wire:model="txDate" required class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold">
                                @error('txDate') <p class="text-[11px] text-red-600 font-bold mt-0.5">{{ $message }}</p> @enderror
                            </div>

                            @if($txType === 'payment')
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-extrabold text-slate-600 mb-1">{{ $isAr ? 'طريقة الدفع *' : 'Payment Method *' }}</label>
                                    <select wire:model="txPaymentMethod" class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-2.5 text-xs font-bold text-sanad-primary">
                                        @foreach($paymentMethods as $k => $lbl)
                                            <option value="{{ $k }}">{{ $lbl }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endif

                            <div class="{{ $txType === 'payment' ? 'sm:col-span-2' : 'sm:col-span-3' }}">
                                <label class="block text-[11px] font-extrabold text-slate-600 mb-1">{{ $isAr ? 'رقم السند / الفاتورة' : 'Receipt / Ref #' }}</label>
                                <input type="text" wire:model="txReferenceNo" dir="ltr" placeholder="INV-2026-01"
                                       class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-bold">
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-[11px] font-extrabold text-slate-600 mb-1">{{ $isAr ? 'البيان / الوصف' : 'Description' }}</label>
                                <input type="text" wire:model="txDescription"
                                       placeholder="{{ $txType === 'payment' ? ($isAr ? 'مثال: دفعة على حساب التوريد' : 'Supply payment') : ($isAr ? 'مثال: فاتورة شراء طحين وسكر' : 'Supply invoice') }}"
                                       class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-semibold">
                            </div>

                            <div class="sm:col-span-3">
                                <label class="block text-[11px] font-extrabold text-slate-600 mb-1">{{ $isAr ? 'ملاحظات إضافية (اختياري)' : 'Notes (Optional)' }}</label>
                                <input type="text" wire:model="txNotes"
                                       placeholder="{{ $isAr ? 'ملاحظات مختصرة...' : 'Brief notes...' }}"
                                       class="w-full h-10 rounded-xl border border-sanad-border bg-sanad-surface px-3 text-xs font-medium">
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-3 border-t border-sanad-border">
                            <button type="button" wire:click="closeTxModal" class="px-4 py-2 rounded-xl border border-sanad-border text-xs font-extrabold text-slate-600">{{ $isAr ? 'إلغاء' : 'Cancel' }}</button>
                            <button type="submit" class="px-5 py-2 rounded-xl {{ $txType === 'payment' ? 'bg-sanad-emerald hover:bg-sanad-emeraldDark' : 'bg-sanad-gold hover:bg-sanad-goldDark' }} text-white text-xs font-extrabold transition shadow-sm">
                                ✓ {{ $txType === 'payment' ? ($isAr ? 'تأكيد وتسجيل الدفعة' : 'Confirm Payment') : ($isAr ? 'تأكيد وتسجيل المستحق' : 'Confirm Charge') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        <!-- ==================== MODAL 3: INTERACTIVE ACCOUNT STATEMENT ==================== -->
        @if($statementAccount)
            <div class="fixed inset-0 !mt-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
                 wire:click.self="closeStatement" role="dialog" aria-modal="true">
                <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto p-6 space-y-5">
                    <div class="flex flex-wrap items-start justify-between gap-3 border-b border-sanad-border pb-4">
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="text-lg font-black text-sanad-primary">📄 {{ $isAr ? 'كشف حساب:' : 'Account Statement:' }} {{ $statementAccount->name }}</h3>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $statementAccount->type === 'distributor' ? 'bg-sanad-goldLight text-sanad-goldDark' : 'bg-sanad-primaryLight text-sanad-primary' }}">
                                    {{ $statementAccount->typeLabel($isAr) }}
                                </span>
                            </div>
                            <div class="text-xs text-slate-500 font-bold mt-1 flex flex-wrap gap-3">
                                @if($statementAccount->phone) <span class="ltr-num">📞 {{ $statementAccount->phone }}</span> @endif
                                @if($statementAccount->governorate) <span>📍 {{ $statementAccount->governorate->localized('name') }}</span> @endif
                                @if($statementAccount->address) <span>— {{ $statementAccount->address }}</span> @endif
                            </div>
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.accounts.statement', array_filter(['merchantAccount' => $statementAccount->id, 'from' => $stmtDateFrom ?: null, 'to' => $stmtDateTo ?: null])) }}"
                               target="_blank"
                               class="px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                                🖨 {{ $isAr ? 'طباعة كشف الحساب (PDF)' : 'Print Statement' }}
                            </a>
                            <button type="button" wire:click="closeStatement" class="w-8 h-8 rounded-xl bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">✕</button>
                        </div>
                    </div>

                    <!-- Statement Period Filter -->
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 bg-sanad-surface p-3.5 rounded-2xl border border-sanad-border items-end">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'من تاريخ' : 'From Date' }}</label>
                            <input type="date" wire:model.live="stmtDateFrom" class="w-full h-9 rounded-xl border border-sanad-border bg-white px-3 text-xs font-bold">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 mb-1">{{ $isAr ? 'إلى تاريخ' : 'To Date' }}</label>
                            <input type="date" wire:model.live="stmtDateTo" class="w-full h-9 rounded-xl border border-sanad-border bg-white px-3 text-xs font-bold">
                        </div>
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" wire:click="openTxModal({{ $statementAccount->id }}, 'payment')"
                                    class="h-9 px-3.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition">
                                💵 {{ $isAr ? 'تسجيل دفعة' : 'Record Payment' }}
                            </button>
                        </div>
                    </div>

                    <!-- Statement Summary Boxes -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-center">
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3">
                            <div class="text-[10px] font-bold text-slate-500">{{ $isAr ? 'الرصيد الافتتاحي' : 'Opening Balance' }}</div>
                            <div class="text-base font-black text-slate-700 ltr-num mt-0.5">₪{{ number_format($statementOpening, 2) }}</div>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3">
                            <div class="text-[10px] font-bold text-slate-500">{{ $isAr ? 'مستحقات الفترة' : 'Period Charges' }}</div>
                            <div class="text-base font-black text-sanad-primary ltr-num mt-0.5">₪{{ number_format($statementTotals['charges'], 2) }}</div>
                        </div>
                        <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-3">
                            <div class="text-[10px] font-bold text-slate-500">{{ $isAr ? 'دفعات الفترة' : 'Period Payments' }}</div>
                            <div class="text-base font-black text-sanad-emerald ltr-num mt-0.5">₪{{ number_format($statementTotals['payments'], 2) }}</div>
                        </div>
                        <div class="rounded-2xl bg-sanad-goldLight/60 border border-sanad-gold/45 p-3">
                            <div class="text-[10px] font-bold text-sanad-goldDark">{{ $isAr ? 'الرصيد المتبقي للدفع' : 'Closing Balance' }}</div>
                            <div class="text-base font-black {{ $statementTotals['closing'] > 0 ? 'text-red-600' : 'text-sanad-emerald' }} ltr-num mt-0.5">
                                ₪{{ number_format($statementTotals['closing'], 2) }}
                            </div>
                        </div>
                    </div>

                    <!-- Statement Ledger Table -->
                    <div class="rounded-2xl border border-sanad-border overflow-hidden">
                        <table class="w-full text-xs">
                            <thead class="bg-sanad-primaryLight text-sanad-primaryDark">
                                <tr>
                                    <th class="px-3 py-2.5 text-start">{{ $isAr ? 'التاريخ' : 'Date' }}</th>
                                    <th class="px-3 py-2.5 text-start">{{ $isAr ? 'البيان / المرجع' : 'Description / Ref' }}</th>
                                    <th class="px-3 py-2.5 text-center">{{ $isAr ? 'مستحق (+)' : 'Charge (+)' }}</th>
                                    <th class="px-3 py-2.5 text-center">{{ $isAr ? 'مدفوع (−)' : 'Payment (−)' }}</th>
                                    <th class="px-3 py-2.5 text-center">{{ $isAr ? 'الرصيد التراكمي' : 'Balance' }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-sanad-border">
                                @forelse($statementRows as $row)
                                    @php
                                        $tx = $row['tx'];
                                        $isPay = $tx->type === \App\Models\MerchantTransaction::TYPE_PAYMENT;
                                    @endphp
                                    <tr>
                                        <td class="px-3 py-2.5 ltr-num font-bold text-slate-600 whitespace-nowrap">{{ $tx->transaction_date?->format('Y-m-d') }}</td>
                                        <td class="px-3 py-2.5">
                                            <div class="font-bold text-sanad-slate">{{ $tx->description }}</div>
                                            <div class="text-[10px] text-slate-400">
                                                @if($tx->payment_method) {{ $tx->paymentMethodLabel($isAr) }} @endif
                                                @if($tx->reference_no) • #{{ $tx->reference_no }} @endif
                                                @if($tx->notes) • {{ $tx->notes }} @endif
                                            </div>
                                        </td>
                                        <td class="px-3 py-2.5 text-center font-extrabold text-red-600 ltr-num">
                                            {{ !$isPay ? ('₪' . number_format((float) $tx->amount_nis, 2)) : '—' }}
                                        </td>
                                        <td class="px-3 py-2.5 text-center font-extrabold text-sanad-emerald ltr-num">
                                            {{ $isPay ? ('₪' . number_format((float) $tx->amount_nis, 2)) : '—' }}
                                        </td>
                                        <td class="px-3 py-2.5 text-center font-black text-sanad-primary ltr-num">
                                            ₪{{ number_format($row['running_balance'], 2) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-3 py-8 text-center text-slate-400">{{ $isAr ? 'لا توجد حركات في هذه الفترة.' : 'No transactions in this period.' }}</td>
                                    </tr>
                                @endforelse
                                <tr class="bg-slate-50 font-bold text-slate-600">
                                    <td class="px-3 py-2.5">—</td>
                                    <td class="px-3 py-2.5">{{ $isAr ? 'رصيد افتتاحي / مرحّل' : 'Opening Balance' }}</td>
                                    <td class="px-3 py-2.5 text-center">—</td>
                                    <td class="px-3 py-2.5 text-center">—</td>
                                    <td class="px-3 py-2.5 text-center font-black ltr-num">₪{{ number_format($statementOpening, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>
