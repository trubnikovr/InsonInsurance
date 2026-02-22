<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Osago;

use App\Integrations\Contracts\DataObject;

class CalculatorData implements DataObject
{
    public function __construct(
        public readonly float $insurancePremium,
        public readonly float $insuranceLiability,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            insurancePremium: $data['insurancePremium'],
            insuranceLiability: $data['insuranceLiability'],
        );
    }

    public function toArray(): array
    {
        return [
            'insurancePremium' => $this->insurancePremium,
            'insuranceLiability' => $this->insuranceLiability,
        ];
    }
}
