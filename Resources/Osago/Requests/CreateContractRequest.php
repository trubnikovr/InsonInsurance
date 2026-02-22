<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\Resources\Osago\Requests;

use App\Integrations\Contracts\ResourceRequest;
use App\Integrations\InsonInsurance\DataObjects\Osago\ApplicantDTO;
use App\Integrations\InsonInsurance\DataObjects\Osago\CostDTO;
use App\Integrations\InsonInsurance\DataObjects\Osago\DetailsDTO;
use App\Integrations\InsonInsurance\DataObjects\Osago\DriverData;
use App\Integrations\InsonInsurance\DataObjects\Osago\OwnerDTO;
use App\Integrations\InsonInsurance\DataObjects\Osago\VehicleData;

class CreateContractRequest implements ResourceRequest
{
    public function __construct(
        public readonly ApplicantDTO $applicant,
        public readonly OwnerDTO $owner,
        public readonly DetailsDTO $details,
        public readonly CostDTO $cost,
        public readonly VehicleData $vehicle,
        public readonly ?array $drivers,
    ) {}

    /**
     * @return array
     */
    public function toArray(): array
    {
        return [
            'applicant' => $this->applicant->toArray(),
            'owner' => $this->owner->toArray(),
            'details' => $this->details->toArray(),
            'cost' => $this->cost->toArray(),
            'vehicle' => $this->vehicle->toArray(),
            'drivers' => $this->drivers ? array_map(fn (DriverData $driver) => $driver->toArray(), $this->drivers) : [],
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
