<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\BeneficiaryPool;
use App\Models\City;
use App\Models\Governorate;
use App\Services\SmsService;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.dashboard')]
class AdminBeneficiaryCreate extends Component
{
    public string $fullName = '';
    public string $nationalId = '';
    public string $phone = '';
    public ?int $governorateId = null;
    public ?int $cityId = null;
    public string $neighborhood = '';
    public string $nearestLandmark = '';
    public string $address = '';
    public int $familySize = 5;
    public string $notes = '';

    public function mount(): void
    {
        abort_unless(auth()->user()?->hasPermission('admin.beneficiaries'), 403);

        $this->governorateId = Governorate::query()->orderBy('sort_order')->value('id');
        $this->cityId = $this->governorateId
            ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->value('id')
            : null;
    }

    public function updatedGovernorateId(): void
    {
        $this->cityId = $this->governorateId
            ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->value('id')
            : null;
    }

    public function save()
    {
        $this->nationalId = substr(preg_replace('/\D+/', '', $this->nationalId), 0, 9);
        $this->phone = substr(preg_replace('/\D+/', '', $this->phone), 0, 10);

        $this->validate([
            'fullName' => 'required|string|max:140',
            'nationalId' => 'required|digits:9',
            'phone' => ['required', 'regex:' . SmsService::LOCAL_MOBILE_REGEX],
            'governorateId' => 'required|exists:governorates,id',
            'cityId' => 'nullable|exists:cities,id',
            'neighborhood' => 'required|string|max:120',
            'nearestLandmark' => 'required|string|max:180',
            'address' => 'required|string|max:300',
            'familySize' => 'required|integer|min:1|max:25',
            'notes' => 'nullable|string|max:500',
        ], [
            'nationalId.required' => app()->getLocale() === 'ar'
                ? 'يرجى إدخال رقم هوية رب الأسرة.'
                : 'Head of household National ID is required.',
            'nationalId.digits' => app()->getLocale() === 'ar'
                ? 'رقم الهوية يجب أن يتكون من 9 أرقام فقط.'
                : 'National ID must be exactly 9 digits.',
            'phone.required' => app()->getLocale() === 'ar'
                ? 'يرجى إدخال رقم التواصل.'
                : 'Contact phone is required.',
            'phone.regex' => SmsService::mobileValidationMessage(),
            'neighborhood.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال اسم الحي.' : 'Neighborhood is required.',
            'nearestLandmark.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال أقرب معلم.' : 'Nearest landmark is required.',
            'address.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال وصف العنوان التفصيلي.' : 'Detailed address description is required.',
        ]);

        if (BeneficiaryPool::existsByNationalId($this->nationalId)) {
            $this->addError('nationalId', app()->getLocale() === 'ar'
                ? 'رقم هوية رب الأسرة مسجل مسبقاً في سجل الأسر المرشحة ولا يمكن تكراره.'
                : 'A family with this National ID already exists.');
            return;
        }

        $normalized = SmsService::normalizePalestinianPhone($this->phone);
        if (!$normalized) {
            $this->addError('phone', app()->getLocale() === 'ar'
                ? 'يرجى إدخال رقم جوال فلسطيني صحيح (059xxxxxxx أو 056xxxxxxx).'
                : 'Please enter a valid Palestinian mobile number.');
            return;
        }

        $gov = Governorate::query()->findOrFail($this->governorateId);
        $code = 'BEN-' . strtoupper(substr($gov->code, 0, 3)) . '-' . strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));

        $payload = [
            'code' => $code,
            'governorate_id' => $gov->id,
            'city_id' => $this->cityId ?: $gov->cities()->value('id'),
            'full_name_encrypted' => trim($this->fullName),
            'national_id_encrypted' => $this->nationalId,
            'phone_encrypted' => $normalized,
            'phone_hash' => BeneficiaryPool::hashPhone($normalized),
            'address_encrypted' => trim($this->address),
            'family_size' => $this->familySize,
            'benefits_count' => 0,
            'priority_score' => 80,
            'cooldown_days' => 0,
            'is_verified' => true,
            'is_active' => true,
            'notes' => trim($this->notes) ?: null,
        ];
        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'national_id_hash')) {
            $payload['national_id_hash'] = BeneficiaryPool::hashNationalId($this->nationalId);
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'neighborhood')) {
            $payload['neighborhood'] = trim($this->neighborhood) ?: null;
        }
        if (\Illuminate\Support\Facades\Schema::hasColumn('beneficiary_pool', 'nearest_landmark')) {
            $payload['nearest_landmark'] = trim($this->nearestLandmark) ?: null;
        }

        $ben = BeneficiaryPool::create($payload);

        ActivityLog::record(
            'beneficiaries',
            'beneficiary.created',
            "إضافة أسرة جديدة إلى سجل الأسر برمز ({$code}) في محافظة {$gov->name_ar}",
            "Added new family ({$code}) in {$gov->name_en}",
            $ben
        );

        session()->flash('status', app()->getLocale() === 'ar'
            ? "تمت إضافة الأسرة ({$code}) بنجاح مع تشفير كامل لبياناتها."
            : "Family ({$code}) added successfully with encrypted PII.");

        return redirect()->route('admin.section', ['section' => 'beneficiaries']);
    }

    public function render()
    {
        return view('livewire.admin-beneficiary-create', [
            'governorates' => Governorate::query()->orderBy('sort_order')->get(),
            'cities' => $this->governorateId
                ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->get()
                : collect(),
        ]);
    }
}
