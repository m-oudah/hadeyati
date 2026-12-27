<?php

namespace App\Services;

use App\Models\BeneficiaryPool;
use Illuminate\Support\Facades\DB;

class BlindPoolService
{
    /**
     * Atomically assign an eligible verified family from the beneficiary_pool
     * respecting cooldown_days and priority_score, without exposing PII to the donor.
     */
    public function assignFamily(int $governorateId, ?int $cityId = null): ?BeneficiaryPool
    {
        return DB::transaction(function () use ($governorateId, $cityId) {
            $query = BeneficiaryPool::query()
                ->eligibleForGovernorate($governorateId)
                ->lockForUpdate();

            if ($cityId) {
                $preferred = (clone $query)->where('city_id', $cityId)->first();
                if ($preferred) {
                    return $preferred;
                }
            }

            $beneficiary = $query->first();
            if (!$beneficiary) {
                return null;
            }

            return $beneficiary;
        });
    }
}
