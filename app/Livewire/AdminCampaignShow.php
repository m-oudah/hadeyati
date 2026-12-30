<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\BeneficiaryPool;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrganizationBatch;
use App\Services\CurrencyService;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class AdminCampaignShow extends Component
{
    public OrganizationBatch $batch;
    public ?string $notice = null;
    public ?int $historyBeneficiaryId = null;

    public function mount(OrganizationBatch $batch): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.orders'), 403);
        $this->batch = $batch;
        $this->refreshBatch();
    }

    public function openBeneficiaryHistory(int $beneficiaryId): void
    {
        $this->historyBeneficiaryId = $beneficiaryId;
    }

    public function closeBeneficiaryHistory(): void
    {
        $this->historyBeneficiaryId = null;
    }

    protected function refreshBatch(): void
    {
        $this->batch = $this->batch->fresh([
            'organization',
            'governorate',
            'city',
            'orders.governorate',
            'orders.distributor',
            'orders.beneficiary',
            'orders.items.item',
            'orders.verification',
        ]);
    }

    public function confirmBatchPayment(): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.orders'), 403);

        if ($this->batch->status === 'draft' || $this->batch->payment_status === 'paid') {
            return;
        }

        DB::transaction(function () {
            $this->batch->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'status' => 'in_progress',
            ]);

            $this->batch->orders()->where('delivery_status', '!=', 'cancelled')->update([
                'payment_status' => 'paid',
                'paid_at' => now(),
                'delivery_status' => 'out_for_delivery',
            ]);
        });

        ActivityLog::record(
            'orders',
            'organization.batch_paid_by_admin',
            "اعتماد دفع حملة المؤسسة ({$this->batch->title} — {$this->batch->batch_code}) وتفعيل التوزيع",
            "Admin confirmed payment for organization campaign ({$this->batch->batch_code})",
            $this->batch
        );

        $this->refreshBatch();
        $this->notice = app()->getLocale() === 'ar'
            ? '✓ تم اعتماد الدفع للحملة وتحويل جميع طلباتها إلى «قيد التوزيع لدى الموزع» بنجاح.'
            : '✓ Campaign payment confirmed and all child orders dispatched for delivery.';
    }

    public function markChildOrderDelivered(int $orderId): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.orders'), 403);

        $order = Order::query()
            ->whereKey($orderId)
            ->where('organization_batch_id', $this->batch->id)
            ->first();

        if (!$order || in_array($order->delivery_status, ['delivered_otp', 'delivered_exception', 'cancelled'], true)) {
            return;
        }

        DB::transaction(function () use ($order) {
            $order->update([
                'payment_status' => 'paid',
                'paid_at' => $order->paid_at ?? now(),
                'delivery_status' => 'delivered_otp',
                'delivered_at' => now(),
            ]);

            $order->recordBeneficiaryBenefitOnDelivery();

            $deliveredCount = Order::query()
                ->where('organization_batch_id', $this->batch->id)
                ->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])
                ->count();

            $newBatchStatus = $deliveredCount >= $this->batch->total_recipients && $this->batch->total_recipients > 0
                ? 'completed'
                : 'in_progress';

            $this->batch->update([
                'delivered_count' => $deliveredCount,
                'status' => $newBatchStatus,
            ]);
        });

        ActivityLog::record(
            'orders',
            'organization.child_order_delivered',
            "تأكيد تسليم طلب حملة المؤسسة (#{$order->order_number}) ضمن الحملة ({$this->batch->title})",
            "Confirmed delivery for campaign child order #{$order->order_number}",
            $order
        );

        $this->refreshBatch();
        $this->notice = app()->getLocale() === 'ar'
            ? "✓ تم تأكيد تسليم الطلب (#{$order->order_number}) وتحديث نسبة إنجاز الحملة."
            : "✓ Order #{$order->order_number} marked as delivered.";
    }

    public function render()
    {
        $nisRate = max(0.01, (float) app(CurrencyService::class)->getRate('ILS')->rate_from_usd);

        $campaignItems = collect();
        if ($this->batch->status === 'draft') {
            if (is_array($this->batch->draft_state_json) && !empty($this->batch->draft_state_json['selectedItemIds'])) {
                $campaignItems = Item::query()
                    ->whereIn('id', array_map('intval', $this->batch->draft_state_json['selectedItemIds']))
                    ->get()
                    ->map(fn (Item $it) => [
                        'name' => $it->localized('name'),
                        'photo' => $it->imageUrl(),
                        'quantity' => 1,
                        'is_bundle' => $it->type === 'basket',
                    ]);
            }
        } else {
            $firstOrder = $this->batch->orders->first();
            if ($firstOrder && $firstOrder->items->isNotEmpty()) {
                $campaignItems = $firstOrder->items->map(fn ($oi) => [
                    'name' => $oi->localizedSnapshotName(),
                    'photo' => $oi->item?->imageUrl(),
                    'quantity' => (int) $oi->quantity,
                    'is_bundle' => ($oi->item?->type ?? '') === 'basket',
                ]);
            }
        }

        $historyBeneficiary = null;
        $historyOrders = collect();
        if ($this->historyBeneficiaryId) {
            $historyBeneficiary = BeneficiaryPool::query()->with(['governorate', 'city'])->find($this->historyBeneficiaryId);
            if ($historyBeneficiary) {
                $historyOrders = $historyBeneficiary->benefitHistoryOrders();
            }
        }

        return view('livewire.admin-campaign-show', [
            'nisRate' => $nisRate,
            'campaignItems' => $campaignItems,
            'historyBeneficiary' => $historyBeneficiary,
            'historyOrders' => $historyOrders,
        ]);
    }
}
