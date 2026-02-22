<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Osago\Requests;

use App\Integrations\Contracts\ResourceRequest;

class CalculatorRequest implements ResourceRequest
{
    public function __construct(
        public readonly int $vehicleTypeId,
        public readonly int $useTerritoryId,
        public readonly int $period,
        public readonly int $discountId,
        public readonly bool $driverNumberRestricted,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'vehicleTypeId' => $this->vehicleTypeId,
            'useTerritoryId' => $this->useTerritoryId,
            'period' => $this->period,
            'discountId' => $this->discountId,
            'driverNumberRestricted' => $this->driverNumberRestricted,
        ];
    }

    public static function fromArray(array $data): ResourceRequest
    {
        // TODO: Implement fromArray() method.
    }

    public function validated(): static
    {
        return $this;
    }
}
