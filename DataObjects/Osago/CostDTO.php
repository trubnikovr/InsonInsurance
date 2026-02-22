<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class CostDTO implements DataObject
{
    public function __construct(
        public readonly int $discountId,
        public readonly float $insurancePremium,
        public readonly float $insuranceLiability,
        public readonly int $useTerritoryId,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            discountId: $data['discountId'],
            insurancePremium: $data['insurancePremium'],
            insuranceLiability: $data['insuranceLiability'],
            useTerritoryId: $data['useTerritoryId'],
        );
    }

    public function toArray(): array
    {
        return [
            'discountId' => $this->discountId,
            'insurancePremium' => $this->insurancePremium,
            'insuranceLiability' => $this->insuranceLiability,
            'useTerritoryId' => $this->useTerritoryId,
        ];
    }
}
