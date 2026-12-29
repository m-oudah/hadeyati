<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\City;
use App\Models\Governorate;
use App\Models\OrganizationCandidate;
use App\Services\SimpleXlsxService;
use App\Services\SmsService;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.dashboard')]
class OrganizationCandidateCreate extends Component
{
    use WithFileUploads;

    // Candidate Fields (NO item selection)
    public string $fullName = '';
    public string $nationalId = '';
    public string $phone = '';
    public int $familySize = 5;
    public string $priority = 'medium'; // high | medium | low
    public ?int $governorateId = null;
    public ?int $cityId = null;
    public string $neighborhood = '';
    public string $nearestLandmark = '';
    public string $address = '';
    public string $notes = '';

    // Excel Import
    public $importFile = null;
    public ?string $notice = null;

    public function mount(): void
    {
        $this->governorateId = Governorate::query()->where('is_active', true)->orderBy('sort_order')->value('id');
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
            'phone' => 'required|digits:10',
            'familySize' => 'required|integer|min:1|max:25',
            'priority' => 'required|in:high,medium,low',
            'governorateId' => 'required|exists:governorates,id',
            'cityId' => 'nullable|exists:cities,id',
            'neighborhood' => 'required|string|max:120',
            'nearestLandmark' => 'required|string|max:180',
            'address' => 'required|string|max:300',
            'notes' => 'nullable|string|max:500',
        ], [
            'fullName.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال اسم رب الأسرة.' : 'Head of family name is required.',
            'nationalId.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال رقم الهوية (9 أرقام).' : 'National ID is required.',
            'nationalId.digits' => app()->getLocale() === 'ar' ? 'رقم الهوية يجب أن يتكون من 9 أرقام فقط.' : 'National ID must be 9 digits.',
            'phone.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال رقم التواصل.' : 'Contact phone is required.',
            'phone.digits' => app()->getLocale() === 'ar' ? 'رقم التواصل يجب أن يتكون من 10 أرقام فقط.' : 'Phone must be 10 digits.',
            'neighborhood.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال اسم الحي.' : 'Neighborhood is required.',
            'nearestLandmark.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال أقرب معلم.' : 'Nearest landmark is required.',
            'address.required' => app()->getLocale() === 'ar' ? 'يرجى إدخال وصف العنوان التفصيلي.' : 'Detailed address is required.',
        ]);

        $user = auth()->user();
        if (OrganizationCandidate::existsForOrganizationByNationalId($user->id, $this->nationalId)) {
            $this->addError('nationalId', app()->getLocale() === 'ar'
                ? 'رقم الهوية مسجل مسبقاً ضمن مرشحي المؤسسة ولا يمكن تكراره.'
                : 'This National ID is already registered in your organization candidates.');
            return;
        }

        $normalized = SmsService::normalizePalestinianPhone($this->phone);
        if (!$normalized) {
            $this->addError('phone', app()->getLocale() === 'ar'
                ? 'يرجى إدخال رقم جوال فلسطيني صحيح (059xxxxxxx أو 056xxxxxxx).'
                : 'Please enter a valid Palestinian mobile number.');
            return;
        }

        $payload = [
            'organization_id' => $user->id,
            'governorate_id' => $this->governorateId,
            'full_name_encrypted' => trim($this->fullName),
            'phone_encrypted' => $normalized,
            'phone_hash' => OrganizationCandidate::hashPhone($normalized),
            'address_encrypted' => trim($this->address),
            'family_size' => $this->familySize,
            'proposed_item_id' => null,
            'vulnerability_note' => trim($this->notes) !== '' ? trim($this->notes) : null,
            'status' => 'nominated',
        ];

        if (Schema::hasColumn('organization_candidates', 'city_id')) {
            $payload['city_id'] = $this->cityId ?: null;
        }
        if (Schema::hasColumn('organization_candidates', 'neighborhood')) {
            $payload['neighborhood'] = trim($this->neighborhood) ?: null;
        }
        if (Schema::hasColumn('organization_candidates', 'nearest_landmark')) {
            $payload['nearest_landmark'] = trim($this->nearestLandmark) ?: null;
        }
        if (Schema::hasColumn('organization_candidates', 'national_id_encrypted')) {
            $payload['national_id_encrypted'] = $this->nationalId;
        }
        if (Schema::hasColumn('organization_candidates', 'national_id_hash')) {
            $payload['national_id_hash'] = OrganizationCandidate::hashNationalId($this->nationalId);
        }
        if (Schema::hasColumn('organization_candidates', 'priority')) {
            $payload['priority'] = $this->priority;
        }

        $cand = OrganizationCandidate::create($payload);

        ActivityLog::record(
            'beneficiaries',
            'organization.candidate_created',
            "إضافة مرشح جديد للمؤسسة: {$this->fullName}",
            "Added organization candidate: {$this->fullName}",
            $cand
        );

        session()->flash('status', app()->getLocale() === 'ar'
            ? "تمت إضافة المرشح ({$this->fullName}) إلى قائمة مرشحي المؤسسة بنجاح."
            : "Candidate ({$this->fullName}) added successfully.");

        return $this->redirect(route('organization.beneficiaries'));
    }

    public function importExcel(SimpleXlsxService $xlsx): void
    {
        $this->notice = null;
        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,csv,txt|max:10240',
        ], [
            'importFile.required' => app()->getLocale() === 'ar' ? 'يرجى اختيار ملف Excel (.xlsx أو .csv).' : 'Please select an Excel file.',
            'importFile.mimes' => app()->getLocale() === 'ar' ? 'الملف يجب أن يكون بصيغة .xlsx أو .csv.' : 'File must be .xlsx or .csv.',
        ]);

        $ext = strtolower($this->importFile->getClientOriginalExtension() ?: 'xlsx');
        $rows = $xlsx->parseUploadedFile($this->importFile->getRealPath(), $ext);

        if (empty($rows)) {
            $this->addError('importFile', app()->getLocale() === 'ar'
                ? 'الملف فارغ أو تعذر قراءة محتواه.'
                : 'File is empty or unreadable.');
            return;
        }

        $firstCell = mb_strtolower(trim((string) ($rows[0][0] ?? '')));
        if (str_contains($firstCell, 'اسم') || str_contains($firstCell, 'name')) {
            array_shift($rows);
        }

        $user = auth()->user();
        $governorates = Governorate::query()->where('is_active', true)->orderBy('sort_order')->get();
        $defaultGov = $governorates->first();
        $hasNationalId = Schema::hasColumn('organization_candidates', 'national_id_encrypted');
        $hasNationalIdHash = Schema::hasColumn('organization_candidates', 'national_id_hash');
        $hasPriority = Schema::hasColumn('organization_candidates', 'priority');

        $imported = 0;
        $duplicates = 0;
        $skipped = 0;
        $seenIds = [];

        foreach ($rows as $row) {
            // Columns: اسم رب الأسرة | رقم الهوية | رقم التواصل | عدد الأفراد | الأولوية | المحافظة | العنوان التفصيلي | ملاحظات
            $name = trim((string) ($row[0] ?? ''));
            $nidDigits = preg_replace('/\D+/', '', trim((string) ($row[1] ?? '')));
            $phoneRaw = trim((string) ($row[2] ?? ''));
            $size = max(1, min(25, (int) ($row[3] ?? 5) ?: 5));
            $prioRaw = mb_strtolower(trim((string) ($row[4] ?? 'medium')));
            $govText = trim((string) ($row[5] ?? ''));
            $address = trim((string) ($row[6] ?? ''));
            $notes = trim((string) ($row[7] ?? ''));

            $phoneDigits = preg_replace('/\D+/', '', $phoneRaw);
            if ($name === '' || strlen($nidDigits) !== 9 || strlen($phoneDigits) < 7) {
                $skipped++;
                continue;
            }

            if (isset($seenIds[$nidDigits]) || OrganizationCandidate::existsForOrganizationByNationalId($user->id, $nidDigits)) {
                $duplicates++;
                continue;
            }
            $seenIds[$nidDigits] = true;

            $normalized = SmsService::normalizePalestinianPhone($phoneDigits) ?: $phoneDigits;

            $priority = match (true) {
                str_contains($prioRaw, 'عاجل') || str_contains($prioRaw, 'عال') || $prioRaw === 'high' => 'high',
                str_contains($prioRaw, 'عاد') || str_contains($prioRaw, 'منخفض') || $prioRaw === 'low' => 'low',
                default => 'medium',
            };

            $matchedGov = $defaultGov;
            if ($govText !== '') {
                $needle = mb_strtolower($govText);
                $found = $governorates->first(function (Governorate $g) use ($needle) {
                    return mb_strtolower($g->name_ar) === $needle
                        || mb_strtolower($g->name_en) === $needle
                        || mb_strtolower($g->code) === $needle
                        || str_contains(mb_strtolower($g->name_ar), $needle);
                });
                if ($found) {
                    $matchedGov = $found;
                }
            }

            $payload = [
                'organization_id' => $user->id,
                'governorate_id' => $matchedGov?->id,
                'full_name_encrypted' => $name,
                'phone_encrypted' => $normalized,
                'phone_hash' => OrganizationCandidate::hashPhone($normalized),
                'address_encrypted' => $address !== '' ? $address : null,
                'family_size' => $size,
                'proposed_item_id' => null,
                'vulnerability_note' => $notes !== '' ? $notes : null,
                'status' => 'nominated',
            ];

            if ($hasNationalId) {
                $payload['national_id_encrypted'] = $nidDigits;
            }
            if ($hasNationalIdHash) {
                $payload['national_id_hash'] = OrganizationCandidate::hashNationalId($nidDigits);
            }
            if ($hasPriority) {
                $payload['priority'] = $priority;
            }

            OrganizationCandidate::create($payload);
            $imported++;
        }

        $this->importFile = null;
        ActivityLog::record(
            'beneficiaries',
            'organization.candidates_imported',
            "استيراد ({$imported}) مرشح للمؤسسة من ملف Excel (مكرر بالهوية: {$duplicates}، غير مكتمل: {$skipped})",
            "Imported {$imported} organization candidates from Excel"
        );

        $parts = [];
        if ($duplicates > 0) {
            $parts[] = app()->getLocale() === 'ar' ? "تخطي ({$duplicates}) مكرر برقم الهوية" : "skipped {$duplicates} duplicate(s)";
        }
        if ($skipped > 0) {
            $parts[] = app()->getLocale() === 'ar' ? "تخطي ({$skipped}) صف غير مكتمل" : "skipped {$skipped} incomplete";
        }
        $extra = !empty($parts) ? (' — ' . implode('، ', $parts)) : '';
        $this->notice = app()->getLocale() === 'ar'
            ? "تم استيراد ({$imported}) مرشح بنجاح{$extra}."
            : "Imported {$imported} candidates{$extra}.";
    }

    public function render()
    {
        return view('livewire.organization-candidate-create', [
            'governorates' => Governorate::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'cities' => $this->governorateId
                ? City::query()->where('governorate_id', $this->governorateId)->where('is_active', true)->get()
                : collect(),
        ]);
    }
}
