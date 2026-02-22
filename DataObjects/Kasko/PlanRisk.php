<?php

namespace App\Integrations\InsonInsurance\DataObjects\Kasko;

use App\Integrations\Contracts\DataObject;

class PlanRisk implements DataObject
{
    /**
     * @param string $riskId
     * @param string $riskName
     */
    public function __construct(
        public readonly string $riskId,
        public readonly string $riskName,
    ) {}

    /**
     * @param array $data
     * @return PlanRisk
     */
    public static function fromArray(array $data): PlanRisk {
        return new self(
            riskId: data_get($data, 'risk_id'),
            riskName: data_get($data, 'risk_name')
        );
    }

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'risk_id' => $this->riskId,
            'risk_name' => $this->riskName
        ];
    }
}
