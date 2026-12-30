@php $isAr = app()->getLocale() === 'ar'; @endphp
<div class="space-y-6">
    <!-- Top Compact KPI Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-sanad-primary/25 p-5 shadow-sm">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'الحملات المسندة لنقطة التوزيع' : 'Assigned Campaigns' }}</div>
            <div class="text-3xl font-black text-sanad-primary mt-1 ltr-num">{{ $totalCampaigns }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-sanad-gold/40 p-5 shadow-sm flex items-center justify-between gap-3">
            <div>
                <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'طرود بانتظار التسليم' : 'Pending Packages' }}</div>
                <div class="text-3xl font-black text-sanad-gold mt-1 ltr-num">{{ $pendingPackagesCount }}</div>
            </div>
            @if($pendingPackagesCount > 0)
                <span class="px-3 py-1 rounded-full bg-sanad-gold text-white text-xs font-black ltr-num">
                    {{ $pendingPackagesCount }} {{ $isAr ? 'قيد التسليم' : 'Pending' }}
                </span>
            @endif
        </div>
        <div class="bg-white rounded-2xl border border-sanad-emerald/35 p-5 shadow-sm">
            <div class="text-xs font-bold text-slate-500">{{ $isAr ? 'طرود حملات تم تسليمها' : 'Delivered Campaign Packages' }}</div>
            <div class="text-3xl font-black text-sanad-emerald mt-1 ltr-num">{{ $deliveredPackagesCount }}</div>
        </div>
    </div>

    <!-- Campaigns Table Card -->
    <div class="bg-white rounded-3xl border border-sanad-border overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-sanad-border flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <h1 class="font-black text-base text-sanad-primary">
                    🏢 {{ $isAr ? 'حملات المؤسسات المسندة إليك' : 'Assigned Organization Campaigns' }}
                </h1>
                <span class="px-2.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-xs font-extrabold ltr-num">
                    {{ $campaigns->total() }}
                </span>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <input type="text" wire:model.live.debounce.250ms="search"
                       placeholder="{{ $isAr ? '🔍 ابحث باسم الحملة أو المؤسسة...' : '🔍 Search campaign or organization...' }}"
                       class="w-full sm:w-64 rounded-xl border border-sanad-border bg-sanad-surface px-3.5 py-2 text-xs font-semibold focus:border-sanad-primary focus:outline-none">
                <select wire:model.live="filterStatus"
                        class="rounded-xl border border-sanad-border bg-sanad-surface px-3 py-2 text-xs font-bold text-sanad-primary">
                    <option value="all">{{ $isAr ? 'جميع الحملات' : 'All Campaigns' }}</option>
                    <option value="active">{{ $isAr ? 'قيد التسليم' : 'In Progress' }}</option>
                    <option value="completed">{{ $isAr ? 'مكتملة التسليم' : 'Completed' }}</option>
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs sm:text-sm">
                <thead class="bg-sanad-surface text-xs text-slate-500 border-b border-sanad-border">
                    <tr>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'الحملة والمؤسسة' : 'Campaign & Organization' }}</th>
                        <th class="px-4 py-3.5 text-start">{{ $isAr ? 'السلة / الأصناف' : 'Basket / Items' }}</th>
                        <th class="px-4 py-3.5 text-center">{{ $isAr ? 'تقدم التسليم' : 'Delivery Progress' }}</th>
                        <th class="px-4 py-3.5 text-center">{{ $isAr ? 'الحالة' : 'Status' }}</th>
                        <th class="px-4 py-3.5 text-end">{{ $isAr ? 'متابعة التسليم' : 'Manage' }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-sanad-border">
                    @forelse($campaigns as $camp)
                        @php
                            $myTotal = $camp->orders->count();
                            $myDelivered = $camp->orders->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count();
                            $myPending = max(0, $myTotal - $myDelivered);
                            $pct = $myTotal > 0 ? (int) round(($myDelivered / $myTotal) * 100) : 0;
                            $isPaid = $camp->payment_status === 'paid';
                            $isDone = $myTotal > 0 && $myPending === 0;

                            $firstOrder = $camp->orders->first();
                            $firstItems = $firstOrder ? $firstOrder->items : collect();
                            $firstItem = $firstItems->first();
                            $isSingleBasket = $firstItems->count() === 1
                                && $firstItem
                                && (in_array($firstItem->item?->type, ['basket', 'custom_basket'], true) || !empty($firstItem->custom_components_json));

                            $rowClass = $isDone
                                ? 'bg-emerald-50/75 hover:bg-emerald-50 border-s-4 border-s-sanad-emerald'
                                : 'bg-orange-50/70 hover:bg-orange-50 border-s-4 border-s-sanad-gold';
                        @endphp
                        <tr wire:key="dist-camp-{{ $camp->id }}" class="transition {{ $rowClass }}">
                            <td class="px-4 py-4">
                                <a href="{{ route('distributor.campaigns.show', $camp) }}"
                                   class="font-black text-sanad-primary hover:text-sanad-gold hover:underline text-sm">
                                    {{ $camp->title }}
                                </a>
                                <div class="text-[11px] text-slate-600 font-bold mt-0.5">
                                    🏢 {{ $camp->organization?->organization_name ?: ($camp->organization?->name ?? '—') }}
                                </div>
                                <div class="text-[11px] text-slate-400 font-semibold mt-0.5 ltr-num">
                                    {{ $camp->batch_code }} • {{ $camp->created_at?->format('Y-m-d') }}
                                </div>
                            </td>

                            <td class="px-4 py-4">
                                @if($firstItems->isEmpty())
                                    <span class="text-slate-400">—</span>
                                @elseif($isSingleBasket)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white border border-sanad-gold/40 text-xs font-extrabold text-sanad-primary">
                                        <span class="px-1.5 py-0.5 rounded-full bg-sanad-goldLight text-sanad-goldDark text-[10px]">{{ $isAr ? 'سلة' : 'Basket' }}</span>
                                        <span>{{ $firstItem->localizedSnapshotName() }}</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-xl bg-white border border-sanad-primary/25 text-xs font-extrabold text-sanad-primary">
                                        <span>{{ $isAr ? 'أصناف متنوعة' : 'Assorted Items' }}</span>
                                        <span class="px-1.5 py-0.5 rounded-full bg-sanad-primaryLight text-sanad-primary text-[10px] font-black ltr-num">{{ $firstItems->count() }}</span>
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center min-w-[160px]">
                                <div class="text-xs font-black text-sanad-primary ltr-num mb-1">
                                    {{ $myDelivered }} / {{ $myTotal }}
                                    <span class="text-slate-400 font-bold">({{ $pct }}%)</span>
                                </div>
                                <div class="w-full h-2 rounded-full bg-white border border-sanad-border overflow-hidden">
                                    <div class="h-full rounded-full transition-all {{ $isDone ? 'bg-sanad-emerald' : 'bg-sanad-gold' }}"
                                         style="width: {{ $pct }}%"></div>
                                </div>
                            </td>

                            <td class="px-4 py-4 text-center">
                                @if($isDone)
                                    <span class="px-3 py-1 rounded-full bg-sanad-emerald text-white text-xs font-extrabold">
                                        ✓ {{ $isAr ? 'مكتملة' : 'Completed' }}
                                    </span>
                                @elseif(!$isPaid)
                                    <span class="px-3 py-1 rounded-full bg-slate-200 text-slate-700 text-xs font-extrabold">
                                        ⏳ {{ $isAr ? 'بانتظار اعتماد الدفع' : 'Pending Payment' }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full bg-sanad-gold text-white text-xs font-extrabold">
                                        📦 {{ $isAr ? "متبقي {$myPending} للتسليم" : "{$myPending} Pending" }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-end">
                                <a href="{{ route('distributor.campaigns.show', $camp) }}"
                                   class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-sanad-primary text-white text-xs font-extrabold hover:bg-sanad-primaryDark transition shadow-sm">
                                    <span>📦</span>
                                    <span>{{ $isAr ? 'متابعة التسليم' : 'Track Delivery' }}</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-slate-400 text-xs font-semibold">
                                {{ $isAr ? 'لا توجد حملات مؤسسات مسندة لنقطة التوزيع حالياً.' : 'No organization campaigns assigned to you yet.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($campaigns->hasPages())
            <div class="px-6 py-4 border-t border-sanad-border bg-sanad-surface/50">
                {{ $campaigns->links('vendor.livewire.hadeyati-pagination') }}
            </div>
        @endif
    </div>
</div>
