<?php

declare(strict_types=1);

namespace App\Integrations\InsonInsurance\DataObjects\Provider;

use App\Integrations\Contracts\DataObject;

class GtkVehicleData implements DataObject
{
    public function __construct(
        public readonly ?string $citizenshipCode,
        public readonly ?string $passportNumber,
        public readonly ?string $passportSeria,
        public readonly ?int $vehicleType,
        public readonly ?string $firstName,
        public readonly ?string $lastName,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            citizenshipCode: $data['citizenshipCode'] ?? null,
            passportNumber: $data['passportNumber'] ?? null,
            passportSeria: $data['passportSeria'] ?? null,
            vehicleType: $data['vehicleType'] ?? null,
            firstName: $data['firstName'] ?? null,
            lastName: $data['lastName'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'citizenshipCode' => $this->citizenshipCode,
            'passportNumber' => $this->passportNumber,
            'passportSeria' => $this->passportSeria,
            'vehicleType' => $this->vehicleType,
            'firstName' => $this->firstName,
            'lastName' => $this->lastName,
        ];
    }
}
