@php
    $isAr = app()->getLocale() === 'ar';
    $isDraft = $batch->status === 'draft';
    $isPaid = $batch->payment_status === 'paid';
    $isCompleted = $batch->status === 'completed';
    $draftStep = max(1, min(5, (int) ($batch->current_step ?? 1)));
    $totalNis = round((float) $batch->total_amount_usd * $nisRate, 2);

    $statusBadge = match(true) {
        $isDraft => ['bg-orange-100 text-orange-800 border-orange-200', $isAr ? "📝 مسودة (الخطوة {$draftStep} من 5)" : "📝 Draft (Step {$draftStep}/5)"],
        $isCompleted => ['bg-sanad-emerald text-white border-sanad-emerald', $isAr ? '✓ حملة مكتملة' : '✓ Completed'],
        $isPaid => ['bg-sanad-primary text-white border-sanad-primary', $isAr ? '🚚 قيد التسليم' : '🚚 In Progress'],
        default => ['bg-sanad-gold text-white border-sanad-gold', $isAr ? '⏳ بانتظار اعتماد الدفع' : '⏳ Pending Payment'],
    };
@endphp

<div class="space-y-6">
    <!-- Top Breadcrumb -->
    <nav aria-label="Breadcrumb" class="bg-white rounded-2xl border border-sanad-border px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 shadow-sm">
        <ol class="flex items-center gap-2 text-xs sm:text-sm font-bold">
            <li>
                <a href="{{ route('admin.dashboard') }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'لوحة مدير النظام' : 'Admin Dashboard' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li>
                <a href="{{ route('admin.section', ['section' => 'campaigns']) }}" class="text-slate-500 hover:text-sanad-primary transition">
                    {{ $isAr ? 'حملات المؤسسات' : 'Organization Campaigns' }}
                </a>
            </li>
            <li class="text-slate-300">/</li>
            <li class="text-sanad-primary font-black">{{ $batch->title }}</li>
        </ol>

        <a href="{{ route('admin.section', ['section' => 'campaigns']) }}"
           class="px-4 py-2 rounded-xl border border-sanad-border bg-sanad-surface text-xs font-extrabold text-sanad-slate hover:border-sanad-primary transition">
            {{ $isAr ? '← العودة لحملات المؤسسات' : '← Back to Campaigns' }}
        </a>
    </nav>

    @if($notice)
        <div class="rounded-2xl bg-sanad-emeraldLight border border-sanad-emerald/35 text-sanad-emeraldDark px-5 py-3.5 text-sm font-bold shadow-sm">
            {{ $notice }}
        </div>
    @endif

    <!-- Campaign Header & Payment Action Card -->
    <div class="bg-white rounded-3xl border border-sanad-border p-6 shadow-sm space-y-5">
        <div class="flex flex-wrap items-start justify-between gap-4 border-b border-sanad-border pb-4">
            <div class="space-y-2.5 flex-1 min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h1 class="text-xl sm:text-2xl font-black text-sanad-primary">{{ $batch->title }}</h1>
                    <span class="px-3 py-1 rounded-full text-xs font-extrabold border {{ $statusBadge[0] }}">
                        {{ $statusBadge[1] }}
                    </span>
                </div>
                <div class="text-xs text-slate-500 font-bold flex flex-wrap items-center gap-x-4 gap-y-1">
                    <span>🏢 {{ $isAr ? 'المؤسسة:' : 'Organization:' }} <strong class="text-sanad-primary">{{ $batch->organization?->organization_name ?: ($batch->organization?->name ?? '—') }}</strong></span>
                    <span class="ltr-num">🔖 {{ $batch->batch_code }}</span>
                    <span class="ltr-num">🕒 {{ $batch->created_at?->format('Y-m-d H:i') }}</span>
                </div>

                @if($campaignItems->isNotEmpty())
                    <div class="pt-2">
                        <div class="text-[11px] font-extrabold text-slate-500 mb-1.5">
                            🎁 {{ $isAr ? 'السلة / الأصناف المخصصة لجميع مستفيدي الحملة:' : 'Basket / Items allocated to all campaign beneficiaries:' }}
                        </div>
                        <div class="flex flex-wrap items-center gap-2">
                            @foreach($campaignItems as $ci)
                                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl bg-sanad-primaryLight/70 border border-sanad-primary/20">
                                    @if(!empty($ci['photo']))
                                        <img src="{{ $ci['photo'] }}" alt="{{ $ci['name'] }}" class="w-7 h-7 rounded-lg object-cover border border-white shadow-sm shrink-0">
                                    @endif
                                    <span class="text-xs font-extrabold text-sanad-primary">{{ $ci['name'] }}</span>
                                    @if(($ci['quantity'] ?? 1) > 1)
                                        <span class="px-1.5 py-0.5 rounded-md bg-white text-sanad-primary text-[10px] font-black ltr-num">×{{ $ci['quantity'] }}</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <div class="text-end bg-sanad-surface border border-sanad-border rounded-2xl px-4 py-2.5">
                    <div class="text-[11px] font-bold text-slate-500">{{ $isAr ? 'إجمالي قيمة الحملة' : 'Campaign Total' }}</div>
                    <div class="text-xl font-black text-sanad-primary ltr-num">₪{{ number_format($totalNis, 2) }}</div>
                </div>

                @if(!$isDraft && !$isPaid && $batch->total_recipients > 0)
                    <button type="button" wire:click="confirmBatchPayment"
                            wire:confirm="{{ $isAr ? 'هل أنت متأكد من اعتماد دفع هذه الحملة وتحويل جميع طلباتها للتوزيع الفوري؟' : 'Confirm payment and dispatch all campaign orders?' }}"
                            class="px-5 py-3 rounded-2xl bg-sanad-emerald text-white text-xs sm:text-sm font-extrabold hover:bg-sanad-emeraldDark transition shadow-sm">
                        ✓ {{ $isAr ? 'اعتماد الدفع وتفعيل التوزيع' : 'Confirm Payment & Dispatch' }}
                    </button>
                @endif
            </div>
        </div>

        <!-- Progress KPI Strip -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'عدد المستفيدين' : 'Beneficiaries' }}</div>
                <div class="text-2xl font-black text-sanad-primary mt-1 ltr-num">{{ $batch->total_recipients }}</div>
            </div>
            <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'الطرود المُسلّمة' : 'Delivered' }}</div>
                <div class="text-2xl font-black text-sanad-emerald mt-1 ltr-num">{{ $batch->delivered_count }}</div>
            </div>
            <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'حالة الدفع' : 'Payment Status' }}</div>
                <div class="text-base font-black mt-1.5 {{ $isPaid ? 'text-sanad-emerald' : 'text-sanad-goldDark' }}">
                    {{ $isPaid ? ($isAr ? '✓ مدفوعة' : '✓ Paid') : ($isAr ? '⏳ بانتظار الدفع' : '⏳ Unpaid') }}
                </div>
            </div>
            <div class="rounded-2xl bg-sanad-surface border border-sanad-border p-4">
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'نسبة الإنجاز' : 'Completion' }}</div>
                <div class="text-2xl font-black text-sanad-primary mt-1 ltr-num">{{ $batch->completionPercentage() }}%</div>
            </div>
        </div>
    </div>

    @if($isDraft)
        <!-- Draft State Info -->
        <div class="bg-white rounded-3xl border border-sanad-gold/50 p-6 space-y-2 shadow-sm">
            <div class="text-sm font-black text-sanad-goldDark">
                📝 {{ $isAr ? "هذه الحملة لا تزال في وضع «مسودة» (توقّفت المؤسسة عند الخطوة {$draftStep} من 5)" : "This campaign is still a draft (Step {$draftStep}/5)" }}
            </div>
            <p class="text-xs text-slate-500 font-semibold">
                {{ $isAr ? 'ستظهر قائمة طلبات المستفيدين هنا تلقائياً فور استكمال المؤسسة لخطوات إنشاء الحملة.' : 'Beneficiary orders will appear here automatically once the organization completes the campaign wizard.' }}
            </p>
        </div>
    @else
        <!-- Child Orders Delivery Management Table -->
        <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
            <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
                <h2 class="font-black text-sanad-primary text-sm sm:text-base">
                    📦 {{ $isAr ? 'طلبات المستفيدين ضمن هذه الحملة' : 'Campaign Beneficiary Orders' }}
                    <span class="text-xs text-slate-400 font-bold ltr-num">({{ $batch->orders->count() }})</span>
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs sm:text-sm">
                    <thead class="bg-sanad-surface text-xs text-slate-500">
                        <tr>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'رقم الطلب' : 'Order #' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المستفيد والجوال' : 'Recipient & Phone' }}</th>
                            <th class="px-4 py-3 text-start">{{ $isAr ? 'المحافظة والموزع' : 'Gov & Distributor' }}</th>
                            <th class="px-4 py-3 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                            <th class="px-4 py-3 text-end">{{ $isAr ? 'إجراءات' : 'Actions' }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-sanad-border">
                        @forelse($batch->orders as $order)
                            @php
                                $ordDelivered = in_array($order->delivery_status, ['delivered_otp', 'delivered_exception'], true);
                                $ordCancelled = $order->delivery_status === 'cancelled';
                                $rowClass = $ordDelivered
                                    ? 'bg-emerald-50/75 border-s-4 border-s-sanad-emerald'
                                    : ($ordCancelled ? 'bg-red-50/60 border-s-4 border-s-red-500' : 'bg-orange-50/70 border-s-4 border-s-sanad-gold');
                            @endphp
                            <tr class="transition {{ $rowClass }}">
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-extrabold text-sanad-primary hover:text-sanad-gold hover:underline ltr-num">
                                        #{{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="font-extrabold text-sanad-primary">{{ $order->recipient_name_encrypted ?: '—' }}</span>
                                        @if($order->beneficiary)
                                            <button type="button" wire:click="openBeneficiaryHistory({{ $order->beneficiary->id }})"
                                                    title="{{ $isAr ? 'عرض سجل استفادات المستفيد من الحملات والسلال' : 'View beneficiary benefit history' }}"
                                                    class="px-2 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary hover:bg-sanad-primary hover:text-white text-[10px] font-black transition ltr-num">
                                                📋 {{ $order->beneficiary->code }} ({{ (int) ($order->beneficiary->benefits_count ?? 0) }})
                                            </button>
                                        @endif
                                    </div>
                                    <div class="text-[11px] text-slate-500 ltr-num">{{ $order->recipient_phone_encrypted ?: '—' }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs">
                                    <div class="font-bold text-slate-700">{{ $order->governorate?->localized('name') ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-500">{{ $order->distributor?->name ?? '—' }}</div>
                                </td>
                                <td class="px-4 py-3 text-center">
                                    @if($ordDelivered)
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-emerald text-white text-xs font-extrabold">✓ {{ $isAr ? 'تم التسليم' : 'Delivered' }}</span>
                                    @elseif($ordCancelled)
                                        <span class="px-2.5 py-1 rounded-full bg-red-600 text-white text-xs font-extrabold">✕ {{ $isAr ? 'ملغى' : 'Cancelled' }}</span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold">📦 {{ $isAr ? 'بانتظار التسليم' : 'Pending Delivery' }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="inline-flex items-center gap-1.5">
                                        @if(!$ordDelivered && !$ordCancelled)
                                            <button type="button" wire:click="markChildOrderDelivered({{ $order->id }})"
                                                    class="px-3 py-1.5 rounded-xl bg-sanad-emerald text-white text-xs font-extrabold hover:bg-sanad-emeraldDark transition">
                                                ✓ {{ $isAr ? 'تأكيد التسليم' : 'Mark Delivered' }}
                                            </button>
                                        @endif
                                        <a href="{{ route('admin.orders.show', $order) }}"
                                           class="px-3 py-1.5 rounded-xl bg-white border border-sanad-border text-sanad-primary text-xs font-extrabold hover:border-sanad-primary transition">
                                            👁 {{ $isAr ? 'تفاصيل' : 'View' }}
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-slate-400 text-xs">
                                    {{ $isAr ? 'لا توجد طلبات مستفيدين مرتبطة بهذه الحملة.' : 'No orders linked to this campaign.' }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Beneficiary Benefit History Modal --}}
    @if($historyBeneficiary)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
             wire:click.self="closeBeneficiaryHistory"
             role="dialog" aria-modal="true">
            <div class="bg-white rounded-3xl border border-sanad-border shadow-2xl max-w-2xl w-full max-h-[85vh] overflow-y-auto p-6 space-y-5">
                <div class="flex items-start justify-between gap-3 border-b border-sanad-border pb-3">
                    <div>
                        <h3 class="text-base sm:text-lg font-black text-sanad-primary">
                            📋 {{ $isAr ? 'سجل استفادات المستفيد:' : 'Beneficiary Benefit History:' }} {{ $historyBeneficiary->full_name_encrypted }}
                        </h3>
                        <div class="text-xs text-slate-500 font-bold flex flex-wrap items-center gap-3 mt-1">
                            <span class="ltr-num">{{ $historyBeneficiary->code }}</span>
                            @if($historyBeneficiary->phone_encrypted)
                                <span class="ltr-num">📞 {{ $historyBeneficiary->phone_encrypted }}</span>
                            @endif
                            <span class="px-2 py-0.5 rounded-full bg-sanad-emeraldLight text-sanad-emerald font-black ltr-num">
                                {{ $isAr ? 'إجمالي الاستفادات:' : 'Total Benefits:' }} {{ (int) ($historyBeneficiary->benefits_count ?? 0) }}
                            </span>
                        </div>
                    </div>
                    <button type="button" wire:click="closeBeneficiaryHistory"
                            class="w-8 h-8 rounded-full bg-sanad-surface text-slate-500 hover:bg-red-50 hover:text-red-600 font-black">
                        ✕
                    </button>
                </div>

                <div class="space-y-2.5">
                    @forelse($historyOrders as $ho)
                        @php
                            $hoDelivered = in_array($ho->delivery_status, ['delivered_otp', 'delivered_exception'], true);
                        @endphp
                        <div class="rounded-2xl border p-3.5 flex flex-wrap items-center justify-between gap-3 {{ $hoDelivered ? 'bg-emerald-50/70 border-sanad-emerald/30' : 'bg-orange-50/60 border-sanad-gold/40' }}">
                            <div class="space-y-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if($ho->batch)
                                        <span class="px-2.5 py-0.5 rounded-full bg-sanad-primary text-white text-[11px] font-extrabold">
                                            🏢 {{ $ho->batch->title }}
                                        </span>
                                        <span class="text-[11px] font-bold text-slate-500">
                                            ({{ $ho->batch->organization?->organization_name ?: ($ho->batch->organization?->name ?? '—') }})
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-sanad-goldLight text-sanad-goldDark text-[11px] font-extrabold">
                                            🎁 {{ $isAr ? 'إهداء فردي' : 'Individual Gift' }}
                                        </span>
                                    @endif
                                    <a href="{{ route('admin.orders.show', $ho) }}" class="text-xs font-black text-sanad-primary hover:underline ltr-num">#{{ $ho->order_number }}</a>
                                </div>
                                <div class="text-xs font-bold text-slate-700">
                                    @foreach($ho->items as $hi)
                                        <span class="inline-block me-2">• {{ $hi->localizedSnapshotName() }} (×{{ $hi->quantity }})</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="text-end text-xs">
                                <span class="px-2.5 py-1 rounded-full font-extrabold {{ $hoDelivered ? 'bg-sanad-emerald text-white' : 'bg-sanad-gold text-white' }}">
                                    {{ $hoDelivered ? ($isAr ? '✓ تم التسليم' : '✓ Delivered') : ($isAr ? '⏳ قيد التسليم' : '⏳ Pending') }}
                                </span>
                                <div class="text-[11px] text-slate-500 mt-1 ltr-num">
                                    {{ ($ho->delivered_at ?? $ho->created_at)?->format('Y-m-d') }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-xs text-slate-400 font-bold">
                            {{ $isAr ? 'لا توجد سجلات استفادة مرتبطة بهذا المستفيد بعد.' : 'No benefit records linked to this beneficiary yet.' }}
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
