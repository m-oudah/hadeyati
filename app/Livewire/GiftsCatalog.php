<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Item;
use App\Models\Setting;
use App\Services\CurrencyService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class GiftsCatalog extends Component
{
    use WithPagination;

    #[Url]
    public ?int $categoryId = null;

    #[Url]
    public string $type = 'all'; // all | basket | single_item | custom_basket

    #[Url]
    public string $mode = ''; // '' | blind_pool

    #[Url]
    public string $priceRange = 'all'; // all | under_120 | 120_200 | over_200 (ILS)

    #[Url]
    public string $sortBy = 'featured'; // featured | price_asc | price_desc | popular

    #[Url]
    public string $search = '';

    public ?int $selectedItemId = null;

    public function setTypeTab(string $tab): void
    {
        $this->type = in_array($tab, ['all', 'basket', 'single_item', 'custom_basket'], true) ? $tab : 'all';
        $this->resetPage();
    }

    public function updatedType(): void
    {
        $this->resetPage();
    }

    public function updatedPriceRange(): void
    {
        $this->resetPage();
    }

    public function updatedSortBy(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedCategoryId(): void
    {
        $this->resetPage();
    }

    public function showDetails(int $itemId): void
    {
        $this->selectedItemId = $itemId;
    }

    public function closeDetails(): void
    {
        $this->selectedItemId = null;
    }

    public function resetFilters(): void
    {
        $this->categoryId = null;
        $this->type = 'all';
        $this->priceRange = 'all';
        $this->sortBy = 'featured';
        $this->search = '';
        $this->resetPage();
    }

    public function render(CurrencyService $currencyService)
    {
        $categories = Category::query()->where('is_active', true)->orderBy('sort_order')->get();
        $globalShowCounter = (bool) Setting::getValue('show_orders_counter_globally', true);
        $ilsRate = max(0.01, (float) $currencyService->getRate('ILS')->rate_from_usd);

        $basketsCount = Item::query()->where('is_active', true)->where('type', 'basket')->count();
        $singleItemsCount = Item::query()->where('is_active', true)->where('type', 'single_item')->count();
        $allItemsCount = Item::query()->where('is_active', true)->count();

        $query = Item::query()
            ->with(['category', 'basketItems', 'governorateStocks'])
            ->where('is_active', true);

        if ($this->categoryId) {
            $query->where('category_id', $this->categoryId);
        }

        if ($this->type !== 'all') {
            $query->where('type', $this->type);
        }

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('name_ar', 'like', $term)
                    ->orWhere('name_en', 'like', $term)
                    ->orWhere('short_desc_ar', 'like', $term)
                    ->orWhere('short_desc_en', 'like', $term);
            });
        }

        $usd120 = 120 / $ilsRate;
        $usd200 = 200 / $ilsRate;
        if ($this->priceRange === 'under_120') {
            $query->where('price_usd', '<', $usd120);
        } elseif ($this->priceRange === '120_200') {
            $query->whereBetween('price_usd', [$usd120, $usd200]);
        } elseif ($this->priceRange === 'over_200') {
            $query->where('price_usd', '>', $usd200);
        }

        match ($this->sortBy) {
            'price_asc' => $query->orderBy('price_usd', 'asc'),
            'price_desc' => $query->orderBy('price_usd', 'desc'),
            'popular' => $query->orderByDesc('orders_count'),
            default => $query->orderByDesc('is_featured')->orderBy('sort_order'),
        };

        $items = $query->paginate(9);

        $modalItem = $this->selectedItemId
            ? Item::query()->with(['category', 'basketItems', 'governorateStocks.governorate'])->find($this->selectedItemId)
            : null;

        return view('livewire.gifts-catalog', [
            'categories' => $categories,
            'items' => $items,
            'basketsCount' => $basketsCount,
            'singleItemsCount' => $singleItemsCount,
            'allItemsCount' => $allItemsCount,
            'modalItem' => $modalItem,
            'globalShowCounter' => $globalShowCounter,
            'currencyService' => $currencyService,
        ]);
    }
}
