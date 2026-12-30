<?php

namespace App\Livewire;

use App\Models\OrganizationBatch;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.dashboard')]
class DistributorCampaigns extends Component
{
    use WithPagination;

    public string $search = '';
    public string $filterStatus = 'all'; // all | active | completed

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterStatus(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->filterStatus = 'all';
        $this->resetPage();
    }

    public function render()
    {
        $distributorId = (int) auth()->id();

        $baseQuery = OrganizationBatch::query()
            ->where('status', '!=', 'draft')
            ->where('payment_status', 'paid')
            ->whereHas('orders', function ($q) use ($distributorId) {
                $q->where('distributor_id', $distributorId)
                  ->where('payment_status', 'paid')
                  ->where('delivery_status', '!=', 'cancelled');
            });

        $allAssigned = (clone $baseQuery)
            ->with(['orders' => function ($q) use ($distributorId) {
                $q->where('distributor_id', $distributorId)
                  ->where('payment_status', 'paid')
                  ->where('delivery_status', '!=', 'cancelled')
                  ->select(['id', 'organization_batch_id', 'delivery_status', 'payment_status']);
            }])
            ->get();

        $totalCampaigns = $allAssigned->count();
        $pendingPackagesCount = $allAssigned->sum(fn ($b) => $b->orders->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count());
        $deliveredPackagesCount = $allAssigned->sum(fn ($b) => $b->orders->whereIn('delivery_status', ['delivered_otp', 'delivered_exception'])->count());

        $query = (clone $baseQuery)
            ->with([
                'organization',
                'governorate',
                'orders' => function ($q) use ($distributorId) {
                    $q->where('distributor_id', $distributorId)
                      ->where('payment_status', 'paid')
                      ->where('delivery_status', '!=', 'cancelled')
                      ->with('items.item');
                },
            ])
            ->latest();

        if ($this->filterStatus === 'active') {
            $query->whereHas('orders', function ($q) use ($distributorId) {
                $q->where('distributor_id', $distributorId)
                  ->where('payment_status', 'paid')
                  ->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception', 'cancelled']);
            });
        } elseif ($this->filterStatus === 'completed') {
            $query->whereDoesntHave('orders', function ($q) use ($distributorId) {
                $q->where('distributor_id', $distributorId)
                  ->where('payment_status', 'paid')
                  ->whereNotIn('delivery_status', ['delivered_otp', 'delivered_exception', 'cancelled']);
            });
        }

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                  ->orWhere('batch_code', 'like', $term)
                  ->orWhereHas('organization', fn ($oq) => $oq->where('name', 'like', $term)->orWhere('organization_name', 'like', $term));
            });
        }

        $campaigns = $query->paginate(10);

        return view('livewire.distributor-campaigns', [
            'campaigns' => $campaigns,
            'totalCampaigns' => $totalCampaigns,
            'pendingPackagesCount' => $pendingPackagesCount,
            'deliveredPackagesCount' => $deliveredPackagesCount,
        ]);
    }
}
