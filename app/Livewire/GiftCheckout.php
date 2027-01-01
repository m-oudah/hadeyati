<?php

namespace App\Livewire;

use App\Mail\OrderInvoiceMail;
use App\Models\ActivityLog;
use App\Models\CartItem;
use App\Models\City;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderPackaging;
use App\Models\PackagingType;
use App\Models\PickupPoint;
use App\Services\BlindOtpService;
use App\Services\BlindPoolService;
use App\Services\CurrencyService;
use App\Services\DeliveryPricingService;
use App\Services\GiftBagService;
use App\Services\OrdersCounterService;
use App\Services\SmsService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class GiftCheckout extends Component
{
    // 1: Customize Basket Items, 2: Recipient, 3: Delivery Address, 4: Packaging, 5: Payment & Confirm
    public int $currentStep = 1;

    public ?int $itemId = null;
    public ?int $activeCartItemId = null;
    public bool $fromGiftBag = false;
    public int $quantity = 1; // Number of baskets
    public ?int $governorateId = null;
    public ?int $cityId = null;
    public ?int $pickupPointId = null;

    // Step 1: Customizable Basket Elements
    /** @var array<int, array{id: string, label_ar: string, label_en: string, unit_label_ar: string, unit_label_en: string, qty: int, unit_price_usd: float}> */
    public array $customComponents = [];
    public ?int $extraAddonItemId = null;

    // Step 2: Recipient
    public string $fulfillmentMode = 'specific_recipient'; // specific_recipient | blind_pool
    public string $recipientName = '';
    public string $recipientPhone = '';

    // Step 3: Delivery Address
    public string $deliveryOption = 'pickup'; // pickup (default) | direct
    public string $recipientNeighborhood = '';
    public string $recipientNearestLandmark = '';
    public string $recipientAddress = '';

    // Step 4: Packaging & Gift Card
    public ?int $packagingTypeId = null;
    public string $giftMessage = '';
    public bool $hideSender = false;

    // Step 5: Donor Info & Payment (stripe | jawwal_pay)
    public string $donorName = '';
    public string $donorEmail = '';
    public string $currency = 'ILS';
    public string $paymentGateway = '';

    // Stripe Card Fields (Simulated / Gateway Ready)
    public string $cardHolderName = '';
    public string $cardNumber = '';
    public string $cardExpiry = '';
    public string $cardCvc = '';

    // Jawwal Pay Wallet & OTP Simulation (Inside Palestine)
    public string $jawwalPayPhone = '';
    public bool $jawwalPayOtpSent = false;
    public string $jawwalPayOtp = '';
    public ?string $jawwalPayDemoCode = null;

    public ?Order $completedOrder = null;
    public bool $invoiceEmailed = false;
    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->currency = session('currency', 'ILS');

        if (request('mode') === 'blind_pool') {
            $this->fulfillmentMode = 'blind_pool';
        }

        if (request()->boolean('from_bag')) {
            $giftBag = app(GiftBagService::class);
            $bagEntries = $giftBag->entries();
            if ($bagEntries->isNotEmpty()) {
                $this->fromGiftBag = true;
                $this->itemId = $bagEntries->first()['item']->id;
            }
        }

        if (!$this->fromGiftBag && ($slug = request('item'))) {
            $item = Item::query()->where('slug', $slug)->where('is_active', true)->first();
            $this->itemId = $item?->id;
        }
        if (!$this->itemId) {
            $this->itemId = Item::query()
                ->where('is_active', true)
                ->where('type', 'basket')
                ->orderBy('sort_order')
                ->value('id')
                ?? Item::query()->where('is_active', true)->orderBy('sort_order')->value('id');
        }

        $this->governorateId = request('governorate')
            ? (int) request('governorate')
            : Governorate::query()->where('is_active', true)->orderBy('sort_order')->value('id');

        $this->cityId = $this->governorateId
            ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->value('id')
            : null;

        $this->pickupPointId = ($this->deliveryOption === 'pickup' && $this->cityId)
            ? PickupPoint::query()->where('city_id', $this->cityId)->where('is_active', true)->value('id')
            : null;

        $this->packagingTypeId = PackagingType::query()
            ->where('is_active', true)
            ->where('price_usd', '<=', 0)
            ->orderByDesc('is_default')
            ->value('id')
            ?? PackagingType::query()
                ->where('is_active', true)
                ->orderByDesc('is_default')
                ->value('id');

        if (auth()->check()) {
            $this->donorName = auth()->user()->name;
            $this->donorEmail = auth()->user()->email;
        }

        if ($this->fromGiftBag) {
            $giftBag = app(GiftBagService::class);
            $this->customComponents = $giftBag->toCustomComponents();

            // Restore previously saved step & checkout inputs for /gift?from_bag=1
            $savedProgress = $giftBag->getCheckoutProgress();
            if ($savedProgress) {
                $this->quantity = max(1, (int) $savedProgress['quantity']);
                $this->restoreCheckoutStateArray($savedProgress['state'], (int) $savedProgress['current_step']);
            }
        } else {
            $this->loadDefaultComponentsForItem();
        }

        // If authenticated (and not already checking out from unified Gift Bag), resume or auto-save single item checkout into cart_items
        if (!$this->fromGiftBag && auth()->check() && $this->itemId && \Illuminate\Support\Facades\Schema::hasTable('cart_items')) {
            $requestedCartId = request('cart_item') ? (int) request('cart_item') : null;
            $existing = null;

            if ($requestedCartId) {
                $existing = CartItem::query()
                    ->whereKey($requestedCartId)
                    ->where('user_id', auth()->id())
                    ->where('status', CartItem::STATUS_UNPAID)
                    ->first();
            }

            if (!$existing) {
                $existing = CartItem::query()
                    ->where('user_id', auth()->id())
                    ->where('item_id', $this->itemId)
                    ->where('status', CartItem::STATUS_UNPAID)
                    ->latest('updated_at')
                    ->first();
            }

            if ($existing) {
                $this->activeCartItemId = $existing->id;
                $this->itemId = $existing->item_id;
                $this->quantity = max(1, (int) $existing->quantity);
                if (is_array($existing->custom_components_json) && !empty($existing->custom_components_json)) {
                    $this->customComponents = $existing->custom_components_json;
                } else {
                    $this->loadDefaultComponentsForItem();
                }

                // Restore saved checkout step & form inputs when resuming from cart
                if ($requestedCartId) {
                    $this->restoreCheckoutStateFromCart($existing);
                } else {
                    $existing->touch();
                }
            } else {
                $unitUsd = $this->customBasketUnitUsd();
                $payload = [
                    'user_id' => auth()->id(),
                    'item_id' => $this->itemId,
                    'quantity' => $this->quantity,
                    'custom_components_json' => $this->customComponents,
                    'unit_price_usd' => $unitUsd,
                    'subtotal_usd' => round($unitUsd * $this->quantity, 2),
                    'status' => CartItem::STATUS_UNPAID,
                    'customer_email' => auth()->user()->email,
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('cart_items', 'current_step')) {
                    $payload['current_step'] = $this->currentStep;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('cart_items', 'checkout_state_json')) {
                    $payload['checkout_state_json'] = $this->captureCheckoutState();
                }
                $created = CartItem::query()->create($payload);
                $this->activeCartItemId = $created->id;
            }
        } elseif (!auth()->check() && $this->itemId) {
            // Save guest draft in session so it automatically transfers to cart_items upon login/register
            $this->saveGuestCartSession();
        }
    }

    protected function captureCheckoutState(): array
    {
        return [
            'fulfillmentMode' => $this->fulfillmentMode,
            'recipientName' => $this->recipientName,
            'recipientPhone' => $this->recipientPhone,
            'deliveryOption' => $this->deliveryOption,
            'governorateId' => $this->governorateId,
            'cityId' => $this->cityId,
            'recipientNeighborhood' => $this->recipientNeighborhood,
            'recipientNearestLandmark' => $this->recipientNearestLandmark,
            'recipientAddress' => $this->recipientAddress,
            'packagingTypeId' => $this->packagingTypeId,
            'giftMessage' => $this->giftMessage,
            'hideSender' => $this->hideSender,
            'donorName' => $this->donorName,
            'donorEmail' => $this->donorEmail,
        ];
    }

    protected function restoreCheckoutStateFromCart(CartItem $cartItem): void
    {
        $state = is_array($cartItem->checkout_state_json) ? $cartItem->checkout_state_json : [];
        $savedStep = (int) ($cartItem->current_step ?? 1);
        $this->restoreCheckoutStateArray($state, $savedStep);
    }

    protected function restoreCheckoutStateArray(array $state, int $savedStep = 1): void
    {
        if (!empty($state['fulfillmentMode']) && in_array($state['fulfillmentMode'], ['specific_recipient', 'blind_pool'], true)) {
            $this->fulfillmentMode = $state['fulfillmentMode'];
        }
        if (isset($state['recipientName'])) {
            $this->recipientName = (string) $state['recipientName'];
        }
        if (isset($state['recipientPhone'])) {
            $this->recipientPhone = (string) $state['recipientPhone'];
        }
        if (!empty($state['deliveryOption']) && in_array($state['deliveryOption'], ['pickup', 'direct'], true)) {
            $this->deliveryOption = $state['deliveryOption'];
        }
        if (!empty($state['governorateId'])) {
            $this->governorateId = (int) $state['governorateId'];
        }
        if (array_key_exists('cityId', $state)) {
            $this->cityId = $state['cityId'] ? (int) $state['cityId'] : null;
        }
        if (isset($state['recipientNeighborhood'])) {
            $this->recipientNeighborhood = (string) $state['recipientNeighborhood'];
        }
        if (isset($state['recipientNearestLandmark'])) {
            $this->recipientNearestLandmark = (string) $state['recipientNearestLandmark'];
        }
        if (isset($state['recipientAddress'])) {
            $this->recipientAddress = (string) $state['recipientAddress'];
        }
        if (!empty($state['packagingTypeId'])) {
            $pkg = PackagingType::query()->whereKey((int) $state['packagingTypeId'])->where('is_active', true)->first();
            // Only restore enabled (free) packaging types; paid custom bag is currently disabled ("Coming soon")
            if ($pkg && (float) $pkg->price_usd <= 0) {
                $this->packagingTypeId = $pkg->id;
            }
        }
        if (isset($state['giftMessage'])) {
            $this->giftMessage = (string) $state['giftMessage'];
        }
        if (isset($state['hideSender'])) {
            $this->hideSender = (bool) $state['hideSender'];
        }
        if (!empty($state['donorName']) && trim($this->donorName) === '') {
            $this->donorName = (string) $state['donorName'];
        }
        if (!empty($state['donorEmail']) && trim($this->donorEmail) === '') {
            $this->donorEmail = (string) $state['donorEmail'];
        }

        if ($savedStep >= 1 && $savedStep <= 5) {
            if ($this->fulfillmentMode === 'blind_pool' && $savedStep === 3) {
                $savedStep = 4;
            }
            $this->currentStep = $savedStep;
        }
    }

    protected function saveGuestCartSession(): void
    {
        if (!$this->itemId) {
            return;
        }
        $guestCart = session('guest_cart_items', []);
        $unitUsd = $this->customBasketUnitUsd();
        $guestCart[$this->itemId] = [
            'item_id' => $this->itemId,
            'quantity' => max(1, $this->quantity),
            'custom_components_json' => $this->customComponents,
            'unit_price_usd' => $unitUsd,
            'subtotal_usd' => round($unitUsd * max(1, $this->quantity), 2),
            'current_step' => $this->currentStep,
            'checkout_state_json' => $this->captureCheckoutState(),
        ];
        session(['guest_cart_items' => $guestCart]);
    }

    protected function syncActiveCartItem(bool $syncBagItems = false): void
    {
        if ($this->fromGiftBag) {
            $giftBag = app(GiftBagService::class);
            if ($syncBagItems) {
                $giftBag->syncFromCustomComponents($this->customComponents);
                $this->dispatch('gift-bag-updated');
            }
            $giftBag->saveCheckoutProgress($this->currentStep, $this->quantity, $this->captureCheckoutState());
            return;
        }

        if (!auth()->check()) {
            $this->saveGuestCartSession();
            return;
        }

        if (!$this->activeCartItemId || !\Illuminate\Support\Facades\Schema::hasTable('cart_items')) {
            return;
        }

        $unitUsd = $this->customBasketUnitUsd();
        $update = [
            'quantity' => max(1, $this->quantity),
            'custom_components_json' => $this->customComponents,
            'unit_price_usd' => $unitUsd,
            'subtotal_usd' => round($unitUsd * max(1, $this->quantity), 2),
            'customer_email' => trim($this->donorEmail) ?: auth()->user()->email,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('cart_items', 'current_step')) {
            $update['current_step'] = $this->currentStep;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('cart_items', 'checkout_state_json')) {
            $update['checkout_state_json'] = $this->captureCheckoutState();
        }

        $cartRow = CartItem::query()
            ->whereKey($this->activeCartItemId)
            ->where('user_id', auth()->id())
            ->where('status', CartItem::STATUS_UNPAID)
            ->first();

        if ($cartRow) {
            // Update via Eloquent model instance so array casts encode JSON columns properly
            $cartRow->update($update);
        }
    }

    public function loadDefaultComponentsForItem(): void
    {
        $item = Item::query()->with('basketItems')->find($this->itemId);
        if (!$item) {
            $this->customComponents = [];
            return;
        }

        $baseUsd = $item->effectivePriceUsd($this->governorateId);
        $components = $item->basketItems;

        if ($components->isEmpty()) {
            $this->customComponents = [
                [
                    'id' => 'base-' . $item->id,
                    'label_ar' => $item->name_ar,
                    'label_en' => $item->name_en,
                    'unit_label_ar' => 'وحدة',
                    'unit_label_en' => 'Unit',
                    'qty' => 1,
                    'unit_price_usd' => round($baseUsd, 2),
                ],
            ];
            return;
        }

        $count = $components->count();
        $perItemUsd = round($baseUsd / $count, 2);
        $runningSum = 0.0;
        $list = [];

        foreach ($components as $idx => $comp) {
            // Adjust last item slightly so initial total matches exact basket price
            $unitUsd = ($idx === $count - 1)
                ? round($baseUsd - $runningSum, 2)
                : $perItemUsd;
            $runningSum += $unitUsd;

            $list[] = [
                'id' => 'comp-' . $comp->id,
                'label_ar' => $comp->label_ar,
                'label_en' => $comp->label_en,
                'unit_label_ar' => $comp->quantity_label_ar ?? '1 وحدة',
                'unit_label_en' => $comp->quantity_label_en ?? '1 unit',
                'qty' => 1,
                'unit_price_usd' => max(0.5, $unitUsd),
            ];
        }

        $this->customComponents = $list;
    }

    public function incrementComponent(int $index): void
    {
        if (isset($this->customComponents[$index]) && $this->customComponents[$index]['qty'] < 20) {
            $this->customComponents[$index]['qty']++;
            $this->syncActiveCartItem(true);
        }
    }

    public function decrementComponent(int $index): void
    {
        if (isset($this->customComponents[$index])) {
            if ($this->customComponents[$index]['qty'] > 1) {
                $this->customComponents[$index]['qty']--;
                $this->syncActiveCartItem(true);
            } else {
                $this->removeComponent($index);
            }
        }
    }

    public function removeComponent(int $index): void
    {
        if (isset($this->customComponents[$index])) {
            unset($this->customComponents[$index]);
            $this->customComponents = array_values($this->customComponents);
            $this->syncActiveCartItem(true);
        }
    }

    public function addExtraComponent(): void
    {
        if (!$this->extraAddonItemId) {
            return;
        }

        $addon = Item::query()->find($this->extraAddonItemId);
        if (!$addon) {
            return;
        }

        $key = $this->fromGiftBag ? ('bag-' . $addon->id) : ('addon-' . $addon->id);
        foreach ($this->customComponents as $idx => $comp) {
            if ($comp['id'] === $key || $comp['id'] === ('bag-' . $addon->id) || $comp['id'] === ('addon-' . $addon->id)) {
                $this->customComponents[$idx]['qty']++;
                $this->extraAddonItemId = null;
                $this->syncActiveCartItem(true);
                return;
            }
        }

        $this->customComponents[] = [
            'id' => $key,
            'label_ar' => $addon->name_ar,
            'label_en' => $addon->name_en,
            'unit_label_ar' => $addon->unit_size_ar ?: 'إضافة مخصصة',
            'unit_label_en' => $addon->unit_size_en ?: 'Custom Add-on',
            'qty' => 1,
            'unit_price_usd' => (float) $addon->price_usd,
        ];

        $this->extraAddonItemId = null;
        $this->syncActiveCartItem(true);
    }

    public function resetComponents(): void
    {
        if ($this->fromGiftBag) {
            $this->customComponents = app(GiftBagService::class)->toCustomComponents();
        } else {
            $this->loadDefaultComponentsForItem();
        }
        $this->errorMessage = null;
        $this->syncActiveCartItem(true);
    }

    public function customBasketUnitUsd(): float
    {
        $sum = 0.0;
        foreach ($this->customComponents as $comp) {
            $sum += ((float) $comp['unit_price_usd']) * max(1, (int) $comp['qty']);
        }

        return round($sum, 2);
    }

    public function selectDeliveryOption(string $option): void
    {
        $this->deliveryOption = $option === 'pickup' ? 'pickup' : 'direct';
        if ($this->deliveryOption === 'direct') {
            $this->pickupPointId = null;
        } else {
            $this->pickupPointId = $this->cityId
                ? PickupPoint::query()->where('city_id', $this->cityId)->where('is_active', true)->value('id')
                : null;
        }
        $this->resetErrorBag(['recipientAddress']);
        $this->syncActiveCartItem();
    }

    public function updatedFulfillmentMode(): void
    {
        $this->syncActiveCartItem();
    }

    public function updatedHideSender(): void
    {
        $this->syncActiveCartItem();
    }

    public function updatedGovernorateId(): void
    {
        $this->cityId = $this->governorateId
            ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->value('id')
            : null;

        $this->pickupPointId = ($this->deliveryOption === 'pickup' && $this->cityId)
            ? PickupPoint::query()->where('city_id', $this->cityId)->where('is_active', true)->value('id')
            : null;
        $this->errorMessage = null;
        $this->syncActiveCartItem();
    }

    public function updatedCityId(): void
    {
        $this->pickupPointId = ($this->deliveryOption === 'pickup' && $this->cityId)
            ? PickupPoint::query()->where('city_id', $this->cityId)->where('is_active', true)->value('id')
            : null;
        $this->syncActiveCartItem();
    }

    public function incrementQty(): void
    {
        if ($this->quantity < 50) {
            $this->quantity++;
            $this->syncActiveCartItem();
        }
    }

    public function decrementQty(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
            $this->syncActiveCartItem();
        }
    }

    public function nextStep(): void
    {
        $this->errorMessage = null;

        if ($this->currentStep === 1) {
            if (empty($this->customComponents)) {
                $this->errorMessage = app()->getLocale() === 'ar'
                    ? 'يجب أن تحتوي السلة على صنف واحد على الأقل. يمكنك استعادة المكونات أو إضافة صنف.'
                    : 'Your basket must contain at least one item. Restore defaults or add an item.';
                return;
            }
            $this->currentStep = 2;
            $this->syncActiveCartItem();
            return;
        }

        if ($this->currentStep === 2) {
            $this->validateStepTwo();
            if ($this->getErrorBag()->isNotEmpty()) {
                return;
            }

            // When "I don't know a specific family" (blind_pool) is selected,
            // skip Step 3 (Delivery Address) — platform administration handles family & address assignment.
            if ($this->fulfillmentMode === 'blind_pool') {
                $this->ensureBlindPoolGovernorate();
                $this->currentStep = 4;
                $this->syncActiveCartItem();
                return;
            }

            $this->currentStep = 3;
            $this->syncActiveCartItem();
            return;
        }

        if ($this->currentStep === 3) {
            if (!$this->validateStepThree()) {
                return;
            }
            $this->currentStep = 4;
            $this->syncActiveCartItem();
            return;
        }

        if ($this->currentStep === 4) {
            $this->validate([
                'packagingTypeId' => 'required|exists:packaging_types,id',
                'giftMessage' => 'nullable|string|max:400',
            ]);
            $this->currentStep = 5;
            $this->syncActiveCartItem();
        }
    }

    public function updatedPackagingTypeId($value): void
    {
        $pkg = PackagingType::query()->find($value);
        if ($pkg && (float) $pkg->price_usd > 0) {
            // Custom paid bag is disabled ("Coming soon") — revert to free default packaging
            $this->packagingTypeId = PackagingType::query()
                ->where('is_active', true)
                ->where('price_usd', '<=', 0)
                ->orderByDesc('is_default')
                ->value('id');
        }
        $this->syncActiveCartItem();
    }

    public function previousStep(): void
    {
        $this->errorMessage = null;
        if ($this->currentStep === 4 && $this->fulfillmentMode === 'blind_pool') {
            $this->currentStep = 2;
            $this->syncActiveCartItem();
            return;
        }
        if ($this->currentStep > 1) {
            $this->currentStep--;
            $this->syncActiveCartItem();
        }
    }

    public function goToStep(int $step): void
    {
        if ($step === 3 && $this->fulfillmentMode === 'blind_pool') {
            return;
        }
        if ($step >= 1 && $step < $this->currentStep) {
            $this->errorMessage = null;
            $this->currentStep = $step;
            $this->syncActiveCartItem();
        }
    }

    protected function ensureBlindPoolGovernorate(): void
    {
        if (!$this->governorateId) {
            $this->governorateId = Governorate::query()->where('is_active', true)->orderBy('sort_order')->value('id');
        }
        $this->cityId = null;
        $this->pickupPointId = null;
        $this->recipientNeighborhood = '';
        $this->recipientNearestLandmark = '';
        $this->recipientAddress = '';
    }

    protected function validateStepTwo(): void
    {
        $rules = [
            'itemId' => 'required|exists:items,id',
            'quantity' => 'required|integer|min:1|max:50',
            'fulfillmentMode' => 'required|in:specific_recipient,blind_pool',
        ];

        if ($this->fulfillmentMode === 'specific_recipient') {
            $this->recipientPhone = substr(preg_replace('/\D+/', '', $this->recipientPhone), 0, 10);
            $rules['recipientName'] = 'required|string|max:120';
            $rules['recipientPhone'] = ['required', 'regex:' . SmsService::LOCAL_MOBILE_REGEX];
        }

        $this->validate($rules, [
            'recipientPhone.required' => app()->getLocale() === 'ar'
                ? 'يرجى إدخال رقم جوال المستفيد.'
                : 'Please enter the recipient mobile number.',
            'recipientPhone.regex' => SmsService::mobileValidationMessage(),
        ]);

        if ($this->fulfillmentMode === 'specific_recipient') {
            if (!SmsService::normalizePalestinianPhone($this->recipientPhone)) {
                $this->addError('recipientPhone', app()->getLocale() === 'ar'
                    ? 'يرجى إدخال رقم جوال فلسطيني صحيح مكون من 10 أرقام (مثل 0599123456 أو 0569123456).'
                    : 'Please enter a valid 10-digit Palestinian mobile number (e.g. 0599123456).');
            }
        }
    }

    protected function validateStepThree(): bool
    {
        if ($this->fulfillmentMode === 'blind_pool') {
            $this->ensureBlindPoolGovernorate();
            return true;
        }

        $rules = [
            'governorateId' => 'required|exists:governorates,id',
            'cityId' => 'nullable|exists:cities,id',
            'pickupPointId' => 'nullable|exists:pickup_points,id',
        ];

        if ($this->fulfillmentMode === 'specific_recipient' && $this->deliveryOption === 'direct') {
            $rules['recipientNeighborhood'] = 'required|string|max:120';
            $rules['recipientNearestLandmark'] = 'required|string|max:180';
            $rules['recipientAddress'] = 'required|string|max:250';
        }

        $this->validate($rules, [
            'recipientNeighborhood.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال اسم الحي.' : 'Please enter the neighborhood.',
            'recipientNearestLandmark.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال أقرب معلم معروف.' : 'Please enter the nearest landmark.',
            'recipientAddress.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال وصف العنوان التفصيلي.' : 'Please enter the detailed address description.',
        ]);

        $item = Item::query()->find($this->itemId);
        if (!$item || !$item->is_active) {
            $this->errorMessage = app()->getLocale() === 'ar'
                ? 'هذا الصنف أو السلة غير متاح حالياً على المنصة.'
                : 'This item or basket is currently unavailable.';
            return false;
        }

        return true;
    }

    public function fillTestStripeCard(): void
    {
        $this->cardHolderName = $this->donorName ?: 'Hadeyati Donor';
        $this->cardNumber = '4242 4242 4242 4242';
        $this->cardExpiry = '12/29';
        $this->cardCvc = '424';
        $this->resetErrorBag(['cardHolderName', 'cardNumber', 'cardExpiry', 'cardCvc']);
    }

    public function sendJawwalPayOtp(): void
    {
        $this->resetErrorBag(['jawwalPayPhone', 'jawwalPayOtp']);
        $raw = preg_replace('/\D+/', '', trim($this->jawwalPayPhone));
        $this->jawwalPayPhone = substr($raw, 0, 10);
        if (!preg_match(SmsService::LOCAL_MOBILE_REGEX, $this->jawwalPayPhone)) {
            $this->addError('jawwalPayPhone', SmsService::mobileValidationMessage());
            return;
        }

        $this->jawwalPayDemoCode = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
        $this->jawwalPayOtpSent = true;
        $this->jawwalPayOtp = '';
    }

    public function submitOrder(
        CurrencyService $currencyService,
        DeliveryPricingService $deliveryPricingService,
        BlindPoolService $blindPoolService,
        OrdersCounterService $ordersCounterService,
        BlindOtpService $blindOtpService
    ): void {
        $this->errorMessage = null;

        if (empty($this->customComponents)) {
            $this->currentStep = 1;
            $this->errorMessage = app()->getLocale() === 'ar'
                ? 'يجب أن تحتوي السلة على صنف واحد على الأقل.'
                : 'Your basket must contain at least one item.';
            return;
        }

        $this->validateStepTwo();
        if ($this->getErrorBag()->isNotEmpty()) {
            $this->currentStep = 2;
            return;
        }
        if (!$this->validateStepThree()) {
            $this->currentStep = 3;
            return;
        }

        $rules = [
            'packagingTypeId' => 'required|exists:packaging_types,id',
            'donorName' => 'nullable|string|max:120',
            'donorEmail' => 'nullable|email|max:150',
            'currency' => 'required|in:USD,EUR,JOD,ILS',
            'paymentGateway' => 'required|in:stripe,jawwal_pay,wallet',
        ];

        if ($this->paymentGateway === 'stripe') {
            $rules['cardNumber'] = 'required|string|min:12|max:23';
            $rules['cardExpiry'] = ['required', 'regex:/^(0[1-9]|1[0-2])\s*\/\s*\d{2,4}$/'];
            $rules['cardCvc'] = 'required|digits_between:3,4';
        } elseif ($this->paymentGateway === 'jawwal_pay') {
            $this->jawwalPayPhone = substr(preg_replace('/\D+/', '', $this->jawwalPayPhone), 0, 10);
            $rules['jawwalPayPhone'] = ['required', 'regex:' . SmsService::LOCAL_MOBILE_REGEX];
        }

        $this->validate($rules, [
            'paymentGateway.required' => app()->getLocale() === 'ar' ? 'يرجى اختيار طريقة الدفع أولاً (البطاقة البنكية أو جوال بي).' : 'Please select a payment method first.',
            'paymentGateway.in' => app()->getLocale() === 'ar' ? 'يرجى اختيار طريقة الدفع أولاً (البطاقة البنكية أو جوال بي).' : 'Please select a payment method first.',
            'cardNumber.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال رقم البطاقة البنكية.' : 'Please enter your card number.',
            'cardExpiry.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال تاريخ انتهاء البطاقة (MM/YY).' : 'Please enter card expiry (MM/YY).',
            'cardExpiry.regex' => app()->getLocale() === 'ar' ? 'صيغة تاريخ الانتهاء يجب أن تكون MM/YY.' : 'Expiry must be in MM/YY format.',
            'cardCvc.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال رمز الأمان CVC.' : 'Please enter the CVC code.',
            'jawwalPayPhone.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال رقم محفظة جوال بي.' : 'Please enter your Jawwal Pay wallet number.',
            'jawwalPayPhone.regex' => SmsService::mobileValidationMessage(),
        ]);

        if ($this->paymentGateway === 'stripe') {
            $digits = preg_replace('/\D+/', '', $this->cardNumber);
            if (strlen($digits) < 13 || strlen($digits) > 19) {
                $this->addError('cardNumber', app()->getLocale() === 'ar'
                    ? 'رقم البطاقة البنكية غير صحيح (يجب أن يتكون من 16 رقماً).'
                    : 'Invalid card number (must be 16 digits).');
                return;
            }
        }

        if ($this->paymentGateway === 'jawwal_pay') {
            if (!SmsService::normalizePalestinianPhone($this->jawwalPayPhone)) {
                $this->addError('jawwalPayPhone', app()->getLocale() === 'ar'
                    ? 'يرجى إدخال رقم محفظة جوال بي صحيح (059xxxxxxx أو 056xxxxxxx).'
                    : 'Please enter a valid Jawwal Pay mobile number.');
                return;
            }
            if (!$this->jawwalPayOtpSent) {
                $this->addError('jawwalPayPhone', app()->getLocale() === 'ar'
                    ? 'يرجى الضغط على زر «إرسال رمز التحقق (OTP)» أولاً ثم إدخال رمز التحقق المرسل.'
                    : 'Please click "Send Verification OTP" first and enter the verification code.');
                return;
            }
            $cleanOtp = preg_replace('/\D+/', '', (string) $this->jawwalPayOtp);
            $expectedOtp = preg_replace('/\D+/', '', (string) $this->jawwalPayDemoCode);
            if ($cleanOtp === '' || $cleanOtp !== $expectedOtp) {
                $this->addError('jawwalPayOtp', app()->getLocale() === 'ar'
                    ? 'رمز التحقق غير مطابق للرمز المرسل إلى محفظة جوال بي.'
                    : 'OTP code does not match the code sent to your Jawwal Pay wallet.');
                return;
            }
        }

        if ($this->paymentGateway === 'wallet') {
            if (!auth()->check()) {
                $this->errorMessage = app()->getLocale() === 'ar'
                    ? 'يرجى تسجيل الدخول لاستخدام الرصيد المتاح.'
                    : 'Please sign in to pay using your wallet balance.';
                return;
            }
        }

        $normalizedPhone = $this->fulfillmentMode === 'specific_recipient'
            ? SmsService::normalizePalestinianPhone($this->recipientPhone)
            : null;

        $item = Item::query()->with('governorateStocks')->findOrFail($this->itemId);
        $packaging = PackagingType::query()->findOrFail($this->packagingTypeId);
        $unitPriceUsd = $this->customBasketUnitUsd();
        $subtotalUsd = round($unitPriceUsd * $this->quantity, 2);
        $packagingFeeUsd = (float) $packaging->price_usd;
        $effectiveGiftMessage = $packagingFeeUsd > 0 ? ($this->giftMessage ?: null) : null;
        $deliveryFeeUsd = $this->deliveryOption === 'pickup'
            ? 0.0
            : $deliveryPricingService->resolveDeliveryFeeUsd(
                $this->governorateId,
                $this->cityId,
                null
            );
        $totalUsd = round($subtotalUsd + $packagingFeeUsd + $deliveryFeeUsd, 2);

        $rate = $currencyService->getRate($this->currency);
        $totalCharged = round($totalUsd * (float) $rate->rate_from_usd, 2);

        try {
            $order = DB::transaction(function () use (
                $item,
                $packaging,
                $unitPriceUsd,
                $subtotalUsd,
                $packagingFeeUsd,
                $effectiveGiftMessage,
                $deliveryFeeUsd,
                $totalUsd,
                $rate,
                $totalCharged,
                $normalizedPhone,
                $blindPoolService
            ) {
                // If paying via customer wallet balance, atomically lock & deduct from users.wallet_balance_usd
                $walletUsedUsd = 0.0;
                if ($this->paymentGateway === 'wallet') {
                    if (!\Illuminate\Support\Facades\Schema::hasColumn('users', 'wallet_balance_usd')) {
                        throw new \RuntimeException(app()->getLocale() === 'ar'
                            ? 'خدمة الرصيد غير مفعلة بعد في قاعدة البيانات.'
                            : 'Wallet balance is not enabled yet.');
                    }
                    $payer = \App\Models\User::query()->whereKey(auth()->id())->lockForUpdate()->first();
                    $availableUsd = $payer ? (float) $payer->wallet_balance_usd : 0.0;
                    if (($availableUsd + 0.01) < $totalUsd) {
                        throw new \RuntimeException(app()->getLocale() === 'ar'
                            ? 'الرصيد المتاح في حسابك غير كافٍ لتغطية إجمالي هذا الطلب. يرجى اختيار البطاقة البنكية أو جوال بي.'
                            : 'Your available wallet balance is insufficient for this order total.');
                    }
                    $payer->wallet_balance_usd = round(max(0.0, $availableUsd - $totalUsd), 4);
                    $payer->save();
                    $walletUsedUsd = $totalUsd;
                }

                // For "I don't know a specific family" (blind_pool), do NOT auto-assign a family.
                $beneficiaryId = null;

                $orderPayload = [
                    'order_number' => Order::generateOrderNumber(),
                    'donor_id' => auth()->id(),
                    'order_type' => 'individual',
                    'fulfillment_mode' => $this->fulfillmentMode,
                    'beneficiary_pool_id' => $beneficiaryId,
                    'governorate_id' => $this->governorateId,
                    'city_id' => $this->cityId,
                    'pickup_point_id' => $this->deliveryOption === 'pickup' ? $this->pickupPointId : null,
                    'recipient_name_encrypted' => $this->fulfillmentMode === 'specific_recipient' ? $this->recipientName : null,
                    'recipient_phone_encrypted' => $this->fulfillmentMode === 'specific_recipient' ? $normalizedPhone : null,
                    'recipient_address_encrypted' => $this->fulfillmentMode === 'specific_recipient'
                        ? ($this->deliveryOption === 'pickup'
                            ? (app()->getLocale() === 'ar' ? 'استلام من نقطة استلام معتمدة (تُرسل بياناتها للمستفيد لاحقاً)' : 'Pickup from accredited point (details sent to recipient later)')
                            : trim($this->recipientAddress))
                        : null,
                    'donor_name' => ($this->hideSender || trim($this->donorName) === '')
                        ? (app()->getLocale() === 'ar' ? 'فاعل خير' : 'Anonymous Donor')
                        : trim($this->donorName),
                    'donor_email' => trim($this->donorEmail) ?: null,
                    'hide_sender' => $this->hideSender,
                    'gift_message' => $effectiveGiftMessage,
                    'currency' => $rate->code,
                    'fx_rate_snapshot' => $rate->rate_from_usd,
                    'subtotal_usd' => $subtotalUsd,
                    'packaging_fee_usd' => $packagingFeeUsd,
                    'delivery_fee_usd' => $deliveryFeeUsd,
                    'total_usd' => $totalUsd,
                    'total_charged' => $totalCharged,
                    'payment_gateway' => $this->paymentGateway,
                    'payment_status' => 'pending',
                    'delivery_status' => 'pending',
                ];
                if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'wallet_used_usd') && $walletUsedUsd > 0) {
                    $orderPayload['wallet_used_usd'] = $walletUsedUsd;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'recipient_neighborhood')) {
                    $orderPayload['recipient_neighborhood'] = ($this->fulfillmentMode === 'specific_recipient' && $this->deliveryOption === 'direct')
                        ? (trim($this->recipientNeighborhood) ?: null)
                        : null;
                }
                if (\Illuminate\Support\Facades\Schema::hasColumn('orders', 'recipient_nearest_landmark')) {
                    $orderPayload['recipient_nearest_landmark'] = ($this->fulfillmentMode === 'specific_recipient' && $this->deliveryOption === 'direct')
                        ? (trim($this->recipientNearestLandmark) ?: null)
                        : null;
                }

                $order = Order::create($orderPayload);

                $isMultiBag = $this->fromGiftBag && count($this->customComponents) > 1;
                $snapAr = $isMultiBag
                    ? ('هدية مخصصة (' . count($this->customComponents) . ' أصناف)')
                    : $item->name_ar;
                $snapEn = $isMultiBag
                    ? ('Custom Gift (' . count($this->customComponents) . ' items)')
                    : $item->name_en;

                OrderItem::create([
                    'order_id' => $order->id,
                    'item_id' => $item->id,
                    'item_name_ar_snapshot' => $snapAr,
                    'item_name_en_snapshot' => $snapEn,
                    'unit_price_usd_snapshot' => $unitPriceUsd,
                    'quantity' => $this->quantity,
                    'line_total_usd_snapshot' => $subtotalUsd,
                    'custom_components_json' => $this->customComponents,
                ]);

                OrderPackaging::create([
                    'order_id' => $order->id,
                    'packaging_type_id' => $packaging->id,
                    'packaging_name_ar_snapshot' => $packaging->name_ar,
                    'packaging_name_en_snapshot' => $packaging->name_en,
                    'price_usd_snapshot' => $packagingFeeUsd,
                    'gift_card_message' => $effectiveGiftMessage,
                    'hide_sender' => $this->hideSender,
                ]);

                return $order;
            });
        } catch (\RuntimeException $e) {
            $this->errorMessage = $e->getMessage();
            return;
        }

        $prefix = match ($this->paymentGateway) {
            'jawwal_pay' => 'JPAY',
            'wallet' => 'WALLET',
            default => 'STRIPE',
        };
        $paymentRef = $prefix . '-' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 10));
        $paidOrder = $ordersCounterService->markOrderPaidAndIncrementCounters($order, $this->paymentGateway, $paymentRef);
        if (!$paidOrder->isBlindPool() || $paidOrder->beneficiary_pool_id !== null) {
            $blindOtpService->issueOtp($paidOrder);
        }

        $freshOrder = $paidOrder->fresh(['items', 'packaging', 'governorate', 'city', 'pickupPoint', 'beneficiary']);

        if ($this->fromGiftBag) {
            app(GiftBagService::class)->markAllPaid($freshOrder->id);
            $this->dispatch('gift-bag-updated');
        }

        // Mark saved cart item as paid so it leaves the unpaid remarketing queue
        if (auth()->check() && \Illuminate\Support\Facades\Schema::hasTable('cart_items')) {
            if ($this->activeCartItemId) {
                CartItem::query()
                    ->whereKey($this->activeCartItemId)
                    ->where('user_id', auth()->id())
                    ->update([
                        'status' => CartItem::STATUS_PAID,
                        'order_id' => $freshOrder->id,
                    ]);
            } elseif ($this->itemId) {
                CartItem::query()
                    ->where('user_id', auth()->id())
                    ->where('item_id', $this->itemId)
                    ->where('status', CartItem::STATUS_UNPAID)
                    ->update([
                        'status' => CartItem::STATUS_PAID,
                        'order_id' => $freshOrder->id,
                    ]);
            }
        }

        ActivityLog::record(
            'orders',
            'order.created',
            "إنشاء ودفع طلب جديد رقم {$freshOrder->order_number} (" . ($freshOrder->isBlindPool() ? 'لا أعرف عائلة معينة' : 'مستفيد محدد') . ") عبر {$freshOrder->payment_gateway}",
            "Created and paid order {$freshOrder->order_number} via {$freshOrder->payment_gateway}",
            $freshOrder,
            ['actor_name' => $freshOrder->donor_name ?? 'زائر / ضيف']
        );

        // Send a copy of the exact invoice to the donor's email entered in the Payment step
        if (!empty($freshOrder->donor_email)) {
            try {
                Mail::to($freshOrder->donor_email)->send(new OrderInvoiceMail($freshOrder));
                $this->invoiceEmailed = true;
            } catch (\Throwable $e) {
                $this->invoiceEmailed = false;
                Log::warning('Failed to email order invoice receipt', [
                    'order_number' => $freshOrder->order_number,
                    'email' => $freshOrder->donor_email,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $this->completedOrder = $freshOrder;
        $this->dispatch('order-completed-scroll-top');
    }

    public function render(CurrencyService $currencyService, DeliveryPricingService $deliveryPricingService)
    {
        $items = Item::query()->with('governorateStocks')->where('is_active', true)->orderBy('sort_order')->get();
        $selectedItem = $items->firstWhere('id', $this->itemId) ?? $items->first();
        $addonItems = $items->where('type', 'single_item')->values();
        $governorates = Governorate::query()->where('is_active', true)->orderBy('sort_order')->get();
        $cities = $this->governorateId
            ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->get()
            : collect();
        $pickupPoints = $this->cityId
            ? PickupPoint::query()->where('city_id', $this->cityId)->where('is_active', true)->get()
            : collect();
        $packagingTypes = PackagingType::query()->where('is_active', true)->orderBy('sort_order')->get();

        $selectedPackaging = $packagingTypes->firstWhere('id', $this->packagingTypeId);

        $customUnitUsd = $this->customBasketUnitUsd();
        $subtotalUsd = round($customUnitUsd * max(1, $this->quantity), 2);
        $packagingFeeUsd = $selectedPackaging ? (float) $selectedPackaging->price_usd : 0.0;
        $directDeliveryFeeUsd = $this->governorateId
            ? $deliveryPricingService->resolveDeliveryFeeUsd($this->governorateId, $this->cityId, null)
            : 0.0;
        $deliveryFeeUsd = $this->deliveryOption === 'pickup' ? 0.0 : $directDeliveryFeeUsd;
        $totalUsd = round($subtotalUsd + $packagingFeeUsd + $deliveryFeeUsd, 2);

        $walletBalanceUsd = auth()->check() ? auth()->user()->walletBalanceUsd() : 0.0;

        return view('livewire.gift-checkout', [
            'items' => $items,
            'selectedItem' => $selectedItem,
            'addonItems' => $addonItems,
            'governorates' => $governorates,
            'cities' => $cities,
            'pickupPoints' => $pickupPoints,
            'packagingTypes' => $packagingTypes,
            'selectedPackaging' => $selectedPackaging,
            'customUnitUsd' => $customUnitUsd,
            'subtotalUsd' => $subtotalUsd,
            'packagingFeeUsd' => $packagingFeeUsd,
            'directDeliveryFeeUsd' => $directDeliveryFeeUsd,
            'deliveryFeeUsd' => $deliveryFeeUsd,
            'totalUsd' => $totalUsd,
            'walletBalanceUsd' => $walletBalanceUsd,
            'currencyService' => $currencyService,
        ]);
    }
}
