<?php

namespace App\Integrations\InsonInsurance\DataObjects\Kasko;

use App\Integrations\Contracts\DataObject;

class Plan implements DataObject
{
    /**
     * @param string $insurancePlanId
     * @param string $insurancePlanName
     * @param float $insurancePremium
     * @param float $insuranceLiability
     * @param array $risks
     */
    public function __construct(
        public readonly string $insurancePlanId,
        public readonly string $insurancePlanName,
        public readonly float  $insurancePremium,
        public readonly float  $insuranceLiability,
        public readonly array  $risks,
    ){}

    /**
     * @param array $data
     * @return Plan
     */
    public static function fromArray(array $data): Plan
    {
        return new self(
            insurancePlanId: data_get($data, 'insurance_plan_id'),
            insurancePlanName: data_get($data, 'insurance_plan_name'),
            insurancePremium: data_get($data, 'insurance_premium'),
            insuranceLiability: data_get($data, 'insurance_liability'),
            risks: array_map(
                callback: fn($risk) => PlanRisk::fromArray($risk),
                array: data_get($data, 'risks', [])
            ),
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'insurance_plan_id' => $this->insurancePlanId,
            'insurance_plan_name' => $this->insurancePlanName,
            'insurance_premium' => $this->insurancePremium,
            'insurance_liability' => $this->insuranceLiability,
            'risks' => array_map(
                callback: fn($risk) => $risk->toArray(),
                array: $this->risks
            ),
        ];
    }
}
